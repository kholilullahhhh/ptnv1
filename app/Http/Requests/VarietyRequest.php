<?php

namespace App\Http\Requests;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VarietyRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        // Input klon diterima sebagai alias nama klon.
        if ($this->filled('klon') && ! $this->filled('name')) {
            $this->merge(['name' => $this->input('klon')]);
        }

        if ($this->filled('name')) {
            $this->merge(['slug' => Str::slug($this->name)]);
        }
    }

    public function rules(): array
    {
        $varietyId = $this->route('variety');

        return [
            'commodity_id' => 'required|exists:coffee_commodities,id',
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clones', 'slug')
                    ->where('commodity_id', $this->input('commodity_id'))
                    ->ignore($varietyId),
            ],
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'commodity_id.required' => 'Komoditas wajib dipilih',
            'commodity_id.exists' => 'Komoditas tidak ditemukan',
            'name.required' => 'Nama klon wajib diisi',
            'slug.unique' => 'Klon dengan nama tersebut sudah ada pada komoditas ini',
        ];
    }
}
