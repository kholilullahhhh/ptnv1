<?php

namespace App\Services;

use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\PriceCalculation;
use App\Models\PriceFormula;
use App\Repositories\PriceCalculationRepository;
use Illuminate\Support\Facades\DB;

/**
 * W4 — Kalkulasi harga indikatif dari harga acuan global.
 *
 * rumus per kg:
 *   base_per_kg (USD) = price × (unit == 'lb' ? 2.20462 : 1)
 *   base_target       = base_per_kg × rate (1 unit harga_acuan → mata uang target)
 *   + processing_cost + distribution_cost
 *   × (1 + margin_percent / 100)
 *
 * Hasilnya HANYA indikatif dan disimpan sebagai histori (price_calculations).
 * Tidak pernah menjadi harga transaksi (business rule #10).
 */
class PriceCalculationService extends BaseService
{
    private const LB_PER_KG = 2.20462;

    public function __construct(PriceCalculationRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function calculate(array $data): PriceCalculation
    {
        return DB::transaction(function () use ($data) {
            $formula = PriceFormula::active()->findOrFail($data['formula_id']);
            $globalPrice = GlobalPrice::active()->findOrFail($data['global_price_id']);

            $rate = $this->resolveRate($data['exchange_rate_id'] ?? null, $globalPrice->currency, $formula->target_currency);

            $quantity = (float) ($data['quantity_kg'] ?? 1);

            // 1. Harga acuan → per kg dalam mata uang sumber
            $basePerKg = (float) $globalPrice->price * ($globalPrice->unit === 'lb' ? self::LB_PER_KG : 1);

            // 2. Konversi ke mata uang target
            $convertedPerKg = $basePerKg * (float) $rate->rate;

            // 3. Biaya + margin
            $costedPerKg = $convertedPerKg
                + (float) $formula->processing_cost_per_kg
                + (float) $formula->distribution_cost_per_kg;
            $indicativePerKg = $costedPerKg * (1 + (float) $formula->margin_percent / 100);

            $inputs = [
                'global_price' => [
                    'id' => $globalPrice->id,
                    'source' => $globalPrice->source,
                    'price' => (float) $globalPrice->price,
                    'currency' => $globalPrice->currency,
                    'unit' => $globalPrice->unit,
                    'effective_date' => $globalPrice->effective_date->toDateString(),
                ],
                'exchange_rate' => [
                    'id' => $rate->id,
                    'currency' => $rate->currency,
                    'rate' => (float) $rate->rate,
                    'rate_date' => $rate->rate_date->toDateString(),
                ],
                'formula' => [
                    'id' => $formula->id,
                    'name' => $formula->name,
                    'processing_cost_per_kg' => (float) $formula->processing_cost_per_kg,
                    'distribution_cost_per_kg' => (float) $formula->distribution_cost_per_kg,
                    'margin_percent' => (float) $formula->margin_percent,
                    'target_currency' => $formula->target_currency,
                ],
                'quantity_kg' => $quantity,
                'base_per_kg' => $basePerKg,
                'converted_per_kg' => $convertedPerKg,
                'indicative_per_kg' => $indicativePerKg,
                'indicative_total' => $indicativePerKg * $quantity,
            ];

            $calculation = PriceCalculation::create([
                'formula_id' => $formula->id,
                'global_price_id' => $globalPrice->id,
                'exchange_rate_id' => $rate->id,
                'lot_id' => $data['lot_id'] ?? null,
                'commodity_id' => $formula->commodity_id,
                'grade_id' => $formula->grade_id,
                'quantity_kg' => $quantity,
                'inputs' => $inputs,
                'indicative_price' => $indicativePerKg,
                'currency' => $formula->target_currency,
                'calculated_at' => now(),
                'created_by' => auth()->id(),
            ]);

            return $calculation;
        });
    }

    /**
     * Kurs: dipilih eksplisit, atau terbaru sesuai tanggal harga acuan.
     * Bila mata uang sumber = mata uang target, pakai kurs 1.
     */
    private function resolveRate(?int $rateId, string $sourceCurrency, string $targetCurrency): ExchangeRate
    {
        if ($rateId) {
            return ExchangeRate::findOrFail($rateId);
        }

        if ($sourceCurrency === $targetCurrency) {
            return ExchangeRate::firstOrCreate(
                ['currency' => $targetCurrency, 'rate_date' => now()->toDateString(), 'source' => 'identity'],
                ['rate' => 1]
            );
        }

        $rate = ExchangeRate::where('currency', $sourceCurrency)
            ->orderByDesc('rate_date')
            ->first();

        abort_if(! $rate, 422, "Belum ada kurs untuk mata uang {$sourceCurrency}. Tambahkan melalui menu Kurs.");

        return $rate;
    }
}
