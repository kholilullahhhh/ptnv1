<?php

namespace App\Http\Requests;

use Illuminate\Support\Str;

class CommodityRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('name')) {
            $this->merge(['slug' => Str::slug($this->name)]);
        }
    }

    public function rules(): array
    {
        $commodityId = $this->route('commodity');

        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:coffee_commodities,slug,' . $commodityId,
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama komoditas wajib diisi',
            'slug.unique' => 'Komoditas dengan nama tersebut sudah ada',
        ];
    }
}
