<?php

namespace App\Http\Requests;

class PriceFormulaRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'commodity_id' => 'required|exists:coffee_commodities,id',
            'variety_id' => 'nullable|exists:coffee_varieties,id',
            'grade_id' => 'nullable|exists:coffee_grades,id',
            'processing_cost_per_kg' => 'required|numeric|min:0',
            'distribution_cost_per_kg' => 'required|numeric|min:0',
            'margin_percent' => 'required|numeric|min:0|max:100',
            'target_currency' => 'required|string|max:10',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama formula wajib diisi',
            'commodity_id.required' => 'Komoditas wajib dipilih',
            'processing_cost_per_kg.required' => 'Biaya pengolahan wajib diisi',
            'distribution_cost_per_kg.required' => 'Biaya distribusi wajib diisi',
            'margin_percent.required' => 'Margin wajib diisi',
            'margin_percent.max' => 'Margin maksimal 100%',
            'target_currency.required' => 'Mata uang target wajib dipilih',
        ];
    }
}
