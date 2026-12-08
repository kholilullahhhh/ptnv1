<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class FarmerProfileRequest extends BaseRequest
{
    public function rules(): array
    {
        $farmerId = $this->route('farmer');

        $rules = [
            'farmer_group_id' => ['required', 'integer', 'exists:farmer_groups,id'],
            'nik' => ['required', 'string', 'max:20', Rule::unique('farmer_profiles', 'nik')->ignore($farmerId)],
            'birth_date' => 'nullable|date|before:today',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'bank_account' => 'nullable|string|max:255',
        ];

        if ($this->isMethod('POST')) {
            $rules['user_id'] = [
                'required',
                'exists:users,id',
                Rule::unique('farmer_profiles', 'user_id'),
            ];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $userId = $this->input('user_id');

            if (! $userId) {
                return;
            }

            $user = User::find($userId);

            if ($user && ($user->role->slug ?? null) !== 'farmer') {
                $validator->errors()->add(
                    'user_id',
                    'User tersebut bukan petani. Pilih user dengan role "farmer".'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User petani wajib dipilih',
            'user_id.unique' => 'User tersebut sudah memiliki profil petani',
            'user_id.exists' => 'User tidak ditemukan',
            'farmer_group_id.required' => 'Kelompok petani wajib dipilih',
            'farmer_group_id.exists' => 'Kelompok petani tidak ditemukan',
            'nik.required' => 'NIK wajib diisi',
            'nik.unique' => 'NIK sudah terdaftar',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini',
        ];
    }
}
