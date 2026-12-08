<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PriceCalculation
 */
class PriceCalculationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,

            'formula_id'       => $this->formula_id,
            'formula'          => $this->whenLoaded('formula', fn () => $this->formula ? [
                'id'   => $this->formula->id,
                'name' => $this->formula->name,
            ] : null),

            'global_price_id'  => $this->global_price_id,
            'global_price'     => $this->whenLoaded('globalPrice', fn () => $this->globalPrice ? [
                'id' => $this->globalPrice->id,
            ] : null),

            'exchange_rate_id' => $this->exchange_rate_id,
            'exchange_rate'    => $this->whenLoaded('exchangeRate', fn () => $this->exchangeRate ? [
                'id' => $this->exchangeRate->id,
            ] : null),

            'lot_id'           => $this->lot_id,
            'lot'              => $this->whenLoaded('lot', fn () => $this->lot ? [
                'id' => $this->lot->id,
            ] : null),

            'commodity_id'     => $this->commodity_id,
            'commodity'        => $this->whenLoaded('commodity', fn () => $this->commodity ? [
                'id'   => $this->commodity->id,
                'name' => $this->commodity->name,
            ] : null),

            'grade_id'         => $this->grade_id,
            'grade'            => $this->whenLoaded('grade', fn () => $this->grade ? [
                'id'   => $this->grade->id,
                'name' => $this->grade->name,
            ] : null),

            'quantity_kg'      => $this->quantity_kg,
            'inputs'           => $this->inputs,

            'indicative_price' => $this->indicative_price,
            'currency'         => $this->currency,

            'calculated_at'    => $this->calculated_at?->toIso8601String(),

            'created_by'       => $this->created_by,
            'creator'          => $this->whenLoaded('creator', fn () => $this->creator ? [
                'id'   => $this->creator->id,
                'name' => $this->creator->name,
            ] : null),

            'created_at'       => $this->created_at?->toIso8601String(),
            'updated_at'       => $this->updated_at?->toIso8601String(),
        ];
    }
}
