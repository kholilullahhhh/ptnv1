<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class OrganizationRequest extends BaseRequest
{
    public function rules(): array
    {
        $rules = [
            'type' => ['required', Rule::in(['kelompok', 'cooperative', 'exporter', 'prosesor'])],
            'name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'npwp' => 'nullable|string|max:30',
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];

        // user_id hanya diwajibkan saat pembuatan; pada update tautan user tidak diubah
        if ($this->isMethod('POST')) {
            $rules['user_id'] = [
                'required',
                'exists:users,id',
                Rule::unique('organizations', 'user_id'),
            ];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $userId = $this->input('user_id');
            $type = $this->input('type');

            if (! $userId || ! $type) {
                return;
            }

            $user = User::find($userId);

            if ($user && ($user->role->slug ?? null) !== $type) {
                $validator->errors()->add(
                    'user_id',
                    'User tersebut tidak memiliki role "' . $type . '". Pilih user dengan role yang sesuai.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Jenis organisasi wajib dipilih',
            'type.in' => 'Jenis organisasi tidak valid',
            'name.required' => 'Nama organisasi wajib diisi',
            'user_id.required' => 'User penghubung wajib dipilih',
            'user_id.unique' => 'User tersebut sudah terhubung ke organisasi lain',
            'user_id.exists' => 'User tidak ditemukan',
            'status.required' => 'Status wajib dipilih',
        ];
    }
}
