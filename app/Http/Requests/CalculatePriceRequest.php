<?php

namespace App\Http\Requests;

class CalculatePriceRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'formula_id' => 'required|exists:price_formulas,id',
            'global_price_id' => 'required|exists:global_prices,id',
            'exchange_rate_id' => 'nullable|exists:exchange_rates,id',
            'lot_id' => 'nullable|exists:coffee_lots,id',
            'quantity_kg' => 'required|numeric|min:0.01|max:100000',
        ];
    }

    public function messages(): array
    {
        return [
            'formula_id.required' => 'Formula wajib dipilih',
            'formula_id.exists' => 'Formula tidak ditemukan',
            'global_price_id.required' => 'Harga acuan wajib dipilih',
            'global_price_id.exists' => 'Harga acuan tidak ditemukan',
            'quantity_kg.required' => 'Kuantitas wajib diisi',
        ];
    }
}
