<?php
namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Contract
 */
class ContractResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,

            'buyer'        => $this->whenLoaded('buyer', fn () => [
                'id'   => $this->buyer?->id,
                'name' => $this->buyer?->name,
            ]),

            'seller'       => $this->whenLoaded('seller', fn () => [
                'id'   => $this->seller?->id,
                'name' => $this->seller?->name,
            ]),

            'commodity'    => $this->whenLoaded('commodity', fn () => [
                'id'   => $this->commodity?->id,
                'name' => $this->commodity?->name,
            ]),

            'grade'        => $this->whenLoaded('grade', fn () => [
                'id'   => $this->grade?->id,
                'name' => $this->grade?->name,
            ]),

            'quantity_kg'  => $this->quantity_kg,
            'unit_price'   => $this->unit_price,
            'total_value'  => $this->total_value,

            'payments'     => $this->whenLoaded('payments'),
            'transactions' => $this->whenLoaded('transactions'),

            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
