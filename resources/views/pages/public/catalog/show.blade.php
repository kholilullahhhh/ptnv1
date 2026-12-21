@extends('layouts.public')

@section('title', $product->name . ' — Katalog COFTRACE')
@section('meta_description', \Illuminate\Support\Str::limit($product->description, 155))
@section('og_title', $product->name . ' — COFTRACE')
@section('og_description', $product->description)
@section('og_image', $product->image_url ?? asset('images/landing/quality-green-beans.jpg'))
@section('og_type', 'product')

@section('content')
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Katalog Produk',
      'eyebrowIcon' => 'ri-store-2-line',
      'eyebrowStyle' => 'light',
      'title' => $product->name,
      'lead' => $product->description,
      'image' => $product->image_url ?? asset('images/landing/quality-green-beans.jpg'),
      'imageAlt' => $product->name,
      'meta' => array_values(array_filter([
          $product->category ? ['label' => 'Kategori', 'value' => $product->category] : null,
          $product->origin ? ['label' => 'Origin', 'value' => $product->origin] : null,
          ['label' => 'Harga', 'value' => $product->formatted_price . ' / ' . $product->unit],
      ])),
  ])

  <section class="lp-section lp-product-detail-section">
    <div class="container">
      <nav class="lp-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('public.landing') }}">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('public.catalog.index') }}">Katalog</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $product->name }}</span>
      </nav>

      <div class="row g-5 align-items-start">
        <div class="col-lg-6">
          <div class="lp-product-detail-media">
            @if ($product->image_url)
              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="eager">
            @else
              <span class="lp-product-placeholder"><i class="ri-image-line"></i></span>
            @endif
            @if ($product->category)
              <span class="lp-product-tag">{{ $product->category }}</span>
            @endif
          </div>
        </div>
        <div class="col-lg-6">
          <div class="lp-product-detail-info">
            <div class="lp-product-origin">{{ $product->origin ?: 'Origin Indonesia' }}</div>
            <h1 class="lp-title">{{ $product->name }}</h1>
            <p class="lp-lead">{{ $product->description }}</p>

            <div class="lp-product-detail-price">
              <strong>{{ $product->formatted_price }}</strong>
              <span>/ {{ $product->unit }}</span>
              <span class="lp-product-stock {{ $product->quantity > 0 ? 'is-available' : 'is-empty' }}">
                {{ $product->quantity > 0 ? 'Stok tersedia: ' . $product->quantity . ' ' . $product->unit : 'Stok habis' }}
              </span>
            </div>

            @if ($product->quantity > 0)
              <form action="{{ route('public.cart.add', $product) }}" method="POST" class="lp-product-add-form-detail">
                @csrf
                <div class="lp-field">
                  <label class="lp-form-label" for="product-quantity">Jumlah</label>
                  <input id="product-quantity" type="number" name="quantity" class="lp-input" value="{{ old('quantity', 1) }}" min="1" max="{{ min(999, $product->quantity) }}" required>
                </div>
                <button type="submit" class="lp-btn lp-btn-primary">
                  <i class="ri-shopping-bag-3-line" aria-hidden="true"></i> Tambah ke Keranjang
                </button>
              </form>
            @else
              <div class="lp-alert is-error" role="status">
                <i class="ri-error-warning-line" aria-hidden="true"></i>
                <span>Stok produk ini sedang habis. Silakan kembali lagi nanti.</span>
              </div>
            @endif

            <dl class="lp-product-specs">
              @if ($product->sku)
                <div><dt>SKU</dt><dd>{{ $product->sku }}</dd></div>
              @endif
              @if ($product->category)
                <div><dt>Kategori</dt><dd>{{ $product->category }}</dd></div>
              @endif
              @if ($product->origin)
                <div><dt>Origin</dt><dd>{{ $product->origin }}</dd></div>
              @endif
              <div><dt>Satuan</dt><dd>{{ $product->unit }}</dd></div>
              @if ($product->weight_grams)
                <div><dt>Berat</dt><dd>{{ number_format($product->weight_grams, 0, ',', '.') }} gram</dd></div>
              @endif
            </dl>

            @if ($product->details)
              <div class="lp-product-details">
                <h2>Detail Produk</h2>
                <p>{!! nl2br(e($product->details)) !!}</p>
              </div>
            @endif

            <div class="lp-product-detail-actions">
              <a href="{{ route('public.cart.index') }}" class="lp-btn lp-btn-outline">
                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i> Lihat Keranjang
              </a>
              <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-outline">
                <i class="ri-arrow-left-line" aria-hidden="true"></i> Kembali ke Katalog
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($product->lot || $product->processing || $product->cooperativeIntake)
    <section class="lp-section">
      <div class="container">
        @include('components.public.product-traceability', ['product' => $product])
      </div>
    </section>
  @endif

  @if ($related->isNotEmpty())
    <section class="lp-section lp-section-alt">
      <div class="container">
        <div class="lp-section-head">
          <span class="lp-eyebrow">Produk Terkait</span>
          <h2 class="lp-title">Produk lain yang mungkin Anda butuhkan.</h2>
        </div>
        <div class="row g-4">
          @foreach ($related as $relatedProduct)
            <div class="col-sm-6 col-lg-4 col-xl-3">
              @include('components.public.product-card', ['product' => $relatedProduct])
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
