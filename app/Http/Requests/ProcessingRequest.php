<?php

namespace App\Http\Requests;

use App\Models\CoffeeProcessing;
use Illuminate\Validation\Rule;

class ProcessingRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'processor_id' => ['nullable', 'exists:users,id'],
            'source_lot_id' => ['required', 'exists:coffee_lots,id'],
            'process_type' => ['required', Rule::in(array_keys(CoffeeProcessing::PROCESS_TYPES))],
            'method' => ['required', Rule::in(CoffeeProcessing::METHODS)],
            'input_kg' => ['required', 'numeric', 'gt:0'],
            'output_kg' => ['nullable', 'numeric', 'gt:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'started_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'source_lot_id.required' => 'Lot sumber wajib dipilih.',
            'source_lot_id.exists' => 'Lot sumber tidak ditemukan.',
            'process_type.required' => 'Jenis proses wajib dipilih.',
            'process_type.in' => 'Jenis proses harus Fine Robusta atau Robusta 6.1.',
            'method.required' => 'Metode proses wajib dipilih.',
            'input_kg.required' => 'Jumlah input wajib diisi.',
            'input_kg.gt' => 'Jumlah input harus lebih dari 0 kg.',
            'output_kg.gt' => 'Jumlah output harus lebih dari 0 kg.',
        ];
    }
}
