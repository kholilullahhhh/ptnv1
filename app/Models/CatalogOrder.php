<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class CatalogOrder extends Model
{
    use LogsActivity;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Sudah Dibayar',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Gagal',
    ];

    public const PAYMENT_STATUS_LABELS = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Lunas',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Gagal',
        'cancelled' => 'Dibatalkan',
        'refunded' => 'Dikembalikan',
    ];

    public const STATUS_BADGES = [
        'pending' => 'warning',
        'paid' => 'success',
        'processing' => 'primary',
        'shipped' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
        'expired' => 'dark',
        'failed' => 'danger',
    ];

    public const PAYMENT_STATUS_BADGES = [
        'pending' => 'warning',
        'paid' => 'success',
        'expired' => 'dark',
        'failed' => 'danger',
        'cancelled' => 'danger',
        'refunded' => 'info',
    ];

    protected $fillable = [
        'code',
        'access_token',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'province',
        'postal_code',
        'notes',
        'subtotal',
        'shipping_cost',
        'total',
        'status',
        'payment_status',
        'payment_method',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'snap_token',
        'snap_redirect_url',
        'paid_at',
        'expires_at',
        'stock_released_at',
        'notification_payload',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'total' => 'integer',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'stock_released_at' => 'datetime',
        'notification_payload' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(CatalogOrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? ucfirst((string) $this->payment_status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'secondary';
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return self::PAYMENT_STATUS_BADGES[$this->payment_status] ?? 'secondary';
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function getIsAwaitingPaymentAttribute(): bool
    {
        return $this->payment_status === 'pending'
            && ! in_array($this->status, ['cancelled', 'failed', 'expired', 'completed'], true);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->total, 0, ',', '.');
    }
}
