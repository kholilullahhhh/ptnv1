<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Transaction
 */
class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'code'          => $this->code,
            'type'          => $this->type,
            'seller_id'     => $this->seller_id,
            'buyer_id'      => $this->buyer_id,
            'offer_id'      => $this->offer_id,
            'contract_id'   => $this->contract_id,
            'transacted_at' => $this->transacted_at?->toIso8601String(),
            'currency'      => $this->currency,
            'total_amount'  => $this->total_amount,
            'status'        => $this->status,
            'notes'         => $this->notes,

            'seller' => $this->whenLoaded('seller', fn() => [
                'id'   => $this->seller->id,
                'name' => $this->seller->name,
            ]),

            'buyer' => $this->whenLoaded('buyer', fn() => [
                'id'   => $this->buyer->id,
                'name' => $this->buyer->name,
            ]),

            'offer' => $this->whenLoaded('offer', fn() => [
                'id'   => $this->offer->id,
                'code' => $this->offer->code ?? null,
            ]),

            'items' => $this->whenLoaded('items', fn() => $this->items->map(fn($item) => [
                'id'        => $item->id,
                'lot_id'    => $item->lot_id,
                'quantity'  => $item->quantity ?? null,
                'price'     => $item->price ?? null,
                'subtotal'  => $item->subtotal ?? null,
                'lot'       => $item->relationLoaded('lot') && $item->lot ? [
                    'id'   => $item->lot->id,
                    'code' => $item->lot->code ?? null,
                ] : null,
            ])),

            'payments' => $this->whenLoaded('payments', fn() => $this->payments->map(fn($payment) => [
                'id'      => $payment->id,
                'amount'  => $payment->amount ?? null,
                'method'  => $payment->method ?? null,
                'status'  => $payment->status ?? null,
                'paid_at' => isset($payment->paid_at) ? $payment->paid_at?->toIso8601String() : null,
            ])),

            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}
