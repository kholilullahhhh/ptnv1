<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogOrderRequest;
use App\Models\CatalogOrder;
use App\Services\Catalog\CatalogOrderService;
use Illuminate\Http\Request;

class CatalogOrderController extends Controller
{
    public function __construct(protected CatalogOrderService $service) {}

    public function index(Request $request)
    {
        $orders = $this->service->paginated($request->only(['search', 'status', 'payment_status']));
        $stats = $this->service->stats();

        return view('pages.catalog-orders.index', compact('orders', 'stats'));
    }

    public function show(CatalogOrder $order)
    {
        $order->load('items');

        return view('pages.catalog-orders.show', compact('order'));
    }

    public function update(CatalogOrderRequest $request, CatalogOrder $order)
    {
        $this->service->adminUpdate($order, $request->validated());

        return redirect()->route('catalog-orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    /**
     * Tarik ulang status pembayaran dari API Midtrans (pengganti webhook
     * ketika notifikasi tidak sampai, mis. pada pengembangan lokal).
     */
    public function sync(CatalogOrder $order)
    {
        $before = $order->payment_status;
        $order = $this->service->syncPaymentStatus($order);

        if ($order->payment_status === $before) {
            return redirect()->route('catalog-orders.show', $order)
                ->with('info', 'Tidak ada perubahan status dari Midtrans (status saat ini: ' . $order->payment_status_label . ').');
        }

        return redirect()->route('catalog-orders.show', $order)
            ->with('success', 'Status pembayaran disinkronkan dari Midtrans: ' . $order->payment_status_label . '.');
    }
}
