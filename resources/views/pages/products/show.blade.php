@extends('layouts/layoutMaster')

@section('title', 'Detail Produk')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Katalog Produk /</span> Detail Produk</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('products.edit', $data->id) }}" class="btn btn-primary"><i class="ri-pencil-line me-1"></i> Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i> Kembali</a>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    @if($data->image_url)
                        <img src="{{ $data->image_url }}" alt="{{ $data->name }}" class="img-fluid rounded border w-100" style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 260px;"><i class="ri-image-line ri-3x text-muted"></i></div>
                    @endif
                </div>
                <div class="col-md-8">
                    <div class="d-flex gap-2 mb-2 flex-wrap">
                        <span class="badge {{ $data->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $data->is_active ? 'Aktif' : 'Non-Aktif' }}</span>
                        @if($data->is_featured)<span class="badge bg-label-primary">Unggulan</span>@endif
                        @if($data->category)<span class="badge bg-label-info">{{ $data->category }}</span>@endif
                    </div>
                    <h3 class="mb-1">{{ $data->name }}</h3>
                    <p class="text-muted mt-2">{{ $data->description }}</p>
                    <h4 class="text-primary">{{ $data->formatted_price }} <small class="text-muted fs-6">/ {{ $data->unit }}</small></h4>
                    <div class="row g-3 mt-2">
                        <div class="col-sm-6"><small class="text-muted d-block">SKU</small><strong>{{ $data->sku ?: '-' }}</strong></div>
                        <div class="col-sm-6"><small class="text-muted d-block">Slug</small><strong>{{ $data->slug }}</strong></div>
                        <div class="col-sm-6"><small class="text-muted d-block">Stok</small><strong>{{ $data->quantity }} {{ $data->unit }}</strong></div>
                        <div class="col-sm-6"><small class="text-muted d-block">Origin</small><strong>{{ $data->origin ?: '-' }}</strong></div>
                        <div class="col-sm-6"><small class="text-muted d-block">Berat</small><strong>{{ $data->weight_grams ? number_format($data->weight_grams, 0, ',', '.') . ' g' : '-' }}</strong></div>
                        @if($data->slug)
                        <div class="col-12">
                            <a href="{{ route('public.catalog.show', $data->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ri-external-link-line me-1"></i> Lihat di Katalog Publik</a>
                        </div>
                        @endif
                    </div>
                </div>
                @if($data->details)
                <div class="col-12">
                    <hr>
                    <h6 class="fw-semibold">Detail Produk</h6>
                    <p class="mb-0" style="white-space: pre-line;">{{ $data->details }}</p>
                </div>
                @endif
                @if($data->lot || $data->processing || $data->cooperativeIntake)
                <div class="col-12">
                    <hr>
                    @include('components.public.product-traceability', ['product' => $data])
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
