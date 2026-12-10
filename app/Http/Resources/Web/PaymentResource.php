<?php

namespace App\Http\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Payment
 */
class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'code'           => $this->code,
            'contract_id'    => $this->contract_id,
            'transaction_id' => $this->transaction_id,
            'payer_id'       => $this->payer_id,
            'payer'          => $this->whenLoaded('payer', fn() => $this->payer ? [
                'id'   => $this->payer->id,
                'name' => $this->payer->name,
            ] : null),
            'payee_id'       => $this->payee_id,
            'payee'          => $this->whenLoaded('payee', fn() => $this->payee ? [
                'id'   => $this->payee->id,
                'name' => $this->payee->name,
            ] : null),
            // Dikirim sebagai string (decimal:2) agar presisi tidak hilang
            'amount'         => $this->amount,
            'currency'       => $this->currency,
            'method'         => $this->method,
            'paid_at'        => $this->paid_at?->toIso8601String(),
            'status'         => $this->status,
            'reference'      => $this->reference,
            'notes'          => $this->notes,
            'confirmed_at'   => $this->confirmed_at?->toIso8601String(),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
