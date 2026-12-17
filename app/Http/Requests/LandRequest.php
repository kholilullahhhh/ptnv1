<?php

namespace App\Http\Requests;

use App\Rules\ValidLandBoundary;
use App\Rules\ValidLandDetails;

class LandRequest extends BaseRequest
{
    /**
     * Decode GeoJSON string yang dikirim hidden input / API menjadi array.
     * JSON invalid dibiarkan agar rule validasi memberi pesan yang jelas.
     */
    protected function prepareForValidation(): void
    {
        foreach (['boundary_geojson', 'detail_geojson'] as $field) {
            $value = $this->input($field);

            if (is_string($value) && trim($value) !== '') {
                $decoded = json_decode($value, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    $this->merge([$field => $decoded]);
                }
            }
        }

        if (is_string($this->input('description'))) {
            $this->merge(['description' => trim((string) $this->input('description'))]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:2000',
            'description' => 'nullable|string|max:5000',
            'latitude' => 'nullable|numeric|min:-90|max:90',
            'longitude' => 'nullable|numeric|min:-180|max:180',
            'area_hectares' => 'nullable|numeric|min:0|max:10000',
            'boundary_geojson' => ['nullable', 'array', new ValidLandBoundary],
            'detail_geojson' => ['nullable', 'array', new ValidLandDetails],
            'plant_count' => 'nullable|integer|min:0|max:1000000',
            'variety_id' => 'nullable|exists:clones,id',
            'planting_year' => 'nullable|integer|min:1900|max:' . (int) now()->year,
            'altitude_mdpl' => 'nullable|numeric|min:0|max:5000',
            'photos' => 'nullable|array',
            'photos.*' => 'file|image|max:2048',
        ];

        if ($this->isMethod('POST')) {
            $rules['farmer_id'] = ['required', 'exists:users,id'];
        }

        // Petani hanya mengisi nama lahan. Luas, titik lokasi, foto, dan data
        // lainnya dilengkapi collector pada form verifikasi/survei.

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $userId = $this->input('farmer_id');

            if ($userId) {
                $user = \App\Models\User::find($userId);

                if ($user && ($user->role->slug ?? null) !== 'farmer') {
                    $validator->errors()->add('farmer_id', 'User tersebut bukan petani.');
                }
            }

            $hasBoundary = ! empty($this->input('boundary_geojson'));
            $area = $this->input('area_hectares');

            $isFarmer = (auth()->user()->role->slug ?? '') === 'farmer';

            if (
                ! $hasBoundary &&
                ! $isFarmer &&
                ($area === null || $area === '' || (float) $area <= 0) &&
                ! $validator->errors()->has('area_hectares')
            ) {
                $validator->errors()->add(
                    'area_hectares',
                    'Isi luas perkiraan atau gambar batas lahan pada peta agar luas dapat dihitung otomatis.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lahan wajib diisi',
            'farmer_id.required' => 'Petani wajib dipilih',
            'farmer_id.exists' => 'Petani yang dipilih tidak ditemukan',
            'area_hectares.required' => 'Isi perkiraan luas lahan (hektare)',
            'area_hectares.min' => 'Luas lahan minimal 0,01 hektare',
            'area_hectares.max' => 'Luas lahan terlalu besar, periksa kembali',
            'altitude_mdpl.numeric' => 'Ketinggian harus berupa angka (mdpl)',
            'altitude_mdpl.min' => 'Ketinggian tidak boleh negatif',
            'altitude_mdpl.max' => 'Ketinggian maksimal 5.000 mdpl',
            'boundary_geojson.array' => 'Format batas lahan (GeoJSON) tidak valid',
            'detail_geojson.array' => 'Format detail perkebunan (GeoJSON) tidak valid',
        ];
    }
}
