<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class FarmerGroupRequest extends BaseRequest
{
    public function rules(): array
    {
        $groupId = $this->route('farmer_group');

        return [
            'name' => ['required', 'string', 'max:150'],
            'leader_user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::unique('farmer_groups', 'leader_user_id')->ignore($groupId),
            ],
            'address' => ['nullable', 'string', 'max:1000'],
            'village' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'founded_at' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $userId = $this->input('leader_user_id');

            if (! $userId) {
                return;
            }

            $user = User::with('role')->find($userId);

            if ($user && ($user->role->slug ?? null) !== 'farmer') {
                $validator->errors()->add(
                    'leader_user_id',
                    'Ketua kelompok harus user dengan role "farmer" (Ketua Petani).'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelompok wajib diisi',
            'leader_user_id.required' => 'Ketua kelompok wajib dipilih',
            'leader_user_id.exists' => 'User ketua tidak ditemukan',
            'leader_user_id.unique' => 'User tersebut sudah menjadi ketua kelompok lain',
            'founded_at.before_or_equal' => 'Tanggal berdiri tidak boleh di masa depan',
            'status.required' => 'Status kelompok wajib dipilih',
        ];
    }
}
