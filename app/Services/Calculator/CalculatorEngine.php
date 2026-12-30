<?php

namespace App\Services\Calculator;

use RuntimeException;

/**
 * Mesin perhitungan KALKULATOR PERDAGANGAN KOPI.
 *
 * Semua angka berasal dari master parameter (calculator_parameters) dan
 * input skenario pengguna. Engine ini tidak menyimpan data — persistence
 * dilakukan oleh CalculatorService.
 *
 * Audit rumus & asumsi: docs/CALCULATOR_FORMULA_AUDIT.md
 */
class CalculatorEngine
{
    private const LB_PER_KG = 2.20462;

    private const CATEGORY_ORDER = [
        'budidaya' => 1,
        'panen' => 2,
        'pascapanen' => 3,
        'operasional' => 4,
        'distribusi' => 5,
    ];

    /**
     * @param  array  $inputs  Input skenario (boleh berisi overrides per kode parameter)
     * @param  array  $parameters  Map code => ['value' => float, 'name' => ..., 'basis' => ..., 'unit' => ..., 'category' => ..., 'sort_order' => ..., 'latest_version' => int]
     */
    public function calculate(array $inputs, array $parameters): array
    {
        $effective = [];
        foreach ($parameters as $code => $info) {
            $effective[$code] = (float) ($info['value'] ?? 0);
        }

        $overrides = $inputs['overrides'] ?? [];
        if (is_array($overrides)) {
            foreach ($overrides as $code => $value) {
                if (array_key_exists($code, $effective) && is_numeric($value)) {
                    $effective[$code] = (float) $value;
                }
            }
        }

        $param = function (string $code) use ($parameters, $effective): float {
            if (! array_key_exists($code, $effective)) {
                throw new RuntimeException("Parameter kalkulator '{$code}' belum tersedia atau nonaktif. Periksa Pengaturan Parameter.");
            }

            return (float) $effective[$code];
        };

        $num = function (string $key, ?float $default = null) use ($inputs): ?float {
            if (! array_key_exists($key, $inputs)) {
                return $default;
            }
            $value = $inputs[$key];
            if ($value === null || $value === '' || ! is_numeric($value)) {
                return $default;
            }

            return (float) $value;
        };

        $warnings = [];

        // ------------------------------------------------------------------
        // 1. Parameter input utama (fallback ke parameter master)
        // ------------------------------------------------------------------
        $areaHa = max(0.0001, $num('area_ha', $param('default_area_ha')));
        $treesPerHa = max(0.0001, $num('trees_per_ha', $param('default_trees_per_ha')));
        $ceriPerTreeKg = max(0.0001, $num('ceri_per_tree_kg', $param('default_ceri_per_tree_kg')));
        $rendemenPercent = min(80.0, max(0.01, $num('rendemen_percent', $param('default_rendemen_percent'))));
        $conservativeRendemenPercent = min(80.0, max(0.01, $num('conservative_rendemen_percent', $param('rendemen_conservative_percent'))));
        $targetMarginPercent = $num('target_margin_percent', $param('default_target_margin_percent'));
        $monthlyCapacityKg = max(0.0001, $num('monthly_capacity_gb_kg', $param('default_monthly_capacity_gb_kg')));
        $monthlyVolumeKg = max(0.0, $num('monthly_production_kg', $monthlyCapacityKg));
        $ceriMultiplier = max(0.0, $num('ceri_merah_multiplier', $param('ceri_merah_multiplier')));
        $rejectMultiplier = max(0.0, $param('ceri_reject_multiplier'));
        $roundingStep = max(1.0, $param('rounding_step_rp'));
        $collectorFeePerKgCeri = max(0.0, $num('collector_fee_per_kg_ceri', $param('collector_fee_per_kg_ceri')));
        $koperasiProfitSharePercent = min(100.0, max(0.0, $num('koperasi_profit_share_percent', $param('koperasi_profit_share_percent'))));
        $assumedGreenbeanPrice = max(0.0, $num('assumed_greenbean_price', $param('default_greenbean_price_per_kg')));

        // ------------------------------------------------------------------
        // 2. Biaya budidaya + panen per kg ceri
        // ------------------------------------------------------------------
        $productionCeriKgPerHa = $treesPerHa * $ceriPerTreeKg;
        $productionCeriKg = $productionCeriKgPerHa * $areaHa;

        $cultivationParams = $this->paramsByCategory($parameters, 'budidaya');
        $harvestParams = $this->paramsByCategory($parameters, 'panen');

        $items = [];
        $preHarvestTotal = 0.0;
        $preHarvestPerKg = 0.0;
        $harvestSubtotalPerKg = 0.0;
        $percentSubtotal = 0.0;
        $percentItems = [];
        $sort = 0;

        foreach ($cultivationParams as $row) {
            $code = $row['code'];
            $value = (float) $effective[$code];
            $basis = $row['basis'] ?: 'per_ha_cycle';

            if ($basis === 'percent_subtotal') {
                $percentSubtotal += $value;
                $percentItems[] = $row;
                continue;
            }

            if ($basis === 'per_kg_ceri') {
                $perKg = $value;
                $quantity = $productionCeriKg;
                $totalAmount = $value * $productionCeriKg;
                $amountPerUnit = $value;
            } elseif ($basis === 'per_tree') {
                $quantity = $treesPerHa * $areaHa;
                $totalAmount = $value * $quantity;
                $perKg = $productionCeriKg > 0 ? $totalAmount / $productionCeriKg : 0;
                $amountPerUnit = $value;
            } else {
                // per_ha_cycle (default)
                $quantity = 1.0;
                $amountPerUnit = $value;
                $totalAmount = $value * $areaHa;
                $perKg = $productionCeriKg > 0 ? $totalAmount / $productionCeriKg : 0;
            }

            $preHarvestTotal += $totalAmount;
            $preHarvestPerKg += $perKg;

            $items[] = [
                'parameter_code' => $code,
                'code' => $code,
                'name' => $row['name'],
                'category' => 'budidaya',
                'basis' => $basis,
                'quantity' => $quantity,
                'unit' => $row['unit'],
                'unit_cost' => $value,
                'amount_per_unit' => $amountPerUnit,
                'total_amount' => $totalAmount,
                'per_kg_ceri' => $perKg,
                'sort_order' => $sort++,
            ];
        }

        foreach ($harvestParams as $row) {
            $code = $row['code'];
            $value = (float) $effective[$code];
            $basis = $row['basis'] ?: 'per_kg_ceri';

            if ($basis === 'percent_subtotal') {
                $percentSubtotal += $value;
                $percentItems[] = $row;
                continue;
            }

            if ($basis === 'per_tree') {
                $quantity = $treesPerHa * $areaHa;
                $totalAmount = $value * $quantity;
                $perKg = $productionCeriKg > 0 ? $totalAmount / $productionCeriKg : 0;
                $amountPerUnit = $value;
            } else {
                $perKg = $value;
                $quantity = $productionCeriKg;
                $totalAmount = $value * $productionCeriKg;
                $amountPerUnit = $value;
            }

            $harvestSubtotalPerKg += $perKg;

            $items[] = [
                'parameter_code' => $code,
                'code' => $code,
                'name' => $row['name'],
                'category' => 'panen',
                'basis' => $basis,
                'quantity' => $quantity,
                'unit' => $row['unit'],
                'unit_cost' => $value,
                'amount_per_unit' => $amountPerUnit,
                'total_amount' => $totalAmount,
                'per_kg_ceri' => $perKg,
                'sort_order' => $sort++,
            ];
        }

        // Premi / persentase dari subtotal biaya ceri per kg
        $premiumPerKg = 0.0;
        if ($percentSubtotal > 0) {
            $baseSubtotal = $preHarvestPerKg + $harvestSubtotalPerKg;
            $premiumPerKg = $baseSubtotal * $percentSubtotal / 100;
            foreach ($percentItems as $row) {
                $items[] = [
                    'parameter_code' => $row['code'],
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'category' => $row['category'],
                    'basis' => 'percent_subtotal',
                    'quantity' => 1.0,
                    'unit' => $row['unit'] ?: '%',
                    'unit_cost' => (float) $effective[$row['code']],
                    'amount_per_unit' => $premiumPerKg,
                    'total_amount' => $premiumPerKg * $productionCeriKg,
                    'per_kg_ceri' => $premiumPerKg,
                    'sort_order' => $sort++,
                ];
            }
        }

        usort($items, fn ($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));

        $totalFarmCostPerKgCeri = $preHarvestPerKg + $harvestSubtotalPerKg + $premiumPerKg;
        $totalFarmCostPerHa = $totalFarmCostPerKgCeri * $productionCeriKg;

        $cultivationSection = [
            'area_ha' => $areaHa,
            'trees_per_ha' => $treesPerHa,
            'ceri_per_tree_kg' => $ceriPerTreeKg,
            'production_ceri_kg_per_ha' => $productionCeriKgPerHa,
            'production_ceri_kg' => $productionCeriKg,
            'pre_harvest_total' => $preHarvestTotal,
            'pre_harvest_per_kg_ceri' => $preHarvestPerKg,
            'harvest_per_kg_ceri' => $harvestSubtotalPerKg,
            'premium_percent' => $percentSubtotal,
            'premium_per_kg_ceri' => $premiumPerKg,
            'total_cost_per_kg_ceri' => $totalFarmCostPerKgCeri,
            'total_cost_per_ha' => $totalFarmCostPerHa,
            'monthly_cost_reference' => $totalFarmCostPerHa,
            'items' => $items,
        ];

        // ------------------------------------------------------------------
        // 3. Harga ceri merah / asalan / reject
        // ------------------------------------------------------------------
        $asalanRaw = $totalFarmCostPerKgCeri;
        $asalanPrice = $num('ceri_asalan_price');
        if ($asalanPrice === null) {
            $asalanPrice = $this->roundToStep($asalanRaw, $roundingStep);
        }

        $ceriMerahRaw = $asalanRaw * $ceriMultiplier;
        $ceriMerahPrice = $num('ceri_merah_price');
        if ($ceriMerahPrice === null) {
            $ceriMerahPrice = $this->roundToStep($ceriMerahRaw, $roundingStep);
        }

        $ceriRejectRaw = $asalanRaw * $rejectMultiplier;
        $ceriRejectPrice = $num('ceri_reject_price');
        if ($ceriRejectPrice === null) {
            $ceriRejectPrice = $this->roundToStep($asalanPrice * $rejectMultiplier, $roundingStep);
        }

        $farmerProfitPerKg = $ceriMerahPrice - $totalFarmCostPerKgCeri;
        $farmerMarginPercent = $totalFarmCostPerKgCeri > 0
            ? ($farmerProfitPerKg / $totalFarmCostPerKgCeri) * 100
            : 0.0;

        $ceriPriceSection = [
            'asalan_raw' => $asalanRaw,
            'asalan_price' => $asalanPrice,
            'ceri_merah_raw' => $ceriMerahRaw,
            'ceri_merah_price' => $ceriMerahPrice,
            'ceri_merah_multiplier' => $ceriMultiplier,
            'ceri_reject_raw' => $ceriRejectRaw,
            'ceri_reject_price' => $ceriRejectPrice,
            'ceri_reject_multiplier' => $rejectMultiplier,
            'rounding_step' => $roundingStep,
            'farmer_profit_per_kg' => $farmerProfitPerKg,
            'farmer_margin_percent' => $farmerMarginPercent,
        ];

        // ------------------------------------------------------------------
        // 4. Produksi green bean (variable processing + overhead tetap)
        // ------------------------------------------------------------------
        $processingParams = $this->paramsByCategory($parameters, 'pascapanen');
        $operationalParams = $this->paramsByCategory($parameters, 'operasional');

        $fixedCostPerMonth = 0.0;
        $operationalItems = [];
        $opSort = 0;
        foreach ($operationalParams as $row) {
            $code = $row['code'];
            $value = (float) $effective[$code];
            $fixedCostPerMonth += $value;
            $operationalItems[] = [
                'parameter_code' => $code,
                'code' => $code,
                'name' => $row['name'],
                'category' => 'operasional',
                'basis' => $row['basis'] ?: 'per_month',
                'quantity' => 1.0,
                'unit' => $row['unit'],
                'unit_cost' => $value,
                'amount_per_unit' => $value,
                'total_amount' => $value,
                'per_kg_gb' => $monthlyCapacityKg > 0 ? $value / $monthlyCapacityKg : 0,
                'sort_order' => $opSort++,
            ];
        }

        $productionBuilder = function (float $rendemenPct, float $ceriPrice) use (
            $processingParams,
            $effective,
            $fixedCostPerMonth,
            $monthlyCapacityKg,
            $assumedGreenbeanPrice
        ): array {
            $rendemen = min(0.80, max(0.0001, $rendemenPct / 100));
            $ratio = 1 / $rendemen;
            $rawMaterial = $ceriPrice * $ratio;

            $variableTotal = 0.0;
            $items = [];
            $sort = 0;
            foreach ($processingParams as $row) {
                $code = $row['code'];
                $value = (float) $effective[$code];
                $basis = $row['basis'] ?: 'per_kg_gb';

                if ($basis === 'per_kg_ceri') {
                    $perKgGb = $value * $ratio;
                    $quantity = $ratio;
                    $unit = $row['unit'];
                } else {
                    $perKgGb = $value;
                    $quantity = 1.0;
                    $unit = $row['unit'];
                }

                $variableTotal += $perKgGb;
                $items[] = [
                    'parameter_code' => $code,
                    'code' => $code,
                    'name' => $row['name'],
                    'category' => 'pascapanen',
                    'basis' => $basis,
                    'quantity' => $quantity,
                    'unit' => $unit,
                    'unit_cost' => $value,
                    'amount_per_unit' => $value,
                    'total_amount' => $perKgGb,
                    'per_kg_gb' => $perKgGb,
                    'sort_order' => $sort++,
                ];
            }

            $overheadPerKg = $monthlyCapacityKg > 0 ? $fixedCostPerMonth / $monthlyCapacityKg : 0.0;
            $processingTotal = $variableTotal + $overheadPerKg;
            $hpp = $rawMaterial + $processingTotal;

            return [
                'rendemen_percent' => $rendemenPct,
                'rendemen_ratio' => $ratio,
                'ceri_price' => $ceriPrice,
                'raw_material_per_kg_gb' => $rawMaterial,
                'variable_processing_per_kg_gb' => $variableTotal,
                'fixed_cost_per_month' => $fixedCostPerMonth,
                'monthly_capacity_gb_kg' => $monthlyCapacityKg,
                'overhead_per_kg_gb' => $overheadPerKg,
                'processing_total_per_kg_gb' => $processingTotal,
                'hpp_per_kg_gb' => $hpp,
                'output_from_1_ton_ceri_kg' => 1000 * $rendemen,
                'cost_1_ton_ceri' => 1000 * $ceriPrice + $variableTotal * 1000 * $rendemen + $fixedCostPerMonth,
                'assumed_greenbean_price' => $assumedGreenbeanPrice,
                'implied_ceri_price_from_gb' => $assumedGreenbeanPrice * $rendemen,
                'items' => $items,
            ];
        };

        $mainProduction = $productionBuilder($rendemenPercent, $ceriMerahPrice);
        $idealProduction = $productionBuilder($rendemenPercent, $ceriMerahPrice);
        $conservativeProduction = $productionBuilder($conservativeRendemenPercent, $ceriMerahPrice);

        $marginPctForComparison = $this->resolveTargetMargin($inputs, $targetMarginPercent);
        $idealProduction['selling_price_per_kg_gb'] = $idealProduction['hpp_per_kg_gb'] * (1 + $marginPctForComparison / 100);
        $conservativeProduction['selling_price_per_kg_gb'] = $conservativeProduction['hpp_per_kg_gb'] * (1 + $marginPctForComparison / 100);

        $rendemenComparison = [
            'ideal' => $idealProduction,
            'conservative' => $conservativeProduction,
            'difference' => [
                'ratio_difference' => $conservativeProduction['rendemen_ratio'] - $idealProduction['rendemen_ratio'],
                'raw_material_per_kg_gb' => $conservativeProduction['raw_material_per_kg_gb'] - $idealProduction['raw_material_per_kg_gb'],
                'processing_total_per_kg_gb' => $conservativeProduction['processing_total_per_kg_gb'] - $idealProduction['processing_total_per_kg_gb'],
                'hpp_per_kg_gb' => $conservativeProduction['hpp_per_kg_gb'] - $idealProduction['hpp_per_kg_gb'],
                'selling_price_per_kg_gb' => $conservativeProduction['selling_price_per_kg_gb'] - $idealProduction['selling_price_per_kg_gb'],
            ],
            'notes' => 'Perbandingan dihitung ulang dari komponen rumus yang sama (bukan angka statis).',
        ];

        // ------------------------------------------------------------------
        // 5. HPP dan Harga Jual
        // ------------------------------------------------------------------
        $targetMarginPercent = $this->resolveTargetMargin($inputs, $targetMarginPercent);
        $hppPerKgGb = $mainProduction['hpp_per_kg_gb'];
        $sellingPrice = $num('selling_price_per_kg_gb');
        if ($sellingPrice === null) {
            $sellingPrice = $hppPerKgGb * (1 + $targetMarginPercent / 100);
        }
        $marginAmount = $sellingPrice - $hppPerKgGb;
        $actualMarginPercent = $hppPerKgGb > 0 ? ($marginAmount / $hppPerKgGb) * 100 : 0.0;

        if ($sellingPrice <= 0) {
            $warnings[] = 'Harga jual harus lebih besar dari 0.';
        }
        if ($targetMarginPercent < 0) {
            $warnings[] = 'Target margin negatif menghasilkan harga jual di bawah HPP.';
        }

        $hppSection = [
            'target_margin_percent' => $targetMarginPercent,
            'margin_amount' => $marginAmount,
            'actual_margin_percent' => $actualMarginPercent,
            'raw_material_per_kg_gb' => $mainProduction['raw_material_per_kg_gb'],
            'variable_processing_per_kg_gb' => $mainProduction['variable_processing_per_kg_gb'],
            'overhead_per_kg_gb' => $mainProduction['overhead_per_kg_gb'],
            'processing_total_per_kg_gb' => $mainProduction['processing_total_per_kg_gb'],
            'hpp_per_kg_gb' => $hppPerKgGb,
            'selling_price_per_kg_gb' => $sellingPrice,
        ];

        // ------------------------------------------------------------------
        // 6. Profit & BEP (model biaya tetap vs variabel)
        // ------------------------------------------------------------------
        $variableCostPerKg = $mainProduction['raw_material_per_kg_gb'] + $mainProduction['variable_processing_per_kg_gb'];
        $contributionMarginPerKg = $sellingPrice - $variableCostPerKg;
        $fixedCost = $fixedCostPerMonth;

        $bepUnits = null;
        $bepRevenue = null;
        if ($contributionMarginPerKg > 0) {
            $bepUnits = $fixedCost / $contributionMarginPerKg;
            $bepRevenue = $bepUnits * $sellingPrice;
        } else {
            $warnings[] = 'Harga jual tidak melebihi biaya variabel per kg green bean; BEP unit tidak dapat dihitung.';
        }

        $revenue = $sellingPrice * $monthlyVolumeKg;
        $totalVariableCost = $variableCostPerKg * $monthlyVolumeKg;
        $totalCost = $totalVariableCost + $fixedCost;
        $profitMonthly = $revenue - $totalCost;
        $profitAnnual = $profitMonthly * 12;
        $profitPerKg = $monthlyVolumeKg > 0 ? $profitMonthly / $monthlyVolumeKg : 0.0;
        $marginOfSafetyKg = $bepUnits !== null ? $monthlyVolumeKg - $bepUnits : null;
        $marginOfSafetyPercent = ($marginOfSafetyKg !== null && $monthlyVolumeKg > 0)
            ? ($marginOfSafetyKg / $monthlyVolumeKg) * 100
            : null;

        $status = 'break_even';
        if (abs($profitMonthly) < 0.01) {
            $status = 'break_even';
        } elseif ($profitMonthly > 0) {
            $status = 'profit';
        } else {
            $status = 'loss';
        }
        if ($bepUnits === null) {
            $status = 'unavailable';
        }

        $profitBepSection = [
            'selling_price_per_kg_gb' => $sellingPrice,
            'variable_cost_per_kg_gb' => $variableCostPerKg,
            'contribution_margin_per_kg_gb' => $contributionMarginPerKg,
            'fixed_cost_per_month' => $fixedCost,
            'monthly_volume_kg' => $monthlyVolumeKg,
            'bep_units_kg' => $bepUnits,
            'bep_revenue' => $bepRevenue,
            'revenue' => $revenue,
            'variable_cost_total' => $totalVariableCost,
            'fixed_cost_total' => $fixedCost,
            'total_cost' => $totalCost,
            'profit_monthly' => $profitMonthly,
            'profit_annual' => $profitAnnual,
            'profit_per_kg' => $profitPerKg,
            'margin_of_safety_kg' => $marginOfSafetyKg,
            'margin_of_safety_percent' => $marginOfSafetyPercent,
            'status' => $status,
        ];

        // ------------------------------------------------------------------
        // 7. Simulasi Distribusi Nilai
        // ------------------------------------------------------------------
        $ratio = $mainProduction['rendemen_ratio'];
        $rawTotal = $mainProduction['raw_material_per_kg_gb'];
        $collectorRaw = $collectorFeePerKgCeri * $ratio;
        $collectorAmount = min(max(0.0, $collectorRaw), $rawTotal);
        $farmerAmount = max(0.0, $rawTotal - $collectorAmount);
        $totalMargin = $sellingPrice - $hppPerKgGb;
        $koperasiAmount = $totalMargin > 0 ? $totalMargin * $koperasiProfitSharePercent / 100 : 0.0;
        $processorAmount = $mainProduction['variable_processing_per_kg_gb']
            + $mainProduction['overhead_per_kg_gb']
            + ($totalMargin - $koperasiAmount);

        $totalValue = $sellingPrice;
        $pct = fn (float $amount): float => $totalValue > 0 ? ($amount / $totalValue) * 100 : 0.0;

        $distributionSection = [
            'basis' => 'Persentase dihitung terhadap harga jual per kg green bean (nilai akhir rantai pasok).',
            'total_value_per_kg_gb' => $totalValue,
            'components' => [
                'petani' => [
                    'label' => 'Petani',
                    'amount' => $farmerAmount,
                    'percent' => $pct($farmerAmount),
                    'definition' => 'Nilai ceri merah yang diterima petani setelah dikurangi porsi jasa angkut kolektor (harga ceri x rasio konversi - jasa kolektor).',
                ],
                'kolektor' => [
                    'label' => 'Kolektor',
                    'amount' => $collectorAmount,
                    'percent' => $pct($collectorAmount),
                    'definition' => 'Jasa angkut/penanganan kolektor per kg ceri x rasio konversi (berada di dalam harga ceri yang dibayarkan prosesor).',
                ],
                'prosesor' => [
                    'label' => 'Prosesor',
                    'amount' => $processorAmount,
                    'percent' => $pct($processorAmount),
                    'definition' => 'Biaya olah variabel + overhead tetap teralokasi + margin yang ditahan prosesor.',
                ],
                'koperasi' => [
                    'label' => 'Koperasi',
                    'amount' => $koperasiAmount,
                    'percent' => $pct($koperasiAmount),
                    'definition' => 'Bagi hasil koperasi dari persentase margin (parameter koperasi_profit_share_percent), bukan angka statis.',
                ],
            ],
            'collector_fee_per_kg_ceri' => $collectorFeePerKgCeri,
            'koperasi_profit_share_percent' => $koperasiProfitSharePercent,
            'sum_amount' => $farmerAmount + $collectorAmount + $processorAmount + $koperasiAmount,
            'sum_percent' => $pct($farmerAmount) + $pct($collectorAmount) + $pct($processorAmount) + $pct($koperasiAmount),
        ];

        // ------------------------------------------------------------------
        // 8. Integrasi harga acuan global / kurs / formula
        // ------------------------------------------------------------------
        $marketContext = $inputs['_market_context'] ?? [];
        $londonPriceUsd = isset($marketContext['price_usd']) && is_numeric($marketContext['price_usd'])
            ? (float) $marketContext['price_usd']
            : $param('default_london_price_usd_per_kg');
        $priceUnit = $marketContext['unit'] ?? 'kg';
        $pricePerKgUsd = $londonPriceUsd * ($priceUnit === 'lb' ? self::LB_PER_KG : 1);
        $kurs = isset($marketContext['kurs']) && is_numeric($marketContext['kurs'])
            ? (float) $marketContext['kurs']
            : $param('default_exchange_rate_idr_usd');
        $differentialUsd = isset($marketContext['differential_usd']) && is_numeric($marketContext['differential_usd'])
            ? (float) $marketContext['differential_usd']
            : $param('default_differential_usd_per_kg');

        $baseIdrPerKg = $pricePerKgUsd * $kurs;
        $differentialIdrPerKg = $differentialUsd * $kurs;
        $referencePriceIdrPerKg = $baseIdrPerKg + $differentialIdrPerKg;
        $indicativeGreenbeanPrice = $referencePriceIdrPerKg + $mainProduction['processing_total_per_kg_gb'];

        $marketSection = [
            'global_price_id' => $marketContext['global_price_id'] ?? null,
            'global_price_source' => $marketContext['source'] ?? null,
            'global_price_effective_date' => $marketContext['effective_date'] ?? null,
            'exchange_rate_id' => $marketContext['exchange_rate_id'] ?? null,
            'exchange_rate_date' => $marketContext['rate_date'] ?? null,
            'price_formula_id' => $marketContext['price_formula_id'] ?? null,
            'price_formula_name' => $marketContext['price_formula_name'] ?? null,
            'price_formula_indicative' => $marketContext['price_formula_indicative'] ?? null,
            'london_price_usd_per_kg' => $londonPriceUsd,
            'price_unit' => $priceUnit,
            'price_per_kg_usd' => $pricePerKgUsd,
            'kurs' => $kurs,
            'differential_usd_per_kg' => $differentialUsd,
            'base_idr_per_kg' => $baseIdrPerKg,
            'differential_idr_per_kg' => $differentialIdrPerKg,
            'reference_price_idr_per_kg' => $referencePriceIdrPerKg,
            'processing_total_per_kg_gb' => $mainProduction['processing_total_per_kg_gb'],
            'indicative_greenbean_price_idr_per_kg' => $indicativeGreenbeanPrice,
            'difference_vs_selling_price' => $sellingPrice - $indicativeGreenbeanPrice,
            'is_fallback' => $marketContext['is_fallback'] ?? empty($marketContext),
        ];

        // ------------------------------------------------------------------
        // 9. Ringkasan metrik
        // ------------------------------------------------------------------
        $summary = [
            'total_farm_cost_per_kg_ceri' => $totalFarmCostPerKgCeri,
            'harga_ceri_merah' => $ceriMerahPrice,
            'harga_ceri_asalan' => $asalanPrice,
            'harga_ceri_reject' => $ceriRejectPrice,
            'hpp_per_kg_gb' => $hppPerKgGb,
            'selling_price_per_kg_gb' => $sellingPrice,
            'profit_monthly' => $profitMonthly,
            'profit_annual' => $profitAnnual,
            'bep_units_kg' => $bepUnits,
            'bep_revenue' => $bepRevenue,
            'value_petani_percent' => $distributionSection['components']['petani']['percent'],
            'value_kolektor_percent' => $distributionSection['components']['kolektor']['percent'],
            'value_prosesor_percent' => $distributionSection['components']['prosesor']['percent'],
            'value_koperasi_percent' => $distributionSection['components']['koperasi']['percent'],
        ];

        return [
            'formula_version' => config('calculator.formula_version', '1.0'),
            'calculated_at' => now()->toIso8601String(),
            'warnings' => array_values(array_unique($warnings)),
            'summary' => $summary,
            'sections' => [
                'cultivation' => $cultivationSection,
                'ceri_price' => $ceriPriceSection,
                'production' => $mainProduction,
                'rendemen_comparison' => $rendemenComparison,
                'hpp' => $hppSection,
                'profit_bep' => $profitBepSection,
                'distribution' => $distributionSection,
                'market_reference' => $marketSection,
            ],
        ];
    }

    private function resolveTargetMargin(array $inputs, float $fallback): float
    {
        if (isset($inputs['target_margin_percent']) && is_numeric($inputs['target_margin_percent'])) {
            return (float) $inputs['target_margin_percent'];
        }

        return $fallback;
    }

    private function roundToStep(float $value, float $step): float
    {
        if ($step <= 0) {
            return $value;
        }

        return round($value / $step) * $step;
    }

    private function paramsByCategory(array $parameters, string $category): array
    {
        $rows = [];
        foreach ($parameters as $info) {
            if (($info['category'] ?? null) === $category) {
                $rows[] = $info;
            }
        }

        usort($rows, fn ($a, $b) => ($a['sort_order'] ?? 0) <=> ($b['sort_order'] ?? 0));

        return $rows;
    }
}
