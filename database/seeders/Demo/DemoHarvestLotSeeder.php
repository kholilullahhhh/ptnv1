<?php

namespace Database\Seeders\Demo;

use App\Models\CoffeeHarvest;
use App\Models\CoffeeLot;
use App\Models\FarmerLand;
use App\Models\InventoryStock;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoHarvestLotSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = DemoUserSeeder::usersByRole('farmer');
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        if ($farmers->isEmpty() || ! $admin) {
            return;
        }

        $harvestCount = 0;
        foreach ($farmers as $fi => $farmer) {
            $lands = FarmerLand::where('farmer_id', $farmer->id)->whereIn('status', ['verified', 'submitted', 'revision'])->orderBy('id')->get();
            if ($lands->isEmpty()) {
                continue;
            }
            $perFarmer = $fi < 10 ? 3 : 2; // 10*3 + 5*2 = 40
            for ($h = 1; $h <= $perFarmer; $h++) {
                $harvestCount++;
                $land = $lands[($h - 1) % $lands->count()];
                $date = now()->subDays(120 - $harvestCount)->toDateString();
                $qty = 100 + ($harvestCount % 10) * 25;
                $harvest = CoffeeHarvest::updateOrCreate(
                    [
                        'farmer_id' => $farmer->id,
                        'land_id' => $land->id,
                        'harvest_date' => $date,
                        'season' => '2026-G' . $h,
                    ],
                    [
                        'variety_id' => $land->variety_id,
                        'quantity_kg' => $qty,
                        'notes' => '[DEMO] Panen demo #' . $harvestCount,
                    ]
                );

                // Create a lot for most harvests (30 lots from 40 harvests)
                if ($harvestCount <= 30) {
                    $this->ensureLotForHarvest($harvest, $admin->id, $harvestCount);
                }
            }
        }

        // Ensure stocks/movements exist for demo lots
        $demoLots = CoffeeLot::with(['variety'])->where('code', 'like', 'DEMO-LOT-%')->get();
        foreach ($demoLots as $lot) {
            InventoryStock::updateOrCreate(
                ['lot_id' => $lot->id],
                [
                    'owner_id' => $lot->owner_id,
                    'commodity_id' => $lot->commodity_id,
                    'variety_id' => $lot->variety_id,
                    'grade_id' => $lot->grade_id,
                    'quantity_kg' => $lot->remaining_kg,
                    'reserved_kg' => 0,
                    'location' => $lot->location,
                ]
            );

            StockMovement::updateOrCreate(
                [
                    'lot_id' => $lot->id,
                    'movement_type' => 'in',
                    'reference_type' => 'demo_harvest',
                    'reference_id' => $lot->harvest_id,
                ],
                [
                    'quantity_kg' => $lot->quantity_kg,
                    'before_qty' => 0,
                    'after_qty' => $lot->quantity_kg,
                    'from_owner_id' => null,
                    'to_owner_id' => $lot->owner_id,
                    'notes' => '[DEMO] Stok awal lot dari panen',
                    'created_by' => $admin->id,
                    'created_at' => now()->subDays(90),
                ]
            );
        }
    }

    private function ensureLotForHarvest(CoffeeHarvest $harvest, int $adminId, int $idx): CoffeeLot
    {
        $code = 'DEMO-LOT-' . str_pad((string) $idx, 4, '0', STR_PAD_LEFT);
        $existing = CoffeeLot::withTrashed()->where('code', $code)->first();
        $variety = $harvest->variety;
        $land = $harvest->land;

        $payload = [
            'harvest_id' => $harvest->id,
            'owner_id' => $harvest->farmer_id,
            'variety_id' => $harvest->variety_id,
            'grade_id' => null,
            'commodity_id' => $variety->commodity_id,
            'quantity_kg' => $harvest->quantity_kg,
            'remaining_kg' => $harvest->quantity_kg,
            'processing_method' => ['washed', 'natural', 'honey', 'wet-hulled'][$idx % 4],
            'status' => 'available',
            'origin_land_id' => $harvest->land_id,
            'location' => $land->name,
        ];

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->update($payload);
            return $existing;
        }

        return CoffeeLot::create(array_merge(['code' => $code], $payload));
    }
}
