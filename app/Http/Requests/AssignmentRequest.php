<?php

namespace App\Http\Requests;

class AssignmentRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'land_id' => 'required|exists:farmer_lands,id',
            'collector_id' => 'required|exists:users,id',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $land = \App\Models\FarmerLand::find($this->input('land_id'));

            if ($land && $land->status !== 'submitted') {
                $validator->errors()->add('land_id', 'Hanya lahan berstatus diajukan (submitted) yang dapat ditugaskan.');
            }

            $collectorId = $this->input('collector_id');

            if ($collectorId) {
                $user = \App\Models\User::find($collectorId);

                if ($user && ($user->role->slug ?? null) !== 'collector') {
                    $validator->errors()->add('collector_id', 'User tersebut bukan collector.');
                }

                $active = \App\Models\CollectorAssignment::where('collector_id', $collectorId)
                    ->whereIn('status', ['assigned', 'in_progress'])
                    ->exists();

                if ($active) {
                    $validator->errors()->add('collector_id', 'Collector masih memiliki penugasan aktif.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'land_id.required' => 'Lahan wajib dipilih',
            'land_id.exists' => 'Lahan tidak ditemukan',
            'collector_id.required' => 'Collector wajib dipilih',
            'collector_id.exists' => 'Collector tidak ditemukan',
        ];
    }
}
