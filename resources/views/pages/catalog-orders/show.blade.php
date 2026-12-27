@extends('layouts/layoutMaster')

@section('title', 'Detail Pesanan ' . $order->code)

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Katalog Produk / Pesanan /</span> {{ $order->code }}
            </h4>
            <div class="d-flex gap-2">
                <span class="badge bg-label-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                <span class="badge bg-label-{{ $order->payment_status_badge }}">{{ $order->payment_status_label }}</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('catalog-orders.index') }}" class="btn btn-outline-secondary">
                <i class="ri-arrow-left-line me-1"></i> Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Item Pesanan</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item->product_name }}</div>
                                            <small class="text-muted">{{ $item->product_sku ?: 'Tanpa SKU' }}</small>
                                        </td>
                                        <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end">Subtotal</td>
                                    <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end">Ongkos Kirim</td>
                                    <td class="text-end">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Total</th>
                                    <th class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title mb-0">Informasi Midtrans &amp; Pembayaran</h5>
                    <form action="{{ route('catalog-orders.sync', $order) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Tarik status terbaru dari API Midtrans">
                            <i class="ri-refresh-line me-1"></i> Sinkronkan Status Midtrans
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Metode Pembayaran</small>
                            <strong>{{ $order->payment_method ?: '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Transaction ID Midtrans</small>
                            <strong>{{ $order->midtrans_transaction_id ?: '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Order ID Midtrans</small>
                            <strong>{{ $order->midtrans_order_id ?: '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Dibayar Pada</small>
                            <strong>{{ $order->paid_at ? $order->paid_at->format('d M Y H:i') : '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Batas Pembayaran</small>
                            <strong>{{ $order->expires_at ? $order->expires_at->format('d M Y H:i') : '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Stok Dikembalikan</small>
                            <strong>{{ $order->stock_released_at ? $order->stock_released_at->format('d M Y H:i') : '-' }}</strong>
                        </div>
                        @if ($order->snap_redirect_url)
                            <div class="col-12">
                                <small class="text-muted d-block">Snap Redirect URL</small>
                                <a href="{{ $order->snap_redirect_url }}" target="_blank" rel="noopener" class="text-break small">{{ $order->snap_redirect_url }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><small class="text-muted d-block">Nama</small><strong>{{ $order->customer_name }}</strong></div>
                    <div class="mb-2"><small class="text-muted d-block">Email</small><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></div>
                    <div class="mb-2"><small class="text-muted d-block">Telepon</small><strong>{{ $order->customer_phone }}</strong></div>
                    <div class="mb-2"><small class="text-muted d-block">Alamat Pengiriman</small><span>{{ $order->shipping_address }}</span></div>
                    <div class="mb-2"><small class="text-muted d-block">Kota / Provinsi</small><strong>{{ trim(($order->city ?: '-') . ' / ' . ($order->province ?: '-')) }}</strong></div>
                    <div class="mb-2"><small class="text-muted d-block">Kode Pos</small><strong>{{ $order->postal_code ?: '-' }}</strong></div>
                    @if ($order->notes)
                        <div class="mb-2"><small class="text-muted d-block">Catatan</small><span>{{ $order->notes }}</span></div>
                    @endif
                    <div><small class="text-muted d-block">Dibuat</small><strong>{{ $order->created_at?->format('d M Y H:i') }}</strong></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Ubah Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('catalog-orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="status">Status Pesanan</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                @foreach (\App\Models\CatalogOrder::STATUS_LABELS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $order->status) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="payment_status">Status Pembayaran</label>
                            <select class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" name="payment_status" required>
                                @foreach (\App\Models\CatalogOrder::PAYMENT_STATUS_LABELS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('payment_status', $order->payment_status) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('payment_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <p class="small text-muted">Membatalkan/menggagalkan pesanan yang belum lunas akan mengembalikan stok produk.</p>
                        <button type="submit" class="btn btn-primary w-100"><i class="ri-save-3-line me-1"></i> Simpan Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
