<?php

namespace App\Http\Requests;

class CalculatorComparisonRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'scenario_ids' => 'required|array|min:2|max:6',
            'scenario_ids.*' => 'integer|exists:calculator_scenarios,id',
            'name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'scenario_ids.required' => 'Pilih minimal dua skenario untuk dibandingkan.',
            'scenario_ids.min' => 'Pilih minimal dua skenario untuk dibandingkan.',
            'scenario_ids.max' => 'Maksimal enam skenario dalam satu perbandingan.',
        ];
    }
}
