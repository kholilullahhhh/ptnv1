<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\Catalog\CatalogOrderService;
use App\Services\Catalog\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans, CatalogOrderService $orders)
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            Log::warning('Midtrans notification: signature tidak valid', ['order_id' => $payload['order_id'] ?? null]);

            return response('Invalid signature', 403);
        }

        $orderId = $payload['order_id'] ?? null;
        $order = is_string($orderId) ? $orders->findByCode($orderId) : null;
        if (! $order) {
            return response('Order not found', 404);
        }

        if (! $midtrans->grossMatches($order, $payload['gross_amount'] ?? null)) {
            Log::warning('Midtrans notification: gross_amount tidak cocok', ['order_id' => $order->code]);

            return response('Invalid amount', 400);
        }

        $orders->applyNotification($order, $payload);

        return response('OK', 200);
    }
}
