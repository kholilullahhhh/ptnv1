<?php

namespace Database\Seeders\Demo;

use App\Models\CollectorAssignment;
use App\Models\CollectorReport;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use Illuminate\Database\Seeder;

class DemoLandSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = DemoUserSeeder::usersByRole('farmer');
        $collectors = DemoUserSeeder::usersByRole('collector');
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        $varieties = CoffeeVariety::orderBy('id')->get();
        if ($farmers->isEmpty() || $collectors->isEmpty() || $varieties->isEmpty() || ! $admin) {
            return;
        }

        $statuses = [
            'verified','verified','verified','verified','verified','verified','verified','verified','verified','verified',
            'submitted','submitted','submitted','submitted','submitted',
            'draft','draft','draft','draft','draft',
            'revision','revision','revision',
            'rejected','rejected',
        ];

        for ($i = 1; $i <= 25; $i++) {
            $farmer = $farmers[($i - 1) % $farmers->count()];
            $collector = $collectors[($i - 1) % $collectors->count()];
            $variety = $varieties[($i - 1) % $varieties->count()];
            $status = $statuses[$i - 1];
            $name = 'Lahan Demo ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            $land = FarmerLand::updateOrCreate(
                ['farmer_id' => $farmer->id, 'name' => $name],
                [
                    'address' => 'Blok ' . $i . ', Desa Kopi Demo, Aceh',
                    'latitude' => 4.5000000 + ($i * 0.001),
                    'longitude' => 96.8000000 + ($i * 0.001),
                    'area_hectares' => 1 + ($i % 5) * 0.75,
                    'variety_id' => $variety->id,
                    'planting_year' => 2018 + ($i % 6),
                    'photos' => null,
                    'status' => $status,
                    'submitted_at' => in_array($status, ['draft'], true) ? null : now()->subDays(40 - $i),
                ]
            );

            $assignmentStatus = match ($status) {
                'draft' => null,
                'submitted' => ($i % 2 === 0 ? 'in_progress' : 'assigned'),
                'verified', 'rejected', 'revision' => 'completed',
                default => 'assigned',
            };

            if ($assignmentStatus) {
                $assignment = CollectorAssignment::updateOrCreate(
                    ['land_id' => $land->id, 'collector_id' => $collector->id],
                    [
                        'assigned_by' => $admin->id,
                        'status' => $assignmentStatus,
                        'assigned_at' => now()->subDays(35 - ($i % 20)),
                        'completed_at' => $assignmentStatus === 'completed' ? now()->subDays(20 - ($i % 15)) : null,
                    ]
                );

                if ($assignmentStatus === 'completed') {
                    $action = match ($status) {
                        'verified' => 'approve',
                        'rejected' => 'reject',
                        'revision' => 'request_revision',
                        default => 'approve',
                    };
                    $recommendation = $action === 'request_revision' ? 'revision' : $action;

                    CollectorReport::updateOrCreate(
                        ['assignment_id' => $assignment->id, 'land_id' => $land->id, 'collector_id' => $collector->id],
                        [
                            'report' => '[DEMO] Laporan survei lahan ' . $land->name . '. Kondisi tanaman terpantau dan dicatat untuk kebutuhan demo.',
                            'checked_area' => $land->area_hectares,
                            'coffee_type_observed' => $variety->name,
                            'plant_condition' => $status === 'rejected' ? 'Perlu perbaikan data/batas lahan' : 'Baik',
                            'photos' => null,
                            'recommendation' => $recommendation,
                            'created_at' => now()->subDays(20 - ($i % 15)),
                        ]
                    );

                    LandVerification::updateOrCreate(
                        ['land_id' => $land->id, 'collector_id' => $collector->id, 'assignment_id' => $assignment->id],
                        [
                            'action' => $action,
                            'notes' => '[DEMO] Verifikasi oleh collector untuk skenario ' . $status . '.',
                            'verified_area' => $action === 'reject' ? null : $land->area_hectares,
                            'condition_report' => $status === 'verified' ? 'Lahan sesuai data yang diajukan.' : 'Ada catatan verifikasi demo.',
                            'findings' => ['demo' => true, 'status' => $status],
                            'photos' => null,
                            'verified_at' => now()->subDays(20 - ($i % 15)),
                        ]
                    );
                }
            }
        }
    }
}
