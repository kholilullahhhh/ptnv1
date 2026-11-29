<?php

namespace App\Http\Requests;

class HarvestRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'land_id' => 'required|exists:farmer_lands,id',
            'variety_id' => 'required|exists:coffee_varieties,id',
            'harvest_date' => 'required|date|before_or_equal:today',
            'season' => 'required|string|max:20',
            'quantity_kg' => 'required|numeric|min:0.01|max:100000',
            'notes' => 'nullable|string',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $landId = $this->input('land_id');

            if (! $landId) {
                return;
            }

            $land = \App\Models\FarmerLand::find($landId);

            if (! $land) {
                return;
            }

            $user = auth()->user();
            $isAdmin = in_array($user->role->slug ?? '', ['super-admin', 'admin'], true);

            // Hanya petani pemilik lahan (atau admin) yang boleh mencatat panen di lahan tsb
            if (! $isAdmin && $land->farmer_id !== $user->id) {
                $validator->errors()->add('land_id', 'Anda hanya dapat mencatat panen pada lahan milik Anda sendiri.');
            }

            // Hanya lahan terverifikasi yang menghasilkan panen/lot sah (business rule #1)
            if ($land->status !== 'verified' && ! $this->isMethod('PUT') && ! $this->isMethod('PATCH')) {
                $validator->errors()->add('land_id', 'Hanya lahan terverifikasi yang dapat mencatat panen.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'land_id.required' => 'Lahan wajib dipilih',
            'variety_id.required' => 'Varietas wajib dipilih',
            'harvest_date.required' => 'Tanggal panen wajib diisi',
            'harvest_date.before_or_equal' => 'Tanggal panen tidak boleh di masa depan',
            'season.required' => 'Musim panen wajib diisi',
            'quantity_kg.required' => 'Kuantitas wajib diisi',
            'quantity_kg.min' => 'Kuantitas minimal 0.01 kg',
        ];
    }
}
