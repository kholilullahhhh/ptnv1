<?php

namespace Database\Seeders\Demo;

use App\Models\FarmerProfile;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class DemoOrganizationProfileSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = DemoUserSeeder::usersByRole('farmer');
        foreach ($farmers as $i => $user) {
            $n = $i + 1;
            FarmerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => '3276DEMO' . str_pad((string) $n, 8, '0', STR_PAD_LEFT),
                    'birth_date' => now()->subYears(25 + ($n % 20))->subDays($n * 17)->toDateString(),
                    'address' => 'Desa Kopi Demo ' . $n . ', Kabupaten Gayo, Aceh',
                    'phone' => '0812000' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                    'bank_account' => 'BCA-DEMO-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                    'is_complete' => $n % 5 !== 0,
                ]
            );
        }

        $orgConfigs = [
            ['role' => 'pengepul', 'type' => 'pengepul', 'prefix' => 'Pengepul'],
            ['role' => 'cooperative', 'type' => 'cooperative', 'prefix' => 'Koperasi'],
            ['role' => 'exporter', 'type' => 'exporter', 'prefix' => 'Eksportir'],
        ];

        foreach ($orgConfigs as $cfg) {
            $users = DemoUserSeeder::usersByRole($cfg['role']);
            foreach ($users as $i => $user) {
                $n = $i + 1;
                Organization::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'type' => $cfg['type'],
                        'name' => $cfg['prefix'] . ' Demo ' . str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                        'legal_name' => $cfg['prefix'] . ' Demo Legal ' . str_pad((string) $n, 2, '0', STR_PAD_LEFT),
                        'email' => $user->email,
                        'phone' => '0823000' . str_pad((string) ($n + ($cfg['type'] === 'exporter' ? 50 : 0)), 4, '0', STR_PAD_LEFT),
                        'address' => 'Jl. Perdagangan Kopi Demo No. ' . $n . ', Indonesia',
                        'npwp' => '99.000.' . str_pad((string) $n, 3, '0', STR_PAD_LEFT) . '.0-000.000',
                        'status' => 'active',
                    ]
                );
            }
        }
    }
}
