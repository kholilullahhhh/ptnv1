<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Offer
 */
class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'code'           => $this->code,
            'direction'      => $this->direction,
            'status'         => $this->status,
            'offerer_id'     => $this->offerer_id,
            'offerer'        => $this->whenLoaded('offerer', fn() => $this->userSummary($this->offerer)),
            'receiver_id'    => $this->receiver_id,
            'receiver'       => $this->whenLoaded('receiver', fn() => $this->userSummary($this->receiver)),
            'lot_id'         => $this->lot_id,
            'lot'            => $this->whenLoaded('lot', fn() => $this->lot ? [
                'id'   => $this->lot->id,
                'code' => $this->lot->code,
            ] : null),
            'commodity_id'   => $this->commodity_id,
            'commodity'      => $this->whenLoaded('commodity', fn() => $this->nameSummary($this->commodity)),
            'variety_id'     => $this->variety_id,
            'variety'        => $this->whenLoaded('variety', fn() => $this->nameSummary($this->variety)),
            'grade_id'       => $this->grade_id,
            'grade'          => $this->whenLoaded('grade', fn() => $this->nameSummary($this->grade)),
            // Angka desimal dikirim sebagai string agar presisi tidak hilang
            'quantity_kg'    => $this->quantity_kg,
            'unit_price'     => $this->unit_price,
            'currency'       => $this->currency,
            'total_amount'   => $this->total_amount,
            'valid_until'    => $this->valid_until?->toDateString(),
            'notes'          => $this->notes,
            'accepted_at'    => $this->accepted_at?->toIso8601String(),
            'transaction_id' => $this->transaction_id,
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }

    private function userSummary($user): ?array
    {
        return $user ? ['id' => $user->id, 'name' => $user->name] : null;
    }

    private function nameSummary($model): ?array
    {
        return $model ? ['id' => $model->id, 'name' => $model->name] : null;
    }
}
