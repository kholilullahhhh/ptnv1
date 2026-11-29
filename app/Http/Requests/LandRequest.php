<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class LandRequest extends BaseRequest
{
    public function rules(): array
    {
        $landId = $this->route('land');

        $rules = [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'latitude' => 'nullable|numeric|min:-90|max:90',
            'longitude' => 'nullable|numeric|min:-180|max:180',
            'area_hectares' => 'required|numeric|min:0.01|max:10000',
            'variety_id' => 'nullable|exists:coffee_varieties,id',
            'planting_year' => 'nullable|integer|min:1900|max:' . (int) now()->year,
            'photos' => 'nullable|array',
            'photos.*' => 'file|image|max:2048',
        ];

        if ($this->isMethod('POST')) {
            $rules['farmer_id'] = ['required', 'exists:users,id'];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $userId = $this->input('farmer_id');

            if (! $userId) {
                return;
            }

            $user = \App\Models\User::find($userId);

            if ($user && ($user->role->slug ?? null) !== 'farmer') {
                $validator->errors()->add('farmer_id', 'User tersebut bukan petani.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lahan wajib diisi',
            'farmer_id.required' => 'Petani wajib dipilih',
            'area_hectares.required' => 'Luas lahan wajib diisi',
            'area_hectares.min' => 'Luas lahan minimal 0.01 hektar',
        ];
    }
}
