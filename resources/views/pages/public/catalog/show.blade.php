@extends('layouts.public')

@section('title', $product->name . ' — Katalog COFTRACE')
@section('meta_description', \Illuminate\Support\Str::limit($product->description, 155))
@section('og_title', $product->name . ' — COFTRACE')
@section('og_description', $product->description)
@section('og_image', $product->image_url ?? asset('images/landing/quality-green-beans.jpg'))
@section('og_type', 'website')

@section('body_class', 'lp-top-green')

@section('content')
  @php
    $lot = $product->lot;
    $processing = $product->processing;
    $intake = $product->cooperativeIntake;
    $cooperative = $intake?->cooperative ?? $processing?->cooperative;
    $originLand = $lot?->originLand ?? $processing?->sourceLot?->originLand;
    $latestInspection = $lot?->inspections?->sortByDesc('inspected_at')->first();

    $cleanNote = fn ($text) => trim((string) preg_replace('/^\s*\[DEMO\]\s*/i', '', (string) $text));
    $characteristic = null;
    if (filled($latestInspection?->cup_notes)) {
        $characteristic = $cleanNote($latestInspection->cup_notes);
    } elseif (filled($processing?->qc_notes)) {
        $characteristic = $cleanNote($processing->qc_notes);
    } elseif (preg_match('/Karakter:\s*([^\r\n]+)/i', (string) $product->details, $charMatch)) {
        $characteristic = trim($charMatch[1]);
    }

    $processLabel = collect([
        $processing?->process_type_label,
        $processing?->method ? ucfirst(str_replace('-', ' ', (string) $processing->method)) : null,
        ! $processing && $lot?->processing_method ? ucfirst(str_replace('-', ' ', (string) $lot->processing_method)) : null,
    ])->filter()->unique()->implode(' · ');

    $gradeName = $lot?->grade?->name
        ?? $processing?->qcGrade?->name
        ?? $latestInspection?->grade?->name;
    $producerName = $cooperative?->name;
    $originLabel = $product->origin ?: $originLand?->name;
    $maxQuantity = min(999, max(1, (int) $product->quantity));

    $specs = array_values(array_filter([
        ['label' => 'SKU', 'value' => $product->sku],
        ['label' => 'Kategori', 'value' => $product->category],
        ['label' => 'Origin', 'value' => $originLabel],
        ['label' => 'Grade', 'value' => $gradeName],
        ['label' => 'Berat', 'value' => $product->weight_grams ? number_format((int) $product->weight_grams, 0, ',', '.') . ' gram' : null],
        ['label' => 'Metode Proses', 'value' => $processLabel],
        ['label' => 'Varietas', 'value' => $lot?->variety?->name],
        ['label' => 'Karakteristik', 'value' => $characteristic, 'wide' => true],
    ]));

    $quality = array_values(array_filter([
        ['label' => 'Kadar Air', 'value' => $latestInspection?->moisture_content !== null ? number_format((float) $latestInspection->moisture_content, 2, ',', '.') . '%' : null],
        ['label' => 'Defect', 'value' => $latestInspection?->defect_count !== null ? number_format((int) $latestInspection->defect_count, 0, ',', '.') : null],
        ['label' => 'Skor Pemeriksaan', 'value' => $latestInspection?->total_score !== null ? number_format((float) $latestInspection->total_score, 2, ',', '.') . ' / 100' : null],
        ['label' => 'Tanggal Periksa', 'value' => $latestInspection?->inspected_at?->format('d M Y')],
    ]));
  @endphp

  <section class="lp-section lp-product-hero">
    <div class="container">
      <nav class="lp-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('public.landing') }}">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('public.catalog.index') }}">Katalog</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $product->name }}</span>
      </nav>

      <div class="lp-product-hero-grid">
        {{-- Kiri: gallery produk --}}
        <div class="lp-product-gallery">
          <div class="lp-product-detail-media">
            @if ($product->image_url)
              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="eager" decoding="async">
            @else
              <span class="lp-product-placeholder"><i class="ri-image-line" aria-hidden="true"></i></span>
            @endif
            @if ($product->category)
              <span class="lp-product-tag">{{ $product->category }}</span>
            @endif
            @if ($originLabel)
              <span class="lp-product-media-origin">
                <i class="ri-map-pin-line" aria-hidden="true"></i>
                <span>{{ $originLabel }}</span>
              </span>
            @endif
          </div>
        </div>

        {{-- Kanan: informasi produk --}}
        <div class="lp-product-info">
          <div class="lp-product-identity">
            @if ($producerName || $product->category)
              <div class="lp-product-identity-top">
                @if ($producerName)
                  <span class="lp-product-producer"><i class="ri-store-3-line" aria-hidden="true"></i> {{ $producerName }}</span>
                @endif
                @if ($product->category)
                  <span class="lp-product-category">{{ $product->category }}</span>
                @endif
              </div>
            @endif
            <h1 class="lp-detail-title lp-title">{{ $product->name }}</h1>
            @if (filled($product->description))
              <p class="lp-detail-desc lp-lead">{{ $product->description }}</p>
            @endif
          </div>

          <div class="lp-product-detail-price">
            <div class="lp-detail-price">
              <strong>{{ $product->formatted_price }}</strong>
              <span>/ {{ $product->unit }}</span>
            </div>
            <span class="lp-product-stock {{ $product->quantity > 0 ? 'is-available' : 'is-empty' }}">
              {{ $product->quantity > 0 ? 'Tersedia · ' . $product->quantity . ' ' . $product->unit : 'Stok habis' }}
            </span>
          </div>

          @if ($product->quantity > 0)
            <form action="{{ route('public.cart.add', $product) }}" method="POST" class="lp-product-add-form-detail">
              @csrf
              <div class="lp-product-qty">
                <label class="lp-form-label" for="product-quantity">Jumlah</label>
                <div class="lp-product-qty-control">
                  <button type="button" class="lp-qty-btn" data-qty-step="-1" aria-label="Kurangi jumlah">−</button>
                  <input id="product-quantity" type="number" name="quantity" class="lp-input lp-product-qty-input" value="{{ old('quantity', 1) }}" min="1" max="{{ $maxQuantity }}" required>
                  <button type="button" class="lp-qty-btn" data-qty-step="1" aria-label="Tambah jumlah">+</button>
                </div>
                <span class="lp-product-qty-unit">{{ $product->unit }}</span>
              </div>
              <button type="submit" class="lp-btn lp-btn-primary lp-product-buy-btn">
                <i class="ri-shopping-bag-3-line" aria-hidden="true"></i> Tambah ke Keranjang
              </button>
            </form>
            <p class="lp-product-stock-note">
              <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
              Stok tersedia {{ $product->quantity }} {{ $product->unit }}, siap dikirim dari gudang koperasi.
            </p>
            @error('quantity')
              <p class="lp-field-error" role="alert">{{ $message }}</p>
            @enderror
          @else
            <div class="lp-alert is-error" role="status">
              <i class="ri-error-warning-line" aria-hidden="true"></i>
              <span>Stok produk ini sedang habis. Silakan kembali lagi nanti.</span>
            </div>
          @endif

          @if ($specs !== [])
            <div class="lp-product-spec-block">
              <h2 class="lp-product-block-title">Spesifikasi Produk</h2>
              <dl class="lp-product-specs">
                @foreach ($specs as $spec)
                  <div class="{{ ! empty($spec['wide']) ? 'lp-product-spec--wide' : '' }}">
                    <dt>{{ $spec['label'] }}</dt>
                    <dd>{{ $spec['value'] }}</dd>
                  </div>
                @endforeach
              </dl>
            </div>
          @endif

          @if ($quality !== [])
            <div class="lp-product-quality">
              <h2 class="lp-product-block-title"><i class="ri-shield-check-line" aria-hidden="true"></i> Hasil Pemeriksaan Kualitas</h2>
              <div class="lp-product-quality-grid">
                @foreach ($quality as $item)
                  <div class="lp-product-quality-item">
                    <span>{{ $item['label'] }}</span>
                    <strong>{{ $item['value'] }}</strong>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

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
  </section>

  @include('pages.public.catalog._land-map', ['landMap' => $landMap ?? null, 'product' => $product])

  @if ($product->lot || $product->processing || $product->cooperativeIntake)
    <section class="lp-section lp-product-trace-section">
      <div class="container">
        @include('components.public.product-traceability', [
          'product' => $product,
          'headEyebrow' => 'Transparansi Rantai Pasok',
          'headTitle' => 'Perjalanan kopi dari kebun hingga ke gudang.',
          'headDescription' => 'Telusuri setiap tahapan perjalanan produk melalui aktor dan proses yang tercatat dalam ekosistem COFTRACE.',
        ])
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
