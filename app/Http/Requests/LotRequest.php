<?php

namespace App\Http\Requests;

class LotRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'commodity_id' => 'required|exists:coffee_commodities,id',
            'variety_id' => 'required|exists:coffee_varieties,id',
            'grade_id' => 'nullable|exists:coffee_grades,id',
            'harvest_id' => 'nullable|exists:coffee_harvests,id',
            'origin_land_id' => 'nullable|exists:farmer_lands,id',
            'quantity_kg' => 'required|numeric|min:0.01|max:100000',
            'processing_method' => ['required', \Illuminate\Validation\Rule::in(['natural', 'washed', 'honey', 'wet-hulled'])],
            'status' => ['nullable', \Illuminate\Validation\Rule::in(\App\Models\CoffeeLot::STATUSES)],
            'location' => 'nullable|string|max:255',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $commodityId = $this->input('commodity_id');
            $varietyId = $this->input('variety_id');

            if ($commodityId && $varietyId) {
                $variety = \App\Models\CoffeeVariety::find($varietyId);

                if ($variety && (int) $variety->commodity_id !== (int) $commodityId) {
                    $validator->errors()->add('variety_id', 'Varietas tidak termasuk komoditas yang dipilih.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'commodity_id.required' => 'Komoditas wajib dipilih',
            'variety_id.required' => 'Varietas wajib dipilih',
            'quantity_kg.required' => 'Kuantitas wajib diisi',
            'processing_method.required' => 'Metode pengolahan wajib dipilih',
        ];
    }
}
