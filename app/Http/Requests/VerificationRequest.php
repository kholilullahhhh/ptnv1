<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class VerificationRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'land_id' => 'required|exists:farmer_lands,id',
            'action' => ['required', Rule::in(['approve', 'reject', 'request_revision'])],
            'report' => 'required|string',
            'checked_area' => 'required|numeric|min:0.01',
            'verified_area' => 'nullable|numeric|min:0',
            'coffee_type_observed' => 'nullable|string|max:255',
            'plant_condition' => 'nullable|string|max:255',
            'condition_report' => 'nullable|string',
            'notes' => 'nullable|string',
            'findings' => 'nullable|array',
            'photos' => 'nullable|array',
            'photos.*' => 'file|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'land_id.required' => 'Lahan wajib dipilih',
            'action.required' => 'Tindakan wajib dipilih',
            'report.required' => 'Laporan survei wajib diisi',
            'checked_area.required' => 'Luas yang diperiksa wajib diisi',
        ];
    }
}
