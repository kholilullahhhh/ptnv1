<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CollectorAssignment
 */
class AssignmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'status'       => $this->status,
            'land_id'      => $this->land_id,
            'land'         => $this->whenLoaded('land', fn () => [
                'id'   => $this->land?->id,
                'name' => $this->land?->name,
            ]),
            'collector_id' => $this->collector_id,
            'collector'    => $this->whenLoaded('collector', fn () => [
                'id'   => $this->collector?->id,
                'name' => $this->collector?->name,
            ]),
            'notes'        => $this->notes,
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
