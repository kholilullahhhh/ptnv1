<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Harga acuan global: data INDIKATIF, bukan harga transaksi.
 *
 * @mixin \App\Models\GlobalPrice
 */
class GlobalPriceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'commodity_id'   => $this->commodity_id,
            'commodity'      => $this->whenLoaded('commodity', fn () => [
                'id'   => $this->commodity?->id,
                'name' => $this->commodity?->name,
            ]),
            'variety_id'     => $this->variety_id,
            'variety'        => $this->whenLoaded('variety', fn () => [
                'id'   => $this->variety?->id,
                'name' => $this->variety?->name,
            ]),
            'source'         => $this->source,
            // Dikirim sebagai string (decimal:6) agar presisi tidak hilang
            'price'          => $this->price,
            'currency'       => $this->currency,
            'unit'           => $this->unit,
            'effective_date' => $this->effective_date?->toDateString(),
            'fetched_at'     => $this->fetched_at?->toIso8601String(),
            'status'         => $this->status,
            'notes'          => $this->notes,
            'created_by'     => $this->created_by,
            'creator'        => $this->whenLoaded('creator', fn () => [
                'id'   => $this->creator?->id,
                'name' => $this->creator?->name,
            ]),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
