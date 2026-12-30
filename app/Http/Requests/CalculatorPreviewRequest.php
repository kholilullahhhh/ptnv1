<?php

namespace App\Http\Requests;

class CalculatorPreviewRequest extends BaseRequest
{
    public function rules(): array
    {
        return array_merge([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'module' => 'nullable|string|max:40',
            'save_scenario' => 'nullable|boolean',
            'scenario_id' => 'nullable|integer|exists:calculator_scenarios,id',
            'inputs' => 'nullable|array',
            'inputs.overrides' => 'nullable|array',
            'inputs.overrides.*' => 'nullable|numeric',
            'inputs.area_ha' => 'nullable|numeric|min:0.0001|max:1000000',
            'inputs.trees_per_ha' => 'nullable|numeric|min:0.0001|max:100000',
            'inputs.ceri_per_tree_kg' => 'nullable|numeric|min:0.0001|max:100000',
            'inputs.rendemen_percent' => 'nullable|numeric|min:0.01|max:80',
            'inputs.conservative_rendemen_percent' => 'nullable|numeric|min:0.01|max:80',
            'inputs.target_margin_percent' => 'nullable|numeric|min:-100|max:1000',
            'inputs.monthly_capacity_gb_kg' => 'nullable|numeric|min:0.0001',
            'inputs.monthly_production_kg' => 'nullable|numeric|min:0',
            'inputs.ceri_merah_multiplier' => 'nullable|numeric|min:0|max:100',
            'inputs.collector_fee_per_kg_ceri' => 'nullable|numeric|min:0',
            'inputs.koperasi_profit_share_percent' => 'nullable|numeric|min:0|max:100',
            'inputs.assumed_greenbean_price' => 'nullable|numeric|min:0',
            'inputs.ceri_asalan_price' => 'nullable|numeric|min:0',
            'inputs.ceri_merah_price' => 'nullable|numeric|min:0',
            'inputs.ceri_reject_price' => 'nullable|numeric|min:0',
            'inputs.selling_price_per_kg_gb' => 'nullable|numeric|min:0',
            'inputs.differential_usd' => 'nullable|numeric|min:-100|max:100',
        ], self::linkRules());
    }

    public static function linkRules(): array
    {
        return [
            'commodity_id' => 'nullable|exists:coffee_commodities,id',
            'variety_id' => 'nullable|exists:clones,id',
            'grade_id' => 'nullable|exists:coffee_grades,id',
            'land_id' => 'nullable|exists:farmer_lands,id',
            'farmer_id' => 'nullable|exists:users,id',
            'lot_id' => 'nullable|exists:coffee_lots,id',
            'global_price_id' => 'nullable|exists:global_prices,id',
            'exchange_rate_id' => 'nullable|exists:exchange_rates,id',
            'price_formula_id' => 'nullable|exists:price_formulas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'inputs.rendemen_percent.min' => 'Rendemen minimal 0,01%.',
            'inputs.rendemen_percent.max' => 'Rendemen maksimal 80%.',
            'inputs.area_ha.min' => 'Luas lahan harus lebih dari 0.',
            'inputs.trees_per_ha.min' => 'Jumlah pohon/ha harus lebih dari 0.',
            'inputs.ceri_per_tree_kg.min' => 'Produksi ceri/pohon harus lebih dari 0.',
            'inputs.monthly_capacity_gb_kg.min' => 'Kapasitas bulanan harus lebih dari 0.',
        ];
    }
}
