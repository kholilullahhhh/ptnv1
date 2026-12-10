<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\StockMovement
 */
class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'lot_id'        => $this->lot_id,
            'movement_type' => $this->movement_type,
            'quantity_kg'   => $this->quantity_kg,
            'before_qty'    => $this->before_qty,
            'after_qty'     => $this->after_qty,

            'from_owner_id' => $this->from_owner_id,
            'to_owner_id'   => $this->to_owner_id,

            'reference_type' => $this->reference_type,
            'reference_id'   => $this->reference_id,

            'notes'      => $this->notes,
            'created_by' => $this->created_by,

            'lot' => $this->whenLoaded('lot', fn () => [
                'id'   => $this->lot->id,
                'code' => $this->lot->code ?? null,
            ]),

            'from_owner' => $this->whenLoaded('fromOwner', fn () => [
                'id'   => $this->fromOwner->id,
                'name' => $this->fromOwner->name,
            ]),

            'to_owner' => $this->whenLoaded('toOwner', fn () => [
                'id'   => $this->toOwner->id,
                'name' => $this->toOwner->name,
            ]),

            'creator' => $this->whenLoaded('creator', fn () => [
                'id'   => $this->creator->id,
                'name' => $this->creator->name,
            ]),

            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}