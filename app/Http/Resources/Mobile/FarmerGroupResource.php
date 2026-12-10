<?php

namespace App\Http\Resources\Mobile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FarmerGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'leader'        => $this->whenLoaded('leader', fn () => [
                'id'    => $this->leader->id,
                'name'  => $this->leader->name,
                'email' => $this->leader->email,
            ]),
            'address'       => $this->address,
            'village'       => $this->village,
            'district'      => $this->district,
            'phone'         => $this->phone,
            'founded_at'    => $this->founded_at?->toDateString(),
            'status'        => $this->status,
            'notes'         => $this->notes,
            'members_count' => $this->whenCounted('members'),
            'created_at'    => $this->created_at?->toIso8601String(),
            'updated_at'    => $this->updated_at?->toIso8601String(),
        ];
    }
}