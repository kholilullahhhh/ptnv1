<?php

namespace App\Http\Requests;

use App\Models\CalculatorParameter;
use Illuminate\Validation\Rule;

class CalculatorParameterRequest extends BaseRequest
{
    public function rules(): array
    {
        $parameter = $this->route('parameter');
        $parameterId = is_object($parameter) ? $parameter->id : $parameter;

        return [
            'code' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('calculator_parameters', 'code')->ignore($parameterId),
            ],
            'name' => 'required|string|max:255',
            'category' => ['required', Rule::in(array_keys(CalculatorParameter::CATEGORIES))],
            'basis' => ['required', Rule::in(['per_ha_cycle', 'per_tree', 'per_kg_ceri', 'per_kg_gb', 'per_month', 'percent_subtotal', 'value', 'currency'])],
            'unit' => 'nullable|string|max:40',
            'value_type' => 'nullable|string|max:30',
            'current_value' => 'required|numeric',
            'source' => 'nullable|string|max:255',
            'effective_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'notes' => 'nullable|string|max:2000',
            'change_notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode parameter wajib diisi.',
            'code.regex' => 'Kode parameter hanya boleh huruf kecil, angka, dan underscore.',
            'code.unique' => 'Kode parameter sudah digunakan.',
            'name.required' => 'Nama parameter wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'basis.required' => 'Basis perhitungan wajib dipilih.',
            'current_value.required' => 'Nilai parameter wajib diisi.',
            'current_value.numeric' => 'Nilai parameter harus berupa angka.',
        ];
    }
}
