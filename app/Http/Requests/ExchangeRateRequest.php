<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ExchangeRateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'currency' => 'required|string|max:10',
            'rate' => 'required|numeric|min:0',
            'rate_date' => 'required|date',
            'source' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'currency.required' => 'Mata uang wajib diisi',
            'rate.required' => 'Kurs wajib diisi',
            'rate_date.required' => 'Tanggal kurs wajib diisi',
            'source.required' => 'Sumber kurs wajib diisi',
        ];
    }
}
