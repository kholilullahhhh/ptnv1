<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PriceFormula
 */
class PriceFormulaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                       => $this->id,

            'name'                     => $this->name,

            'commodity_id'             => $this->commodity_id,
            'commodity'                => $this->whenLoaded('commodity', fn () => $this->commodity ? [
                'id'   => $this->commodity->id,
                'name' => $this->commodity->name,
            ] : null),

            'variety_id'               => $this->variety_id,
            'variety'                  => $this->whenLoaded('variety', fn () => $this->variety ? [
                'id'   => $this->variety->id,
                'name' => $this->variety->name,
            ] : null),

            'grade_id'                 => $this->grade_id,
            'grade'                    => $this->whenLoaded('grade', fn () => $this->grade ? [
                'id'   => $this->grade->id,
                'name' => $this->grade->name,
            ] : null),

            'processing_cost_per_kg'   => $this->processing_cost_per_kg,
            'distribution_cost_per_kg' => $this->distribution_cost_per_kg,
            'margin_percent'           => $this->margin_percent,
            'target_currency'          => $this->target_currency,

            'is_active'                => (bool) $this->is_active,
            'version'                  => $this->version,

            'created_at'               => $this->created_at?->toIso8601String(),
            'updated_at'               => $this->updated_at?->toIso8601String(),
        ];
    }
}
