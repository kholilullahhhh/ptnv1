<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\Catalog\CatalogOrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected CatalogOrderService $orders) {}

    public function show(Request $request, string $order)
    {
        $orderModel = $this->orders->findByCode($order) ?? abort(404);
        $this->orders->authorizeToken($orderModel, $request->query('token'));

        // Selaraskan status bila webhook belum sampai (mis. saat lokal).
        $orderModel = $this->orders->syncPaymentStatus($orderModel);

        return view('pages.public.order.show', ['order' => $orderModel]);
    }
}
