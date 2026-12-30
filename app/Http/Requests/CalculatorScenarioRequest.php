<?php

namespace App\Http\Requests;

class CalculatorScenarioRequest extends CalculatorPreviewRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['name'] = 'required|string|max:255';

        return $rules;
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'name.required' => 'Nama skenario wajib diisi.',
        ]);
    }
}
