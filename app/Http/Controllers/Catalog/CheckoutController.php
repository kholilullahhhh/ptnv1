<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Services\Catalog\CartService;
use App\Services\Catalog\CatalogOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cart,
        protected CatalogOrderService $orders
    ) {}

    public function index()
    {
        $items = $this->cart->items();
        if ($items === []) {
            return redirect()->route('public.catalog.index')
                ->with('error', 'Keranjang masih kosong. Pilih produk terlebih dahulu.');
        }

        $subtotal = array_sum(array_column($items, 'subtotal'));

        return view('pages.public.checkout.index', compact('items', 'subtotal'));
    }

    public function store(CheckoutRequest $request)
    {
        try {
            $order = $this->orders->createFromCart($request->validated());
        } catch (ValidationException $e) {
            return redirect()->route('public.cart.index')
                ->with('error', $e->validator->errors()->first());
        }

        try {
            $url = $this->orders->startPayment($order);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('public.checkout.index')
                ->withInput()
                ->with('error', $e->getMessage() ?: 'Gagal memulai pembayaran.');
        }

        $this->cart->clear();

        return Str::startsWith($url, ['http://', 'https://'])
            ? redirect()->away($url)
            : redirect()->to($url);
    }

    public function finish(Request $request, string $order)
    {
        $orderModel = $this->orders->findByCode($order) ?? abort(404);
        $this->orders->authorizeToken($orderModel, $request->query('token'));

        // Rekonsiliasi langsung ke Midtrans: webhook tidak dapat menjangkau
        // localhost, sehingga status pesanan bisa tetap "menunggu pembayaran"
        // padahal pembayaran di Snap sandbox sudah selesai.
        $orderModel = $this->orders->syncPaymentStatus($orderModel);

        return view('pages.public.checkout.finish', ['order' => $orderModel]);
    }

    public function simulate(Request $request, string $order)
    {
        $orderModel = $this->orders->findByCode($order) ?? abort(404);
        $this->orders->authorizeToken($orderModel, $request->query('token'));

        if (! $orderModel->is_awaiting_payment) {
            return redirect()->route('public.checkout.finish', [
                'order' => $orderModel->code,
                'token' => $orderModel->access_token,
            ]);
        }

        return view('pages.public.checkout.simulate', ['order' => $orderModel]);
    }

    public function simulatePay(Request $request, string $order)
    {
        $orderModel = $this->orders->findByCode($order) ?? abort(404);
        $this->orders->authorizeToken($orderModel, $request->query('token'));

        if ($orderModel->is_awaiting_payment) {
            $this->orders->markPaid($orderModel, ['payment_method' => 'simulation']);
        }

        return redirect()->route('public.checkout.finish', [
            'order' => $orderModel->code,
            'token' => $orderModel->access_token,
        ])->with('success', 'Pembayaran simulasi berhasil. Pesanan ditandai lunas.');
    }

    public function simulateCancel(Request $request, string $order)
    {
        $orderModel = $this->orders->findByCode($order) ?? abort(404);
        $this->orders->authorizeToken($orderModel, $request->query('token'));

        if ($orderModel->is_awaiting_payment) {
            $this->orders->markFailed($orderModel, 'cancelled', 'cancelled');
        }

        return redirect()->route('public.checkout.finish', [
            'order' => $orderModel->code,
            'token' => $orderModel->access_token,
        ])->with('success', 'Pesanan dibatalkan dan stok produk dikembalikan.');
    }
}
