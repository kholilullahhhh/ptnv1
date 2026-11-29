<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class GlobalPriceRequest extends BaseRequest
{
    public function rules(): array
    {
        $priceId = $this->route('price');

        return [
            'commodity_id' => 'required|exists:coffee_commodities,id',
            'variety_id' => 'nullable|exists:coffee_varieties,id',
            'source' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'unit' => ['required', Rule::in(['kg', 'lb'])],
            'effective_date' => 'required|date',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'commodity_id.required' => 'Komoditas wajib dipilih',
            'source.required' => 'Sumber harga wajib diisi',
            'price.required' => 'Harga wajib diisi',
            'effective_date.required' => 'Tanggal berlaku wajib diisi',
            'status.required' => 'Status wajib dipilih',
        ];
    }
}
