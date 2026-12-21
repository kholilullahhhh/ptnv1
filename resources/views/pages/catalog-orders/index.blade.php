@extends('layouts/layoutMaster')

@section('title', 'Pesanan Katalog')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Katalog Produk /</span> Pesanan
        </h4>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
            <i class="ri-price-tag-3-line me-1"></i> Kelola Produk
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card"><div class="card-body">
                <span class="text-muted small d-block mb-1">Total Pesanan</span>
                <h4 class="mb-0">{{ number_format($stats['total'], 0, ',', '.') }}</h4>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card"><div class="card-body">
                <span class="text-muted small d-block mb-1">Menunggu Pembayaran</span>
                <h4 class="mb-0 text-warning">{{ number_format($stats['pending'], 0, ',', '.') }}</h4>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card"><div class="card-body">
                <span class="text-muted small d-block mb-1">Pembayaran Lunas</span>
                <h4 class="mb-0 text-success">{{ number_format($stats['paid'], 0, ',', '.') }}</h4>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card"><div class="card-body">
                <span class="text-muted small d-block mb-1">Total Pendapatan Lunas</span>
                <h4 class="mb-0">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h4>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom">
            <form method="GET" action="{{ route('catalog-orders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Cari</label>
                    <input type="search" name="search" class="form-control" placeholder="Kode, nama, email, telepon..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Status Pesanan</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\CatalogOrder::STATUS_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Status Pembayaran</label>
                    <select name="payment_status" class="form-select">
                        <option value="">Semua Pembayaran</option>
                        @foreach (\App\Models\CatalogOrder::PAYMENT_STATUS_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(request('payment_status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="ri-filter-line me-1"></i> Filter</button>
                    @if (request()->hasAny(['search', 'status', 'payment_status']))
                        <a href="{{ route('catalog-orders.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line"></i></a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><span class="fw-semibold">{{ $order->code }}</span></td>
                                <td>
                                    <div class="fw-medium">{{ $order->customer_name }}</div>
                                    <small class="text-muted">{{ $order->customer_email }}</small>
                                </td>
                                <td>{{ $order->items_count }} item</td>
                                <td class="fw-semibold">{{ $order->formatted_total }}</td>
                                <td>
                                    <span class="badge bg-label-{{ $order->payment_status_badge }}">{{ $order->payment_status_label }}</span>
                                    @if ($order->payment_method)
                                        <div><small class="text-muted">{{ $order->payment_method }}</small></div>
                                    @endif
                                </td>
                                <td><span class="badge bg-label-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                                <td>
                                    <small>{{ $order->created_at?->format('d M Y H:i') }}</small>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('catalog-orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="ri-shopping-bag-3-line ri-2x d-block mb-2"></i>
                                        Belum ada pesanan masuk.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
