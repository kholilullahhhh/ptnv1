<?php

namespace App\Http\Resources\Web;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Format respons laporan ringkasan.
 * $resource = ringkasan (summary); transaksi dan pembayaran dikirim lewat constructor.
 */
class ReportResource extends JsonResource
{
    public function __construct(
        $summary,
        protected $transactions,
        protected $payments
    ) {
        parent::__construct($summary);
    }

    public function toArray(Request $request): array
    {
        return [
            'summary'      => $this->resource,
            // Belum ada model Transaction, jadi diteruskan apa adanya
            'transactions' => $this->transactions,
            'payments'     => collect($this->payments)
                ->map(fn ($payment) => $payment instanceof Payment
                    ? (new PaymentResource($payment))->resolve($request)
                    : $payment)
                ->values(),
        ];
    }
}