<?php

namespace App\Services\Catalog;

use App\Models\CatalogOrder;
use App\Models\Products;
use App\Repositories\CatalogOrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CatalogOrderService
{
    public function __construct(
        protected CatalogOrderRepository $repository,
        protected CartService $cart,
        protected MidtransService $midtrans
    ) {}

    public function paginated(array $filters)
    {
        return $this->repository->paginated($filters);
    }

    public function find(int $id): CatalogOrder
    {
        return $this->repository->find($id)->load('items');
    }

    public function findByCode(string $code): ?CatalogOrder
    {
        return $this->repository->findByCode($code);
    }

    public function stats(): array
    {
        return $this->repository->stats();
    }

    public function authorizeToken(CatalogOrder $order, mixed $token): void
    {
        if (! is_string($token) || $token === '' || ! hash_equals((string) $order->access_token, $token)) {
            abort(404);
        }
    }

    /**
     * Buat order dari isi keranjang, kurangi stok (reservasi), snapshot harga.
     */
    public function createFromCart(array $data): CatalogOrder
    {
        $quantities = $this->cart->quantities();

        if ($quantities === []) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        return DB::transaction(function () use ($quantities, $data) {
            $products = Products::query()
                ->whereIn('id', array_keys($quantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lines = [];
            $subtotal = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Ada produk di keranjang yang sudah tidak tersedia.',
                    ]);
                }

                $quantity = (int) $quantity;
                if ($quantity < 1) {
                    continue;
                }

                if ((int) $product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok ' . $product->name . ' tidak mencukupi (tersisa ' . $product->quantity . ').',
                    ]);
                }

                $lineSubtotal = (int) $product->price * $quantity;
                $subtotal += $lineSubtotal;

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'product_slug' => $product->slug,
                    'unit' => $product->unit,
                    'unit_price' => (int) $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                    'weight_grams' => $product->weight_grams,
                    'image' => $product->cover,
                ];
            }

            if ($lines === []) {
                throw ValidationException::withMessages([
                    'cart' => 'Tidak ada produk valid di keranjang.',
                ]);
            }

            $code = $this->generateCode();

            $order = CatalogOrder::create([
                'code' => $code,
                'access_token' => Str::random(48),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'city' => $data['city'] ?? null,
                'province' => $data['province'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'status' => 'pending',
                'payment_status' => 'pending',
                'midtrans_order_id' => $code,
                'expires_at' => now()->addHours(24),
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
                Products::query()
                    ->whereKey($line['product_id'])
                    ->decrement('quantity', $line['quantity']);
            }

            return $order->load('items');
        });
    }

    /**
     * Mulai pembayaran: Snap Midtrans (redirect) atau mode simulasi lokal.
     * Mengembalikan URL tujuan browser.
     */
    public function startPayment(CatalogOrder $order): string
    {
        if ($this->midtrans->isConfigured()) {
            try {
                $snap = $this->midtrans->createSnapTransaction($order);
            } catch (\Throwable $e) {
                report($e);
                $this->markFailed($order, 'failed', 'failed');

                throw new RuntimeException('Gagal membuat transaksi Midtrans.', 0, $e);
            }

            $order->update([
                'snap_token' => $snap['token'] ?? null,
                'snap_redirect_url' => $snap['redirect_url'],
                'payment_method' => $order->payment_method ?: 'midtrans',
            ]);

            return $snap['redirect_url'];
        }

        if ($this->midtrans->isSimulation()) {
            $order->update(['payment_method' => 'simulation']);

            return route('public.checkout.simulate', [
                'order' => $order->code,
                'token' => $order->access_token,
            ]);
        }

        $this->markFailed($order, 'failed', 'failed');

        throw new RuntimeException('Pembayaran Midtrans belum dikonfigurasi.');
    }

    /**
     * Rekonsiliasi status pembayaran dengan API Midtrans.
     *
     * Webhook hanya bekerja bila server dapat dijangkau Midtrans (tidak bisa
     * di localhost) dan bisa terlambat. Metode ini memastikan halaman status
     * dan admin tetap memperoleh status terbaru.
     */
    public function syncPaymentStatus(CatalogOrder $order): CatalogOrder
    {
        if (! $this->midtrans->isConfigured() || ! $order->midtrans_order_id) {
            return $order;
        }

        if (in_array($order->payment_status, ['paid', 'refunded'], true)) {
            return $order;
        }

        try {
            $payload = $this->midtrans->fetchTransactionStatus($order->midtrans_order_id);
        } catch (\Throwable $e) {
            report($e);

            return $order;
        }

        if (! is_array($payload) || ($payload['order_id'] ?? null) !== $order->code) {
            return $order;
        }

        if (! $this->midtrans->grossMatches($order, $payload['gross_amount'] ?? null)) {
            return $order;
        }

        return $this->applyNotification($order, $payload);
    }

    public function applyNotification(CatalogOrder $order, array $payload): CatalogOrder
    {
        $state = $this->midtrans->resolvePaymentState($payload);
        $attributes = array_filter([
            'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
            'payment_method' => $payload['payment_type'] ?? null,
        ], fn ($value) => filled($value));
        $attributes['notification_payload'] = $payload;

        if ($state === 'paid') {
            return $this->markPaid($order, $attributes);
        }

        if ($state === 'pending') {
            DB::transaction(function () use ($order, $attributes) {
                $fresh = CatalogOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
                if ($fresh->payment_status === 'paid') {
                    return;
                }

                $fresh->update([
                    'midtrans_transaction_id' => $attributes['midtrans_transaction_id'] ?? $fresh->midtrans_transaction_id,
                    'payment_method' => $attributes['payment_method'] ?? $fresh->payment_method,
                    'notification_payload' => $attributes['notification_payload'],
                ]);
            });

            return $order->refresh()->load('items');
        }

        if ($state === 'refunded') {
            DB::transaction(function () use ($order, $attributes) {
                $fresh = CatalogOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
                $fresh->update(array_merge([
                    'status' => 'cancelled',
                    'payment_status' => 'refunded',
                ], $attributes));
                $this->releaseStock($fresh);
            });

            return $order->refresh()->load('items');
        }

        $status = match ($state) {
            'expired' => 'expired',
            'cancelled' => 'cancelled',
            default => 'failed',
        };
        $paymentStatus = in_array($state, ['expired', 'cancelled'], true) ? $state : 'failed';

        return $this->markFailed($order, $status, $paymentStatus, $attributes);
    }

    public function markPaid(CatalogOrder $order, array $attributes = []): CatalogOrder
    {
        DB::transaction(function () use ($order, $attributes) {
            $fresh = CatalogOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($fresh->payment_status === 'paid') {
                $delta = array_intersect_key($attributes, array_flip([
                    'midtrans_transaction_id',
                    'payment_method',
                    'notification_payload',
                ]));
                if ($delta !== []) {
                    $fresh->update($delta);
                }

                return;
            }

            // Bila stok sempat dikembalikan (order dibatalkan/kedaluwarsa),
            // reservasi ulang sebisanya sebelum menandai lunas.
            if ($fresh->stock_released_at !== null) {
                $this->reReserveReleasedStock($fresh);
            }

            $fresh->update(array_merge([
                'payment_status' => 'paid',
                'status' => in_array($fresh->status, ['pending', 'failed', 'expired', 'cancelled'], true)
                    ? 'paid'
                    : $fresh->status,
                'paid_at' => $fresh->paid_at ?? now(),
                'stock_released_at' => null,
            ], $attributes));
        });

        return $order->refresh()->load('items');
    }

    public function markFailed(CatalogOrder $order, string $status, string $paymentStatus, array $attributes = []): CatalogOrder
    {
        DB::transaction(function () use ($order, $status, $paymentStatus, $attributes) {
            $fresh = CatalogOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            // Notifikasi gagal yang terlambat tidak boleh menurunkan order lunas.
            if ($fresh->payment_status === 'paid') {
                if (isset($attributes['notification_payload'])) {
                    $fresh->update(['notification_payload' => $attributes['notification_payload']]);
                }

                return;
            }

            $fresh->update(array_merge([
                'status' => $status,
                'payment_status' => $paymentStatus,
            ], $attributes));

            $this->releaseStock($fresh);
        });

        return $order->refresh()->load('items');
    }

    public function adminUpdate(CatalogOrder $order, array $data): CatalogOrder
    {
        DB::transaction(function () use ($order, $data) {
            $fresh = CatalogOrder::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $attributes = [
                'status' => $data['status'],
                'payment_status' => $data['payment_status'],
            ];

            $becomingPaid = $data['payment_status'] === 'paid';

            if ($becomingPaid && ! $fresh->paid_at) {
                $attributes['paid_at'] = now();
            }

            if ($becomingPaid && $fresh->payment_status !== 'paid' && $fresh->stock_released_at !== null) {
                $this->reReserveReleasedStock($fresh);
                $attributes['stock_released_at'] = null;
            }

            $fresh->update($attributes);

            $shouldRelease = in_array($data['status'], ['cancelled', 'failed', 'expired'], true)
                && $data['payment_status'] !== 'paid';
            $shouldRelease = $shouldRelease || $data['payment_status'] === 'refunded';

            if ($shouldRelease) {
                $this->releaseStock($fresh);
            }
        });

        return $order->refresh()->load('items');
    }

    /**
     * Reservasi ulang stok yang sebelumnya dikembalikan karena order batal/kedaluwarsa.
     */
    protected function reReserveReleasedStock(CatalogOrder $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Products::query()->whereKey($item->product_id)->lockForUpdate()->first();
            if (! $product) {
                continue;
            }

            $reserve = min((int) $product->quantity, (int) $item->quantity);
            if ($reserve > 0) {
                $product->decrement('quantity', $reserve);
            }
        }
    }

    /**
     * Kembalikan stok produk untuk order yang belum/tidak jadi dibayar.
     * Idempoten berkat kolom stock_released_at.
     */
    protected function releaseStock(CatalogOrder $order): void
    {
        if ($order->stock_released_at !== null) {
            return;
        }

        if ($order->payment_status === 'paid') {
            return;
        }

        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if ($item->product_id) {
                Products::query()
                    ->whereKey($item->product_id)
                    ->increment('quantity', (int) $item->quantity);
            }
        }

        $order->update(['stock_released_at' => now()]);
    }

    protected function generateCode(): string
    {
        do {
            $code = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (CatalogOrder::query()->where('code', $code)->exists());

        return $code;
    }
}
