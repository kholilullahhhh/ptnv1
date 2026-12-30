<?php

namespace App\Http\Requests;

class CalculatorUseInOfferRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'confirmed' => 'accepted',
            'snapshot_id' => 'nullable|integer|exists:calculator_result_snapshots,id',
            'direction' => 'required|in:purchase,sale',
            'receiver_id' => 'required|exists:users,id',
            'lot_id' => 'nullable|exists:coffee_lots,id',
            'commodity_id' => 'nullable|exists:coffee_commodities,id',
            'variety_id' => 'nullable|exists:clones,id',
            'grade_id' => 'nullable|exists:coffee_grades,id',
            'quantity_kg' => 'required|numeric|min:0.01',
            'unit_price' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'valid_until' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'confirmed.accepted' => 'Anda harus mencentang konfirmasi eksplisit sebelum menggunakan hasil kalkulator.',
            'receiver_id.required' => 'Pihak penerima penawaran wajib dipilih.',
            'quantity_kg.required' => 'Kuantitas penawaran wajib diisi.',
        ];
    }
}
