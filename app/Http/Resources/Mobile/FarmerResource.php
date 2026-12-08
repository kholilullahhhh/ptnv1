<?php

namespace App\Http\Resources\Mobile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FarmerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'email'       => $this->email,
            'avatar'      => $this->avatar,
            'role'        => $this->whenLoaded('role', fn() => [
                'id'   => $this->role->id,
                'name' => $this->role->name,
                'slug' => $this->role->slug,
            ]),
            'group'       => $this->whenLoaded(
                'farmerProfile.group',
                fn() =>
                $this->farmerProfile->group ? [
                    'id'   => $this->farmerProfile->group->id,
                    'name' => $this->farmerProfile->group->name,
                ] : null
            ),
            'lands_count' => $this->whenCounted('lands'),
            'created_at'  => $this->created_at?->toIso8601String(),
            'updated_at'  => $this->updated_at?->toIso8601String(),
        ];
    }
}
