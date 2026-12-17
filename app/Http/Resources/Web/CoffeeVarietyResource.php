<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CoffeeVariety
 */
class CoffeeVarietyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'commodity_id' => $this->commodity_id,
            'klon'         => $this->klon,
            'name'         => $this->name,
            'slug'         => $this->slug,
            'description'  => $this->description,
            'is_active'    => (bool) $this->is_active,

            'commodity' => $this->whenLoaded('commodity', fn () => [
                'id'   => $this->commodity->id,
                'name' => $this->commodity->name,
            ]),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}