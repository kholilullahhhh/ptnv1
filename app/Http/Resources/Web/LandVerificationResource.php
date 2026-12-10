<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\LandVerification
 */
class LandVerificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'land_id'      => $this->land_id,
            'collector_id' => $this->collector_id,
            'status'       => $this->status,
            'notes'        => $this->notes,
            'photos'       => $this->photos ?? [],
            'verified_at'  => $this->verified_at?->toIso8601String(),

            'land' => $this->whenLoaded('land', fn() => [
                'id'      => $this->land->id,
                'code'    => $this->land->code ?? null,
                'status'  => $this->land->status ?? null,
                'farmer'  => $this->land->relationLoaded('farmer') && $this->land->farmer ? [
                    'id'   => $this->land->farmer->id,
                    'name' => $this->land->farmer->name,
                ] : null,
                'variety' => $this->land->relationLoaded('variety') && $this->land->variety ? [
                    'id'   => $this->land->variety->id,
                    'name' => $this->land->variety->name,
                ] : null,
            ]),

            'collector' => $this->whenLoaded('collector', fn() => [
                'id'   => $this->collector->id,
                'name' => $this->collector->name,
            ]),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
