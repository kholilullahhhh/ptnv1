<?php

namespace Database\Seeders\Demo;

use App\Models\CoffeeCommodity;
use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\PriceCalculation;
use App\Models\PriceFormula;
use Illuminate\Database\Seeder;

class DemoGlobalPriceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        $commodities = CoffeeCommodity::where('is_active', true)->get();
        if (! $admin || $commodities->isEmpty()) {
            return;
        }

        for ($d = 29; $d >= 0; $d--) {
            $date = now()->subDays($d)->toDateString();
            foreach ($commodities as $cidx => $commodity) {
                $base = str_contains(strtolower($commodity->name), 'robusta') ? 2.10 : 3.80;
                $price = round($base + (($d % 7) * 0.03) + ($cidx * 0.01), 6);

                $attrs = [
                    'commodity_id' => $commodity->id,
                    'source' => 'SIMULATED_GLOBAL_COFFEE_PRICE',
                    'effective_date' => $date,
                    'currency' => 'USD',
                    'unit' => 'kg',
                ];
                $values = [
                    'variety_id' => null,
                    'price' => $price,
                    'fetched_at' => now()->subDays($d),
                    'status' => 'active',
                    'notes' => '[DEMO][SIMULATED] Harga acuan global simulasi, bukan harga transaksi/real-time.',
                    'created_by' => $admin->id,
                ];

                $existing = GlobalPrice::where('commodity_id', $commodity->id)
                    ->where('source', 'SIMULATED_GLOBAL_COFFEE_PRICE')
                    ->whereDate('effective_date', $date)
                    ->where('currency', 'USD')
                    ->where('unit', 'kg')
                    ->first();
                if ($existing) {
                    $existing->update($values);
                } else {
                    GlobalPrice::create($attrs + $values);
                }
            }
        }

        $rateDate = now()->toDateString();
        $rate = ExchangeRate::where('currency', 'USD')->whereDate('rate_date', $rateDate)->where('source', 'SIMULATED_RATE')->first();
        if ($rate) {
            $rate->update(['rate' => 16000.000000]);
        } else {
            $rate = ExchangeRate::create(['currency' => 'USD', 'rate_date' => $rateDate, 'source' => 'SIMULATED_RATE', 'rate' => 16000.000000]);
        }

        foreach ($commodities as $commodity) {
            $formula = PriceFormula::updateOrCreate(
                ['name' => '[DEMO] Formula Indikatif ' . $commodity->name, 'commodity_id' => $commodity->id],
                [
                    'variety_id' => null,
                    'grade_id' => null,
                    'processing_cost_per_kg' => 2500,
                    'distribution_cost_per_kg' => 1500,
                    'margin_percent' => 8,
                    'target_currency' => 'IDR',
                    'is_active' => true,
                    'version' => 1,
                ]
            );

            $globalPrice = GlobalPrice::where('commodity_id', $commodity->id)
                ->where('source', 'SIMULATED_GLOBAL_COFFEE_PRICE')
                ->orderByDesc('effective_date')->first();
            if (! $globalPrice) {
                continue;
            }

            $basePerKg = (float) $globalPrice->price;
            $converted = $basePerKg * (float) $rate->rate;
            $costed = $converted + 2500 + 1500;
            $indicative = $costed * 1.08;

            $calc = PriceCalculation::where('formula_id', $formula->id)
                ->where('global_price_id', $globalPrice->id)
                ->where('exchange_rate_id', $rate->id)
                ->whereNull('lot_id')
                ->first();
            $calcValues = [
                'commodity_id' => $commodity->id,
                'grade_id' => null,
                'quantity_kg' => 1,
                'inputs' => ['demo' => true, 'simulated' => true, 'base_per_kg_usd' => $basePerKg, 'rate' => (float) $rate->rate],
                'indicative_price' => round($indicative, 2),
                'currency' => 'IDR',
                'calculated_at' => now(),
                'created_by' => $admin->id,
            ];
            if ($calc) {
                $calc->update($calcValues);
            } else {
                PriceCalculation::create([
                    'formula_id' => $formula->id,
                    'global_price_id' => $globalPrice->id,
                    'exchange_rate_id' => $rate->id,
                    'lot_id' => null,
                ] + $calcValues);
            }
        }
    }
}
