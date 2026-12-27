<?php

namespace App\Services\Catalog;

use App\Models\CatalogOrder;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Integrasi Midtrans Snap (redirect) tanpa SDK tambahan.
 *
 * Server key / client key diambil dari Pengaturan Website (grup Pembayaran)
 * dengan fallback ke config/services.php (environment variable).
 */
class MidtransService
{
    public function isConfigured(): bool
    {
        return filled($this->serverKey());
    }

    public function isProduction(): bool
    {
        return filter_var($this->setting('is_production', false), FILTER_VALIDATE_BOOLEAN);
    }

    public function isSimulation(): bool
    {
        if ($this->isConfigured()) {
            return false;
        }

        // Simulasi hanya untuk pengembangan lokal/testing agar produksi tidak
        // pernah menandai pesanan lunas tanpa pembayaran nyata.
        if (! app()->environment(['local', 'testing'])) {
            return false;
        }

        return filter_var($this->setting('simulation', '1'), FILTER_VALIDATE_BOOLEAN);
    }

    public function serverKey(): ?string
    {
        $value = $this->setting('server_key');

        return filled($value) ? (string) $value : null;
    }

    public function clientKey(): ?string
    {
        $value = $this->setting('client_key');

        return filled($value) ? (string) $value : null;
    }

    public function merchantId(): ?string
    {
        $value = $this->setting('merchant_id');

        return filled($value) ? (string) $value : null;
    }

    /**
     * Buat transaksi Snap dan kembalikan token + redirect_url.
     *
     * @return array{token: ?string, redirect_url: string}
     */
    public function createSnapTransaction(CatalogOrder $order): array
    {
        $serverKey = $this->serverKey();
        if (! $serverKey) {
            throw new RuntimeException('Server Key Midtrans belum diatur.');
        }

        $order->loadMissing('items');

        $itemDetails = [];
        foreach ($order->items as $item) {
            $name = mb_substr(trim($item->product_name), 0, 50);
            if ($name === '') {
                $name = 'Produk #' . $item->id;
            }

            $itemDetails[] = [
                'id' => mb_substr((string) ($item->product_sku ?: $item->product_id ?: $item->id), 0, 50),
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'name' => $name,
            ];
        }

        if ((int) $order->shipping_cost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        $finishUrl = route('public.checkout.finish', [
            'order' => $order->code,
            'token' => $order->access_token,
        ]);
        $backUrl = route('public.order.show', [
            'order' => $order->code,
            'token' => $order->access_token,
        ]);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->code,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => mb_substr($order->customer_name, 0, 50),
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'billing_address' => $this->addressPayload($order),
                'shipping_address' => $this->addressPayload($order),
            ],
            'callbacks' => [
                'finish' => $finishUrl,
                'unfinish' => $backUrl,
                'error' => $backUrl,
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->post($this->snapBaseUrl() . '/transactions', $payload);

        if (! $response->successful()) {
            $message = $response->json('error_messages.0')
                ?? $response->json('status_message')
                ?? ('HTTP ' . $response->status());

            throw new RuntimeException('Midtrans menolak transaksi: ' . $message);
        }

        $json = $response->json();
        if (empty($json['redirect_url'])) {
            throw new RuntimeException('Respons Midtrans tidak berisi redirect_url.');
        }

        return [
            'token' => $json['token'] ?? null,
            'redirect_url' => (string) $json['redirect_url'],
        ];
    }

    /**
     * Ambil status transaksi langsung dari API Midtrans (server-to-server).
     *
     * Dipakai untuk rekonsiliasi ketika webhook tidak dapat menjangkau server
     * (mis. pengembangan di localhost) atau notifikasinya terlambat datang.
     * Respons API ini tepercaya karena diambil langsung dengan Server Key,
     * sehingga tidak membawa signature_key seperti payload webhook.
     */
    public function fetchTransactionStatus(string $orderId): ?array
    {
        $serverKey = $this->serverKey();
        if (! $serverKey || $orderId === '') {
            return null;
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->apiBaseUrl() . '/' . rawurlencode($orderId) . '/status');

        $json = $response->json();
        $statusCode = is_array($json) ? (string) ($json['status_code'] ?? '') : '';

        // Transaksi belum ada di Midtrans (mis. order dibuat tetapi Snap gagal).
        if ($response->status() === 404 || $statusCode === '404') {
            return null;
        }

        if (! $response->successful() || ! is_array($json)) {
            throw new RuntimeException('Gagal mengambil status Midtrans: HTTP ' . $response->status());
        }

        return $json;
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = $this->serverKey();
        if (! $serverKey) {
            return false;
        }

        $required = ['order_id', 'status_code', 'gross_amount', 'signature_key'];
        foreach ($required as $key) {
            if (! isset($payload[$key]) || ! is_scalar($payload[$key]) || (string) $payload[$key] === '') {
                return false;
            }
        }

        $expected = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey
        );

        return hash_equals($expected, (string) $payload['signature_key']);
    }

    public function grossMatches(CatalogOrder $order, mixed $grossAmount): bool
    {
        if (! is_numeric($grossAmount)) {
            return false;
        }

        return abs((float) $grossAmount - (float) $order->total) < 0.01;
    }

    /**
     * Normalisasi transaction_status Midtrans menjadi state internal.
     *
     * @return string paid|pending|failed|expired|cancelled|refunded
     */
    public function resolvePaymentState(array $payload): string
    {
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? ''));

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'deny') {
                return 'failed';
            }

            return $fraudStatus === 'challenge' ? 'pending' : 'paid';
        }

        return match ($transactionStatus) {
            'settlement' => 'paid',
            'pending' => 'pending',
            'deny', 'failure' => 'failed',
            'cancel' => 'cancelled',
            'expire' => 'expired',
            'refund', 'partial_refund' => 'refunded',
            default => 'pending',
        };
    }

    public function snapBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function apiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    private function addressPayload(CatalogOrder $order): array
    {
        return array_filter([
            'first_name' => mb_substr($order->customer_name, 0, 50),
            'phone' => $order->customer_phone,
            'address' => $order->shipping_address,
            'city' => $order->city,
            'postal_code' => $order->postal_code,
            'country_code' => 'IDN',
        ], fn ($value) => filled($value));
    }

    private function setting(string $key, mixed $default = null): mixed
    {
        $value = get_setting('midtrans_' . $key);
        if (filled($value)) {
            return $value;
        }

        $configValue = config('services.midtrans.' . $key);
        if (filled($configValue)) {
            return $configValue;
        }

        return $default;
    }
}
