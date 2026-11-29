<?php

namespace Database\Seeders\Demo;

use App\Models\CoffeeGrade;
use App\Models\CoffeeLot;
use App\Models\CoffeeQualityInspection;
use Illuminate\Database\Seeder;

class DemoQualityInspectionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        $collectors = DemoUserSeeder::usersByRole('collector');
        $lots = CoffeeLot::where('code', 'like', 'DEMO-LOT-%')->orderBy('id')->take(24)->get();
        if (! $admin || $lots->isEmpty()) {
            return;
        }

        foreach ($lots as $i => $lot) {
            $inspector = $i % 3 === 0 ? $admin : $collectors[$i % max(1, $collectors->count())];
            $score = 78 + ($i % 12); // 78-89
            $grade = CoffeeGrade::where('commodity_id', $lot->commodity_id)
                ->where('is_active', true)
                ->get()
                ->first(function ($g) use ($score) {
                    $min = $g->min_score !== null ? (float) $g->min_score : -INF;
                    $max = $g->max_score !== null ? (float) $g->max_score : INF;
                    return $score >= $min && $score <= $max;
                });

            $status = $i < 20 ? ($grade ? 'passed' : 'failed') : 'pending';
            $inspection = CoffeeQualityInspection::updateOrCreate(
                ['lot_id' => $lot->id, 'inspector_id' => $inspector->id, 'total_score' => $score],
                [
                    'inspected_at' => now()->subDays(30 - ($i % 20)),
                    'grade_id' => $status === 'passed' ? $grade?->id : null,
                    'moisture_content' => 11.5 + ($i % 5) * 0.2,
                    'defect_count' => $i % 6,
                    'cup_notes' => '[DEMO] Catatan cupping indikatif untuk lot ' . $lot->code,
                    'details' => ['demo' => true, 'aroma' => 7.5 + ($i % 3) * 0.25],
                    'status' => $status,
                    'notes' => '[DEMO] Inspeksi kualitas',
                ]
            );

            if ($status === 'passed' && $grade) {
                $lot->update(['grade_id' => $grade->id]);
            }
        }
    }
}
