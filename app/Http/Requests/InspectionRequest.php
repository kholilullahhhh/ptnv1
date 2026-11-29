<?php

namespace App\Http\Requests;

class InspectionRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'lot_id' => 'required|exists:coffee_lots,id',
            'total_score' => 'required|numeric|min:0|max:100',
            'moisture_content' => 'nullable|numeric|min:0|max:100',
            'defect_count' => 'nullable|integer|min:0',
            'cup_notes' => 'nullable|string',
            'details' => 'nullable|array',
            'notes' => 'nullable|string',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $lotId = $this->input('lot_id');

            if (! $lotId) {
                return;
            }

            $lot = \App\Models\CoffeeLot::find($lotId);

            if (! $lot) {
                return;
            }

            $user = auth()->user();
            $slug = $user->role->slug ?? '';

            if (! in_array($slug, ['super-admin', 'admin', 'collector'], true) && $lot->owner_id !== $user->id) {
                $validator->errors()->add('lot_id', 'Anda hanya dapat memeriksa lot milik Anda sendiri.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'lot_id.required' => 'Lot wajib dipilih',
            'lot_id.exists' => 'Lot tidak ditemukan',
            'total_score.required' => 'Skor wajib diisi',
            'total_score.max' => 'Skor maksimal 100',
        ];
    }
}
