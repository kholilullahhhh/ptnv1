<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Form gabungan collector: melengkapi data lahan lalu mencatat hasil
 * verifikasi dalam satu kali simpan.
 */
class LandSurveyRequest extends LandRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        // Lahan sudah ditentukan dari URL, bukan dari dropdown.
        unset($rules['farmer_id']);

        // Pada form survei, varietas wajib ada sebelum menyetujui lahan
        // agar data yang terverifikasi tidak setengah jadi.
        $rules['variety_id'] = [
            'nullable',
            'exists:coffee_varieties,id',
            Rule::requiredIf(fn () => $this->input('action') === 'approve'),
        ];

        return array_merge($rules, [
            'action' => ['required', Rule::in(['approve', 'reject', 'request_revision'])],
            'report' => 'required|string',
            'checked_area' => 'required|numeric|min:0.01',
            'verified_area' => 'nullable|numeric|min:0',
            'coffee_type_observed' => 'nullable|string|max:255',
            'plant_condition' => 'nullable|string|max:255',
            'condition_report' => 'nullable|string',
            'notes' => 'nullable|string',
            'verification_photos' => 'nullable|array',
            'verification_photos.*' => 'file|image|max:2048',
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'variety_id.required' => 'Pilih jenis kopi sebelum menyetujui (verifikasi) lahan.',
            'action.required' => 'Pilih tindakan verifikasi',
            'report.required' => 'Laporan survei wajib diisi',
            'checked_area.required' => 'Luas yang diperiksa wajib diisi',
            'checked_area.min' => 'Luas yang diperiksa minimal 0,01 hektare',
        ]);
    }
}
