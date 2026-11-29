<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class GradeRequest extends BaseRequest
{
    public function rules(): array
    {
        $gradeId = $this->route('grade');

        return [
            'commodity_id' => 'required|exists:coffee_commodities,id',
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('coffee_grades', 'code')
                    ->where('commodity_id', $this->input('commodity_id'))
                    ->ignore($gradeId),
            ],
            'name' => 'required|string|max:255',
            'min_score' => 'nullable|numeric|min:0|max:100',
            'max_score' => 'nullable|numeric|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $min = $this->input('min_score');
            $max = $this->input('max_score');

            if ($min !== null && $max !== null && $max < $min) {
                $validator->errors()->add('max_score', 'Skor maksimum harus lebih besar atau sama dengan skor minimum.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'commodity_id.required' => 'Komoditas wajib dipilih',
            'commodity_id.exists' => 'Komoditas tidak ditemukan',
            'code.required' => 'Kode grade wajib diisi',
            'code.unique' => 'Kode grade sudah dipakai pada komoditas ini',
            'name.required' => 'Nama grade wajib diisi',
        ];
    }
}
