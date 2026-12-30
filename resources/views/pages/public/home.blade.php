@extends('layouts.public')

@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? url('/dashboard');
  $loginUrl = $auth['loginUrl'] ?? url('/login');
  $registerUrl = $auth['registerUrl'] ?? url('/register');
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
@endphp

@section('title', 'COFTRACE — Dari Origin hingga Perdagangan Global')
@section('meta_description', 'COFTRACE adalah platform B2B perdagangan kopi terintegrasi yang menghubungkan petani, collector, kelompok, prosesor, koperasi, dan eksportir melalui harga acuan global, verifikasi asal, pengolahan, standar kualitas, dan keterlacakan komoditas kopi.')
@section('og_title', 'COFTRACE — Dari Origin hingga Perdagangan Global')
@section('og_description', 'Platform B2B perdagangan kopi terintegrasi untuk transparansi harga, verifikasi asal, kualitas, dan keterlacakan dari origin hingga perdagangan global.')
@section('og_image', asset('images/landing/hero-coffee-plantation.jpg'))
@section('og_type', 'website')

@section('content')
{{-- CSS slideshow hero inline: animasi tetap jalan walau build Vite di hosting stale/belum diperbarui. --}}
<style>
  .public-landing .lp-hero-slide { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center; opacity:0; animation:lp-hero-cycle 15s ease-in-out infinite; will-change:opacity,transform; }
  .public-landing .lp-hero-slide:nth-child(2) { animation-delay:3s; }
  .public-landing .lp-hero-slide:nth-child(3) { animation-delay:6s; }
  .public-landing .lp-hero-slide:nth-child(4) { animation-delay:9s; }
  .public-landing .lp-hero-slide:nth-child(5) { animation-delay:12s; }
  @keyframes lp-hero-cycle {
    0% { opacity:0; transform:scale(1.06); }
    6% { opacity:1; }
    20% { opacity:1; }
    26% { opacity:0; transform:scale(1.13); }
    100% { opacity:0; transform:scale(1.13); }
  }
  @media (prefers-reduced-motion: reduce) {
    .public-landing .lp-hero-slide { animation:none; opacity:0; }
    .public-landing .lp-hero-slide:first-child { opacity:1; }
  }
</style>
<section id="hero" class="lp-hero">
  <div class="lp-hero-bg" aria-hidden="true">
    <img class="lp-hero-slide" src="{{ asset('images/landing/hero-slide-origin.jpg') }}" alt="" fetchpriority="high">
    <img class="lp-hero-slide" src="{{ asset('images/landing/hero-slide-cherries.jpg') }}" alt="" loading="lazy" decoding="async">
    <img class="lp-hero-slide" src="{{ asset('images/landing/hero-slide-inspect.jpg') }}" alt="" loading="lazy" decoding="async">
    <img class="lp-hero-slide" src="{{ asset('images/landing/hero-slide-warehouse.jpg') }}" alt="" loading="lazy" decoding="async">
    <img class="lp-hero-slide" src="{{ asset('images/landing/hero-coffee-plantation.jpg') }}" alt="" loading="lazy" decoding="async">
  </div>
  <div class="lp-hero-overlay"></div>
  <div class="container">
    <div class="lp-hero-content">
      <span class="lp-eyebrow">Platform Perdagangan Kopi Premium</span>
      <h1 class="lp-hero-title">Prakarsa Inovatif <em>Produksi Fine Robusta</em>.</h1>
      <p class="lp-hero-desc">Kami menghubungkan petani dan pelaku usaha Fine Robusta Tanggamus dalam rantai pasok yang inklusif dan transparan.</p>
      <div class="lp-hero-actions">
        <a href="{{ route('public.ecosystem') }}" class="lp-btn lp-btn-outline-light">Penjamin Mutu <i class="ri-arrow-right-line"></i></a>
      </div>
      <ul class="lp-hero-points">
        <li><i class="ri-cup-line"></i><span>Kualitas Fine Robusta</span></li>
        <li><i class="ri-node-tree"></i><span>Ketertelusuran produksi</span></li>
        <li><i class="ri-price-tag-3-line"></i><span>Transparansi harga</span></li>
        <li><i class="ri-hand-heart-line"></i><span>Model bisnis inklusif</span></li>
      </ul>
    </div>
  </div>
  <div class="lp-scroll-hint" aria-hidden="true">Scroll</div>
</section>

{{-- VALUE STRIP --}}
<section class="lp-value-strip" aria-label="Nilai utama platform">
  <div class="container">
    <div class="row g-4">
      <div class="col-sm-6 col-xl-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-funds-line"></i></span><div><h3>Transparent Reference Price</h3><p>Harga acuan global sebagai referensi indikatif.</p></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-map-pin-user-line"></i></span><div><h3>Verified Coffee Origin</h3><p>Data lahan dan pemasok melalui verifikasi lapangan.</p></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-award-line"></i></span><div><h3>Quality Traceability</h3><p>Kualitas, grade, dan lot dapat ditelusuri.</p></div></div></div>
      <div class="col-sm-6 col-xl-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-links-line"></i></span><div><h3>Integrated Supply Chain</h3><p>Alur perdagangan terhubung antar pelaku.</p></div></div></div>
    </div>
  </div>
</section>

{{-- ABOUT TEASER --}}
<section class="lp-section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <img src="{{ asset('images/landing/origin-coffee-farmer.jpg') }}" alt="Petani kopi memanen ceri kopi di perkebunan" class="lp-story-img" loading="lazy">
      </div>
      <div class="col-lg-6">
        <span class="lp-eyebrow">Tentang Platform</span>
        <h2 class="lp-title">Membangun kepercayaan di setiap mata rantai kopi.</h2>
        <p class="lp-lead mb-4">Rantai pasok kopi sering menghadapi informasi harga yang tidak transparan, data asal yang sulit diverifikasi, dan kualitas yang tidak terdokumentasi dengan baik. COFTRACE hadir sebagai platform B2B untuk menghubungkan proses dari origin hingga perdagangan global.</p>
        <div class="row g-3">
          <div class="col-sm-6"><div class="lp-story-card"><i class="ri-shield-check-line"></i><h3>Verifikasi & Kepercayaan</h3><p>Data lahan dan pemasok divalidasi melalui proses verifikasi lapangan.</p></div></div>
          <div class="col-sm-6"><div class="lp-story-card"><i class="ri-exchange-dollar-line"></i><h3>Perdagangan Terintegrasi</h3><p>Penawaran, transaksi, kontrak, dan pembayaran terhubung dalam satu alur.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- REFERENSI HARGA FINE ROBUSTA --}}
<section id="referensi-harga" class="lp-section lp-price-ref" aria-labelledby="lpPriceRefTitle">
  <div class="container">
    <header class="lp-price-ref-head">
      <div>
        <span class="lp-eyebrow">Referensi Harga</span>
        <h2 class="lp-title" id="lpPriceRefTitle">Referensi Harga Fine Robusta</h2>
      </div>
      <p class="lp-lead">Gambaran harga acuan dan struktur biaya budidaya Fine Robusta musim panen 2026, sebagai referensi transparan bagi pelaku rantai pasok kopi.</p>
    </header>

    <div class="row g-4">
      <div class="col-lg-6">
        <article class="lp-price-card">
          <div class="lp-price-card-head">
            <span class="lp-price-card-icon" aria-hidden="true"><i class="ri-global-line"></i></span>
            <div>
              <h3>Skema Bursa London</h3>
              <p>Harga apresiasi musim panen 2026</p>
            </div>
            <span class="lp-badge">US$/kg · Rp</span>
          </div>
          <div class="lp-price-card-body">
            <div class="lp-price-metrics">
              <div class="lp-price-metric">
                <span>Harga kontrak London (US$/kg)</span>
                <strong>2.666</strong>
              </div>
              <div class="lp-price-metric">
                <span>Kurs BI (Rp)</span>
                <strong>18.433</strong>
              </div>
              <div class="lp-price-metric">
                <span>Harga asalan Robusta (Rp/kg)</span>
                <strong>49.145</strong>
              </div>
            </div>

            <div class="lp-price-range">
              <p class="lp-price-range-title"><i class="ri-arrow-up-down-line" aria-hidden="true"></i> Rentang harga apresiasi</p>
              <div class="lp-price-range-grid">
                <div class="lp-price-range-item">
                  <span>Batas bawah harga apresiasi (+US$0,80)</span>
                  <strong>Rp 63.833<small>/kg</small></strong>
                </div>
                <span class="lp-price-range-arrow" aria-hidden="true"><i class="ri-arrow-right-line"></i></span>
                <div class="lp-price-range-item">
                  <span>Batas atas harga apresiasi (+US$1,50)</span>
                  <strong>Rp 76.725<small>/kg</small></strong>
                </div>
              </div>
              <div class="lp-price-range-bar" aria-hidden="true"><span></span></div>
            </div>
          </div>
        </article>
      </div>

      <div class="col-lg-6">
        <article class="lp-price-card">
          <div class="lp-price-card-head">
            <span class="lp-price-card-icon" aria-hidden="true"><i class="ri-calculator-line"></i></span>
            <div>
              <h3>Skema Biaya Tetap Harga Domestik</h3>
              <p>Musim panen 2026</p>
            </div>
            <span class="lp-badge">Rp</span>
          </div>
          <div class="lp-price-card-body">
            <ol class="lp-price-list">
              <li>
                <span class="lp-price-list-num" aria-hidden="true">01</span>
                <span class="lp-price-list-label">Total biaya budidaya pra panen per hektar (Rp)</span>
                <strong class="lp-price-list-value">21.000.000</strong>
              </li>
              <li>
                <span class="lp-price-list-num" aria-hidden="true">02</span>
                <span class="lp-price-list-label">Total biaya panen per hektar (Rp)</span>
                <strong class="lp-price-list-value">33.000.000</strong>
              </li>
              <li>
                <span class="lp-price-list-num" aria-hidden="true">03</span>
                <span class="lp-price-list-label">Harga jual ceri merah per kg (Rp)</span>
                <strong class="lp-price-list-value is-highlight">13.500</strong>
              </li>
              <li>
                <span class="lp-price-list-num" aria-hidden="true">04</span>
                <span class="lp-price-list-label">Total biaya paska panen per hektar (Rp)</span>
                <strong class="lp-price-list-value">15.600.000</strong>
              </li>
              <li>
                <span class="lp-price-list-num" aria-hidden="true">05</span>
                <span class="lp-price-list-label">Harga jual greenbean fine robusta per kg (Rp)</span>
                <strong class="lp-price-list-value is-highlight">80.500</strong>
              </li>
            </ol>
          </div>
        </article>
      </div>
    </div>

    <p class="lp-price-ref-note">
      <i class="ri-information-line" aria-hidden="true"></i>
      <span>Angka referensi di atas bersifat indikatif untuk musim panen 2026 dan dapat berubah mengikuti pergerakan harga kontrak London, kurs BI, serta kondisi biaya di lapangan.</span>
    </p>
  </div>
</section>

{{-- PRODUK UNGGULAN: editorial showcase, satu produk satu baris --}}
@if ($featuredProducts->isNotEmpty())
<section class="lp-section lp-featured-section pt-0 pb-5" aria-labelledby="lpHomeFeaturedTitle">
  <div class="container">
    <header class="lp-featured-head">
      <span class="lp-eyebrow">Produk Unggulan</span>
      <h2 class="lp-title" id="lpHomeFeaturedTitle">Tiga pilihan terbaik dari ekosistem COFTRACE.</h2>
      <p class="lp-lead">Temukan kopi pilihan dengan asal-usul yang jelas, kualitas terjaga, dan keterlacakan dari kebun hingga gudang koperasi.</p>
      <span class="lp-featured-rule" aria-hidden="true"></span>
    </header>

    @php
      $featuredSlides = $featuredProducts->take(3);
      $featuredTotal = $featuredSlides->count();
    @endphp

    <div class="lp-featured-carousel" data-featured-carousel role="region" aria-roledescription="carousel" aria-label="Produk unggulan COFTRACE">
      <div class="lp-featured-viewport">
        <div class="lp-featured-track" data-featured-track>
      @foreach ($featuredSlides as $product)
        @php
          $lot = $product->lot;
          $processing = $product->processing;
          $intake = $product->cooperativeIntake;
          $cooperative = $intake?->cooperative;
          $originLand = $lot?->originLand ?? $processing?->sourceLot?->originLand;
          $latestInspection = $lot?->inspections?->sortByDesc('inspected_at')->first();

          $originPlace = $product->origin
              ?: collect([$originLand?->name, $originLand?->address])->filter()->unique()->implode(', ');
          $cooperativeName = $cooperative?->name;
          $cooperativeAlreadyListed = filled($cooperativeName)
              && filled($originPlace)
              && \Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($originPlace), \Illuminate\Support\Str::lower($cooperativeName));
          $originLine = collect([$originPlace, $cooperativeAlreadyListed ? null : $cooperativeName])->filter()->unique()->implode(' · ');

          $cleanNote = fn ($text) => trim((string) preg_replace('/^\s*\[DEMO\]\s*/i', '', (string) $text));
          $characteristic = null;
          if (filled($latestInspection?->cup_notes)) {
              $characteristic = $cleanNote($latestInspection->cup_notes);
          } elseif (filled($processing?->qc_notes)) {
              $characteristic = $cleanNote($processing->qc_notes);
          } elseif (preg_match('/Karakter:\s*([^\r\n]+)/i', (string) $product->details, $charMatch)) {
              $characteristic = trim($charMatch[1]);
          }

          $processParts = collect([
              $processing?->process_type_label,
              $processing?->method ? ucfirst(str_replace('-', ' ', (string) $processing->method)) : null,
              ! $processing && $lot?->processing_method ? 'Proses ' . ucfirst(str_replace('-', ' ', (string) $lot->processing_method)) : null,
          ])->filter()->unique()->implode(' · ');

          $gradeName = $lot?->grade?->name
              ?? $processing?->qcGrade?->name
              ?? $latestInspection?->grade?->name;
          $hasSpecs = filled($characteristic) || filled($processParts) || filled($gradeName);
        @endphp
        <article class="lp-featured-row lp-featured-slide{{ $loop->first ? ' is-active' : '' }}" data-featured-slide role="group" aria-roledescription="slide" aria-label="Produk {{ $loop->iteration }} dari {{ $featuredTotal }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}" @if (! $loop->first) inert @endif>
          <div class="lp-featured-grid">
          <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-featured-media" aria-label="Lihat detail {{ $product->name }}">
            @if ($product->image_url)
              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
            @else
              <span class="lp-product-placeholder"><i class="ri-image-line" aria-hidden="true"></i></span>
            @endif
            @if ($product->category)
              <span class="lp-product-tag">{{ $product->category }}</span>
            @endif
            <span class="lp-featured-media-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            @if ($originLine !== '')
              <span class="lp-featured-media-origin">
                <i class="ri-map-pin-line" aria-hidden="true"></i>
                <span>{{ $originLine }}</span>
              </span>
            @endif
          </a>

          <div class="lp-featured-body">
            <div class="lp-featured-kicker">
              <span class="lp-featured-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="lp-featured-kicker-line" aria-hidden="true"></span>
              @if ($product->category)
                <span class="lp-featured-category">{{ $product->category }}</span>
              @endif
            </div>

            <h3 class="lp-featured-title">
              <a href="{{ route('public.catalog.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>

            @if (filled($product->description))
              <p class="lp-featured-desc">{{ \Illuminate\Support\Str::limit($product->description, 190) }}</p>
            @endif

            @if ($originLine !== '')
              <p class="lp-featured-origin">
                <i class="ri-map-pin-line" aria-hidden="true"></i>
                <span><strong>Origin</strong> {{ $originLine }}</span>
              </p>
            @endif

            @if ($hasSpecs)
              <dl class="lp-featured-specs">
                @if (filled($characteristic))
                  <div class="lp-featured-spec lp-featured-spec--wide">
                    <dt>Karakteristik</dt>
                    <dd>{{ \Illuminate\Support\Str::limit($characteristic, 110) }}</dd>
                  </div>
                @endif
                @if (filled($processParts))
                  <div class="lp-featured-spec">
                    <dt>Metode Proses</dt>
                    <dd>{{ $processParts }}</dd>
                  </div>
                @endif
                @if (filled($gradeName))
                  <div class="lp-featured-spec">
                    <dt>Grade</dt>
                    <dd>{{ $gradeName }}</dd>
                  </div>
                @endif
              </dl>
            @else
              <p class="lp-featured-spec-empty">Informasi belum tersedia.</p>
            @endif

            <div class="lp-featured-buy">
              <div class="lp-featured-price-wrap">
                <span class="lp-featured-buy-label">Harga Satuan</span>
                <div class="lp-featured-price">{{ $product->formatted_price }} <span>/ {{ $product->unit }}</span></div>
              </div>
              <div class="lp-featured-stock-wrap">
                <span class="lp-featured-buy-label">Ketersediaan</span>
                <span class="lp-featured-stock {{ $product->quantity > 0 ? 'is-available' : 'is-empty' }}">
                  {{ $product->quantity > 0 ? 'Tersedia · ' . $product->quantity . ' ' . $product->unit : 'Stok habis' }}
                </span>
              </div>
            </div>

            <div class="lp-featured-actions">
              <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-btn lp-btn-primary">
                Lihat Detail Produk <i class="ri-arrow-right-line" aria-hidden="true"></i>
              </a>
              @if ($product->quantity > 0)
                <form action="{{ route('public.cart.add', $product) }}" method="POST" class="lp-featured-add-form">
                  @csrf
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" class="lp-btn lp-btn-outline">
                    <i class="ri-shopping-bag-3-line" aria-hidden="true"></i> Tambah ke Keranjang
                  </button>
                </form>
              @endif
            </div>
          </div>
          </div>

          @include('components.public.product-traceability', ['product' => $product, 'mini' => true])
        </article>
      @endforeach
        </div>
      </div>

      <div class="lp-featured-nav">
        <button type="button" class="lp-featured-arrow" data-featured-prev aria-label="Tampilkan produk sebelumnya" @disabled($featuredTotal < 2)>
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <div class="lp-featured-status">
          <span class="lp-featured-counter" data-featured-counter aria-live="polite">01 / {{ str_pad((string) $featuredTotal, 2, '0', STR_PAD_LEFT) }}</span>
          <span class="lp-featured-progress" aria-hidden="true">
            <span class="lp-featured-progress-fill" data-featured-progress style="width: {{ $featuredTotal > 0 ? round(100 / $featuredTotal) : 0 }}%"></span>
          </span>
        </div>
        <button type="button" class="lp-featured-arrow" data-featured-next aria-label="Tampilkan produk berikutnya" @disabled($featuredTotal < 2)>
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>
@endif

{{-- COFFEE VALUE DISTRIBUTION --}}
@php
  $beanSilhouette = 'M 463.88 33 C 459.58 33.06 455.31 33.72 451.07 34.05 C 446.83 34.39 442.66 34.72 438.43 35 C 434.2 35.28 429.93 35.46 425.71 35.75 C 421.48 36.04 417.29 36.25 413.09 36.75 C 408.88 37.25 404.71 38.25 400.47 38.75 C 396.23 39.25 391.98 39.69 387.64 39.75 C 383.31 39.81 378.83 39.38 374.47 39.09 C 370.1 38.8 365.77 38.27 361.47 38 C 357.17 37.73 352.97 37.71 348.64 37.5 C 344.32 37.29 339.84 36.88 335.51 36.75 C 331.18 36.62 326.97 36.71 322.68 36.75 C 318.39 36.79 314.04 36.88 309.75 37 C 305.46 37.12 301.18 37.21 296.93 37.5 C 292.67 37.79 288.46 38.29 284.2 38.75 C 279.94 39.21 275.6 39.62 271.38 40.25 C 267.15 40.88 263.08 41.88 258.86 42.5 C 254.64 43.12 250.24 43.33 246.03 44 C 241.83 44.67 237.6 45.29 233.62 46.5 C 229.64 47.71 226.04 49.83 222.14 51.25 C 218.25 52.67 214.15 53.6 210.25 55 C 206.34 56.4 202.48 57.9 198.73 59.65 C 194.97 61.4 191.43 63.69 187.7 65.5 C 183.97 67.31 180.11 68.83 176.34 70.54 C 172.56 72.24 168.79 73.96 165.05 75.75 C 161.31 77.54 157.52 79.22 153.88 81.25 C 150.24 83.28 146.67 85.49 143.2 87.93 C 139.72 90.36 136.38 93.12 133.03 95.84 C 129.68 98.57 126.32 101.39 123.08 104.29 C 119.85 107.19 116.64 110.15 113.64 113.24 C 110.63 116.33 107.97 119.61 105.04 122.83 C 102.11 126.06 98.88 129.3 96.06 132.56 C 93.24 135.83 90.64 139.04 88.12 142.43 C 85.61 145.82 83.11 149.34 80.96 152.91 C 78.82 156.48 77.12 160.16 75.27 163.85 C 73.42 167.55 71.77 171.37 69.88 175.07 C 67.98 178.76 65.54 182.24 63.88 186.03 C 62.21 189.82 61.04 193.82 59.88 197.82 C 58.71 201.82 57.83 205.94 56.88 210.03 C 55.92 214.11 54.79 218.13 54.12 222.33 C 53.46 226.54 53.07 230.97 52.86 235.26 C 52.66 239.55 53.16 243.87 52.88 248.09 C 52.59 252.32 51.21 256.4 51.12 260.61 C 51.04 264.81 52.17 269.04 52.38 273.33 C 52.58 277.62 52.04 282.09 52.38 286.36 C 52.71 290.64 53.62 294.81 54.38 298.98 C 55.12 303.15 55.2 307.94 56.88 311.39 C 58.55 314.85 63.82 316.37 64.4 319.72 C 64.99 323.07 61.17 327.42 60.38 331.5 C 59.58 335.58 59.26 340.07 59.62 344.22 C 59.99 348.38 61.12 352.57 62.57 356.45 C 64.03 360.33 67 363.58 68.37 367.5 C 69.74 371.41 70.08 375.79 70.81 379.93 C 71.54 384.08 71.82 388.31 72.75 392.37 C 73.67 396.44 75.26 400.33 76.38 404.32 C 77.49 408.3 77.93 412.49 79.42 416.3 C 80.91 420.1 83.29 423.54 85.29 427.17 C 87.29 430.79 89.21 434.51 91.44 438.07 C 93.67 441.63 96.16 445.1 98.65 448.53 C 101.14 451.95 103.71 455.3 106.38 458.63 C 109.04 461.96 111.8 465.35 114.63 468.51 C 117.47 471.67 120.44 474.46 123.38 477.6 C 126.31 480.75 129.17 484.32 132.25 487.38 C 135.33 490.43 138.57 493.23 141.88 495.96 C 145.18 498.69 148.64 501.23 152.07 503.75 C 155.5 506.27 158.99 508.68 162.47 511.1 C 165.96 513.52 169.41 515.99 172.96 518.25 C 176.51 520.51 180.13 522.58 183.76 524.64 C 187.39 526.7 190.99 528.84 194.74 530.61 C 198.48 532.38 202.46 533.61 206.26 535.25 C 210.07 536.89 213.72 538.89 217.56 540.44 C 221.4 541.98 225.39 543.19 229.32 544.5 C 233.26 545.81 237.17 547.19 241.19 548.32 C 245.21 549.44 249.3 550.39 253.42 551.25 C 257.55 552.11 261.79 552.71 265.94 553.5 C 270.09 554.29 274.21 555.17 278.35 556 C 282.49 556.83 286.59 557.75 290.76 558.5 C 294.94 559.25 299.18 559.83 303.38 560.5 C 307.59 561.17 311.78 561.88 316 562.5 C 320.23 563.12 324.42 563.83 328.73 564.25 C 333.04 564.67 337.55 564.75 341.86 565 C 346.17 565.25 350.33 565.46 354.59 565.75 C 358.84 566.04 363.08 566.54 367.41 566.75 C 371.74 566.96 376.15 567.04 380.55 567 C 384.94 566.96 389.39 566.71 393.79 566.5 C 398.19 566.29 402.55 566 406.93 565.75 C 411.31 565.5 415.7 565.29 420.06 565 C 424.42 564.71 428.75 564.25 433.1 564 C 437.44 563.75 441.89 563.49 446.13 563.5 C 450.38 563.51 454.46 564.46 458.57 564.06 C 462.68 563.66 466.67 561.98 470.78 561.09 C 474.9 560.21 479.11 559.56 483.26 558.75 C 487.41 557.94 491.54 557.08 495.68 556.25 C 499.81 555.42 504.04 554.79 508.09 553.75 C 512.14 552.71 516.03 551.29 519.98 550 C 523.93 548.71 527.81 547.25 531.77 546 C 535.74 544.75 539.77 543.67 543.77 542.5 C 547.77 541.33 551.72 540.04 555.77 539 C 559.82 537.96 564.08 537.42 568.08 536.25 C 572.08 535.08 575.92 533.54 579.76 532 C 583.61 530.46 587.4 528.79 591.14 527 C 594.88 525.21 598.55 523.24 602.21 521.25 C 605.86 519.26 609.33 516.81 613.08 515.04 C 616.83 513.28 620.96 512.42 624.72 510.66 C 628.47 508.9 632.01 506.62 635.62 504.51 C 639.22 502.4 642.91 500.42 646.37 498.01 C 649.83 495.59 653.12 492.74 656.38 490.02 C 659.63 487.3 662.59 484.29 665.92 481.7 C 669.26 479.11 673.08 477.17 676.39 474.49 C 679.69 471.81 682.66 468.63 685.73 465.64 C 688.8 462.65 691.99 459.76 694.83 456.55 C 697.66 453.34 700.19 449.81 702.74 446.38 C 705.29 442.96 707.98 439.59 710.12 435.99 C 712.27 432.4 713.52 428.38 715.62 424.82 C 717.73 421.26 720.59 418.13 722.75 414.62 C 724.92 411.11 726.81 407.46 728.62 403.75 C 730.44 400.04 731.9 396.14 733.62 392.37 C 735.35 388.61 737.36 384.95 738.98 381.14 C 740.61 377.34 742.02 373.44 743.38 369.52 C 744.73 365.6 746.25 361.71 747.12 357.62 C 748 353.54 748.44 349.25 748.62 345 C 748.81 340.75 748.72 336.35 748.25 332.13 C 747.78 327.91 746.96 323.6 745.81 319.69 C 744.67 315.77 742.03 312.62 741.38 308.64 C 740.72 304.66 741.58 300.07 741.88 295.81 C 742.17 291.55 742.42 287.24 743.12 283.09 C 743.83 278.94 745.33 275.04 746.12 270.88 C 746.92 266.73 747.54 262.37 747.88 258.16 C 748.21 253.96 748.34 249.76 748.12 245.65 C 747.91 241.53 747.35 237.45 746.58 233.46 C 745.82 229.46 744.76 225.54 743.55 221.68 C 742.35 217.82 740.85 214 739.38 210.32 C 737.9 206.64 736.33 203.22 734.72 199.59 C 733.1 195.97 731.41 192.2 729.7 188.58 C 727.99 184.95 726.24 181.3 724.48 177.85 C 722.71 174.41 720.99 171.28 719.12 167.91 C 717.26 164.55 715.31 161.02 713.3 157.67 C 711.29 154.32 709.09 150.97 707.06 147.81 C 705.03 144.66 703.39 141.65 701.11 138.73 C 698.83 135.81 695.94 133.01 693.38 130.3 C 690.81 127.6 688.39 125.12 685.74 122.5 C 683.09 119.88 680.36 117.14 677.47 114.6 C 674.58 112.05 671.5 109.72 668.38 107.25 C 665.27 104.78 661.83 102.21 658.78 99.75 C 655.72 97.29 652.97 94.71 650.06 92.5 C 647.15 90.29 644.43 88.67 641.31 86.5 C 638.19 84.33 634.8 81.63 631.35 79.5 C 627.89 77.37 624.32 75.41 620.59 73.71 C 616.86 72.02 612.82 70.82 608.96 69.33 C 605.09 67.84 601.21 66.39 597.41 64.75 C 593.6 63.11 589.85 61.34 586.13 59.5 C 582.41 57.66 578.77 55.63 575.08 53.71 C 571.39 51.79 567.8 49.66 564 48 C 560.21 46.34 556.26 45.04 552.31 43.75 C 548.37 42.46 544.4 41.21 540.32 40.25 C 536.23 39.29 532 38.67 527.8 38 C 523.6 37.33 519.35 36.67 515.09 36.22 C 510.83 35.76 506.56 35.48 502.25 35.25 C 497.95 35.02 493.5 35.12 489.26 34.86 C 485.03 34.6 481.06 34.01 476.83 33.7 C 472.59 33.39 468.17 32.94 463.88 33 Z';
  $beanBox = ['x' => 50.0, 'y' => 32.12, 'w' => 700.0, 'h' => 535.75];
  $valueSegments = [
      [
          'key' => 'petani', 'label' => 'Petani', 'percent' => 60,
          'start' => 90, 'sweep' => 216,
          'labelX' => 250, 'labelY' => 252, 'fontSize' => 46,
          'icon' => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
          'desc' => 'Penghasil utama komoditas kopi melalui budidaya, pemeliharaan, dan pemanenan.',
          'delay' => '0s',
      ],
      [
          'key' => 'prosesor', 'label' => 'Prosesor', 'percent' => 25,
          'start' => 306, 'sweep' => 90,
          'labelX' => 566, 'labelY' => 274, 'fontSize' => 34,
          'icon' => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/>',
          'desc' => 'Mengolah hasil panen menjadi produk kopi dengan standar kualitas dan karakteristik tertentu.',
          'delay' => '.16s',
      ],
      [
          'key' => 'koperasi', 'label' => 'Koperasi', 'percent' => 10,
          'start' => 36, 'sweep' => 36,
          'labelX' => 493, 'labelY' => 428, 'fontSize' => 28,
          'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
          'desc' => 'Mengonsolidasikan hasil produksi, mengelola stok, dan mendukung distribusi produk.',
          'delay' => '.24s',
      ],
      [
          'key' => 'kolektor', 'label' => 'Kolektor', 'percent' => 5,
          'start' => 72, 'sweep' => 18,
          'labelX' => 429, 'labelY' => 480, 'fontSize' => 22,
          'icon' => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
          'desc' => 'Mendukung pengumpulan hasil panen dan distribusi komoditas kopi.',
          'delay' => '.08s',
      ],
  ];
  foreach ($valueSegments as $i => $seg) {
      $a0 = deg2rad($seg['start']);
      $a1 = deg2rad($seg['start'] + $seg['sweep']);
      $r = 1000;
      $x0 = round(400 + $r * cos($a0), 1);
      $y0 = round(300 + $r * sin($a0), 1);
      $x1 = round(400 + $r * cos($a1), 1);
      $y1 = round(300 + $r * sin($a1), 1);
      $large = $seg['sweep'] > 180 ? 1 : 0;
      $valueSegments[$i]['wedge'] = "M 400 300 L {$x0} {$y0} A {$r} {$r} 0 {$large} 1 {$x1} {$y1} Z";
  }
  $valueDividers = [
      ['angle' => 90, 'radius' => 256.5],
      ['angle' => 306, 'radius' => 293],
      ['angle' => 36, 'radius' => 310],
      ['angle' => 72, 'radius' => 262],
  ];
  foreach ($valueDividers as $i => $divider) {
      $rad = deg2rad($divider['angle']);
      $valueDividers[$i]['x'] = round(400 + $divider['radius'] * cos($rad), 1);
      $valueDividers[$i]['y'] = round(300 + $divider['radius'] * sin($rad), 1);
  }
  $valueConnectors = [
      'petani' => ['d' => 'M 295 130 C 360 130, 400 180, 480 238', 'x' => 480, 'y' => 238],
      'kolektor' => ['d' => 'M 295 480 C 390 540, 510 530, 619 453', 'x' => 619, 'y' => 453],
      'prosesor' => ['d' => 'M 885 130 C 820 130, 790 230, 752 310', 'x' => 752, 'y' => 310],
      'koperasi' => ['d' => 'M 885 480 C 810 480, 760 460, 694 420', 'x' => 694, 'y' => 420],
  ];
@endphp
<section class="lp-section lp-value-section" id="lpValueDistribution" aria-labelledby="lpValueTitle">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">TRANSPARANSI NILAI EKONOMI</span>
      <span class="lp-value-rule" aria-hidden="true"></span>
      <h2 class="lp-title" id="lpValueTitle">Setiap biji kopi memiliki nilai. Setiap pelaku memiliki peran.</h2>
      <p class="lp-lead">Memahami bagaimana nilai ekonomi kopi didistribusikan dari hulu hingga hilir, melalui kontribusi setiap aktor dalam membangun ekosistem perdagangan kopi yang transparan dan berkelanjutan.</p>
    </div>

    <div class="lp-value-stage">
      <svg class="lp-value-connectors" viewBox="0 0 1180 620" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        @foreach ($valueConnectors as $key => $connector)
          <path class="lp-value-connector lp-value-connector--{{ $key }}" d="{{ $connector['d'] }}" />
          <circle class="lp-value-connector-dot lp-value-connector-dot--{{ $key }}" cx="{{ $connector['x'] }}" cy="{{ $connector['y'] }}" r="4.5" />
        @endforeach
      </svg>

      <div class="lp-value-bean-wrap">
        <svg class="lp-value-bean" viewBox="0 0 800 600" role="img" aria-label="Infografis biji kopi Robusta: Petani 60 persen, Prosesor 25 persen, Koperasi 10 persen, Kolektor 5 persen.">
          <defs>
            <clipPath id="lpBeanShape"><path d="{{ $beanSilhouette }}" /></clipPath>
            @foreach ($valueSegments as $seg)
              <clipPath id="lpSeg{{ ucfirst($seg['key']) }}"><path d="{{ $seg['wedge'] }}" /></clipPath>
            @endforeach
          </defs>

          <g clip-path="url(#lpBeanShape)">
            @foreach ($valueSegments as $seg)
              <g class="lp-value-seg lp-value-seg--{{ $seg['key'] }}" clip-path="url(#lpSeg{{ ucfirst($seg['key']) }})">
                <image href="{{ asset('images/landing/robusta-bean-cutout.webp') }}" x="{{ $beanBox['x'] }}" y="{{ $beanBox['y'] }}" width="{{ $beanBox['w'] }}" height="{{ $beanBox['h'] }}" preserveAspectRatio="xMidYMid meet" />
                <rect class="lp-value-tint" x="0" y="0" width="800" height="600" />
                <path class="lp-value-seg-hit" d="{{ $beanSilhouette }}" />
              </g>
            @endforeach
            @foreach ($valueDividers as $divider)
              <line class="lp-value-divider" x1="400" y1="300" x2="{{ $divider['x'] }}" y2="{{ $divider['y'] }}" />
            @endforeach
            <circle class="lp-value-center-dot" cx="400" cy="300" r="5.5" />
          </g>

          @foreach ($valueSegments as $seg)
            <text class="lp-value-seg-label lp-value-seg-label--{{ $seg['key'] }}" x="{{ $seg['labelX'] }}" y="{{ $seg['labelY'] }}" style="font-size: {{ $seg['fontSize'] }}px;" data-countup="{{ $seg['percent'] }}">{{ $seg['percent'] }}%</text>
          @endforeach
        </svg>
      </div>

      <div class="lp-value-mobile-line" aria-hidden="true"></div>

      @foreach ($valueSegments as $seg)
        <article class="lp-value-actor lp-value-actor--{{ $seg['key'] }}" style="--lp-actor-delay: {{ $seg['delay'] }};">
          <span class="lp-value-actor-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $seg['icon'] !!}</svg></span>
          <div class="lp-value-actor-head">
            <h3>{{ $seg['label'] }}</h3>
            <strong data-countup="{{ $seg['percent'] }}">{{ $seg['percent'] }}%</strong>
          </div>
          <p>{{ $seg['desc'] }}</p>
        </article>
      @endforeach
    </div>

    <div class="lp-value-footer">
      <p class="lp-value-note">
        <i class="ri-information-line" aria-hidden="true"></i>
        <span>Catatan: Persentase pembagian nilai di atas merupakan simulasi ilustratif untuk menggambarkan distribusi nilai ekonomi dalam rantai pasok kopi, bukan persentase transaksi aktual COFTRACE.</span>
      </p>
      <div class="lp-value-total">Total distribusi: <strong>100%</strong></div>
      <p class="lp-value-credit">Foto biji kopi: <a href="https://www.pexels.com/photo/a-coffee-bean-17236225/" target="_blank" rel="noopener noreferrer">Silviu Din</a>, Pexels (Pexels License), diolah.</p>
    </div>
  </div>
</section>

<script>
  (function () {
    var section = document.getElementById('lpValueDistribution');
    if (!section || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    section.classList.add('is-animated');
    var counters = section.querySelectorAll('[data-countup]');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        section.classList.add('is-inview');
        counters.forEach(function (el) {
          var target = parseInt(el.getAttribute('data-countup'), 10) || 0;
          el.textContent = '0%';
          var started = null;
          function tick(now) {
            if (started === null) started = now;
            var progress = Math.min(1, (now - started) / 900);
            el.textContent = Math.round(target * progress) + '%';
            if (progress < 1) requestAnimationFrame(tick);
          }
          requestAnimationFrame(tick);
        });
        observer.disconnect();
      });
    }, { threshold: 0.15 });
    observer.observe(section);
  })();
</script>

{{-- Disembunyikan sementara: Harga Acuan Global --}}
{{--
<section class="lp-section lp-section-alt" aria-labelledby="lpHomePricingTitle">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <span class="lp-eyebrow">Harga Acuan Global</span>
        <h2 class="lp-title" id="lpHomePricingTitle">Referensi pasar, bukan klaim harga transaksi.</h2>
        <p class="lp-lead mb-0">Sistem menyediakan informasi harga acuan global sebagai referensi indikatif untuk memahami dinamika pasar kopi. Harga acuan ini <strong>berbeda dari harga transaksi lokal</strong> yang disepakati antar pelaku perdagangan.</p>
      </div>
      <div class="col-lg-7">
        <div class="lp-data-panel">
          <div class="lp-data-head">
            <h3><i class="ri-bar-chart-box-line me-1"></i> Referensi Harga Global</h3>
            <span class="lp-badge">Indikatif</span>
          </div>
          <div class="table-responsive">
            <table class="table lp-table">
              <thead><tr><th>Komoditas</th><th>Harga</th><th>Mata Uang</th><th>Unit</th><th>Tanggal</th></tr></thead>
              <tbody>
                @forelse($latestPrices as $price)
                  <tr>
                    <td><div class="fw-semibold">{{ $price->commodity?->name ?? '-' }}</div><small class="text-muted">{{ $price->variety?->name ?? 'Semua klon' }}</small></td>
                    <td class="lp-price">{{ number_format((float) $price->price, 2) }}</td>
                    <td>{{ $price->currency }}</td>
                    <td>{{ $price->unit }}</td>
                    <td>{{ $price->effective_date?->format('d M Y') }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5"><div class="lp-empty"><i class="ri-database-2-line"></i><div>Data harga acuan global belum tersedia.</div><small>Informasi akan ditampilkan setelah data dimasukkan ke sistem.</small></div></td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
--}}

{{-- Disembunyikan sementara: Pergerakan Harga --}}
{{--
<section class="lp-section lp-section-chart" id="lpHomeChart" aria-labelledby="lpHomeChartTitle">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Pergerakan Harga</span>
      <h2 class="lp-title" id="lpHomeChartTitle">Pantau pergerakan harga acuan.</h2>
      <p class="lp-lead">Pilih rentang harian, 5 hari, bulanan, triwulan, 6 bulan, tahunan, atau seluruh riwayat. Grafik memuat ulang data terbaru secara otomatis.</p>
    </div>
    <x-public.price-chart id="lpHomePriceChart" default-range="1m" :detail-url="route('public.pricing')" />
  </div>
</section>
--}}

{{-- Disembunyikan sementara: Penjamin Mutu --}}
{{--
<section class="lp-section" aria-labelledby="lpHomeEcosystemTitle">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Penjamin Mutu</span>
      <h2 class="lp-title" id="lpHomeEcosystemTitle">Enam peran, satu alur perdagangan yang terhubung.</h2>
      <p class="lp-lead">Setiap aktor memiliki peran jelas dalam menjaga kualitas data, kelancaran perdagangan, dan keterlacakan komoditas kopi.</p>
    </div>
    <div class="row g-4">
      @php
        $previewRoles = [
          ['icon'=>'ri-plant-line','title'=>'Farmer','desc'=>'Pemasok awal komoditas dan pemilik data lahan/perkebunan.'],
          ['icon'=>'ri-user-search-line','title'=>'Collector','desc'=>'Mengumpulkan profil petani/origin, data produksi, memetakan lokasi, serta memverifikasi asal.'],
          ['icon'=>'ri-flask-line','title'=>'Prosesor','desc'=>'Mengolah Fine Robusta / Robusta 6.1, melakukan QC, dan menyimpan hasil olahan.'],
          ['icon'=>'ri-community-line','title'=>'Cooperative','desc'=>'Administrasi transaksi, konsolidasi pasokan, serta pengelolaan gudang dan stok.'],
          ['icon'=>'ri-ship-2-line','title'=>'Exporter','desc'=>'Pembeli B2B yang mengajukan kebutuhan, RFQ, kontrak, dan proses ekspor.'],
          ['icon'=>'ri-shield-user-line','title'=>'Admin','desc'=>'Mengelola konfigurasi, pengguna, monitoring operasional, dan tata kelola sistem.'],
        ];
      @endphp
      @foreach($previewRoles as $role)
      <div class="col-md-6 col-lg-4">
        <div class="lp-role-card">
          <div class="lp-role-icon"><i class="{{ $role['icon'] }}"></i></div>
          <h3>{{ $role['title'] }}</h3>
          <p>{{ $role['desc'] }}</p>
        </div>
      </div>
      @endforeach
    </div>
    <div class="lp-note mt-4"><strong>Catatan penting:</strong> Alur inti pasokan: Petani → Collector → Prosesor → Gudang Koperasi. Collector adalah petugas pengumpulan data dan verifikasi lapangan, bukan pelaku transaksi perdagangan.</div>
  </div>
</section>
--}}

{{-- WORKFLOW + TRACEABILITY (satu section) --}}
<section id="workflow" class="lp-section pt-4">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <span class="lp-eyebrow">Alur Perdagangan</span>
        <h2 class="lp-title">Proses terstruktur, dari registrasi hingga ekspor.</h2>
        <p class="lp-lead mb-4">COFTRACE dirancang untuk mendukung alur perdagangan kopi yang dapat diaudit: data dicatat, diverifikasi, diproses, dan ditelusuri di setiap tahap.</p>
        <img src="{{ asset('images/landing/quality-green-beans.jpg') }}" alt="Biji kopi hijau untuk pemeriksaan kualitas" class="lp-story-img lp-workflow-img" loading="lazy">
      </div>
      <div class="col-lg-7">
        <ol class="lp-step-list">
          @php
            $previewSteps = [
              ['01','Registrasi & pendataan petani','Petani mendaftar dan melengkapi profil serta data perkebunan.'],
              ['02','Pengumpulan data & verifikasi','Collector mengumpulkan profil petani/origin, memetakan lokasi, dan memverifikasi lahan.'],
              ['03','Panen & pembentukan lot','Hasil panen dicatat dan dibentuk menjadi lot/batch kopi.'],
              ['04','Pengolahan & QC prosesor','Prosesor mengolah Fine Robusta / Robusta 6.1 dan mencatat hasil QC.'],
              ['05','Serah terima gudang koperasi','Hasil olahan lolos QC diserahkan ke gudang Koperasi dan siap masuk katalog.'],
              ['06','Kontrak, pembayaran, pengiriman','Kelompok/koperasi melakukan penawaran dan negosiasi, lalu kontrak, pembayaran, dan pengiriman dikelola.'],
            ];
          @endphp
          @foreach($previewSteps as $step)
          <li class="lp-step">
            <span class="lp-step-num" aria-hidden="true">{{ $step[0] }}</span>
            <div class="lp-step-body"><h3>{{ $step[1] }}</h3><p>{{ $step[2] }}</p></div>
          </li>
          @endforeach
        </ol>
      </div>
    </div>
  </div>
</section>

{{-- BENEFITS --}}
<section id="benefits" class="lp-section lp-section-alt">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Manfaat</span>
      <h2 class="lp-title">Nilai nyata bagi setiap pelaku ekosistem.</h2>
      <p class="lp-lead">Platform dirancang untuk kebutuhan operasional masing-masing peran, dengan akses dan tanggung jawab yang jelas.</p>
    </div>
    <div class="row g-4">
      @php
        $previewBenefits = [
          ['Farmer','ri-plant-line',['Informasi harga acuan lebih transparan.','Data perkebunan dan lahan terdokumentasi.','Riwayat panen dan penjualan tercatat.']],
          ['Collector','ri-user-search-line',['Data profil petani/origin dan lokasi lebih rapi.','Verifikasi lahan lebih terstruktur.','Batas peran jelas: verifikasi, bukan transaksi.']],
          ['Prosesor','ri-flask-line',['Proses Fine Robusta / Robusta 6.1 terdokumentasi.','QC dan grade hasil olahan tercatat.','Hasil olahan tersambung ke gudang Koperasi dan katalog.']],
          ['Cooperative','ri-community-line',['Administrasi transaksi dan dokumen terpusat.','Pengelolaan gudang dan stok fisik.','Pengelolaan penawaran ke pembeli.']],
          ['Exporter','ri-ship-2-line',['Informasi pasokan dan kualitas lebih jelas.','Pengelolaan RFQ dan kontrak.','Monitoring pengiriman dan pembayaran.']],
          ['Admin','ri-shield-user-line',['Monitoring operasional sistem.','Pengelolaan pengguna dan peran.','Audit log dan laporan aktivitas.']],
        ];
      @endphp
      @foreach($previewBenefits as $b)
      <div class="col-md-6 col-lg-4">
        <div class="lp-benefit">
          <h3><i class="{{ $b[1] }}" aria-hidden="true"></i>{{ $b[0] }}</h3>
          <ul>@foreach($b[2] as $item)<li>{{ $item }}</li>@endforeach</ul>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- REVIEW KONSUMEN --}}
@include('components.public.customer-reviews', ['products' => $featuredProducts])

{{-- FINAL CTA --}}
<section class="lp-cta">
  <div class="lp-cta-bg" role="img" aria-label="Gudang dan logistik perdagangan kopi" style="background-image: url('{{ asset('images/landing/supply-chain-warehouse.jpg') }}');"></div>
  <div class="lp-cta-overlay"></div>
  <div class="container">
    <div class="lp-cta-content">
      <span class="lp-eyebrow" style="justify-content:center;color:#d7c3b1;">Bergabung dengan Ekosistem</span>
      <h2 class="lp-title">Siap membangun perdagangan kopi yang lebih transparan?</h2>
      <p>Mulai terhubung dengan ekosistem COFTRACE untuk mengelola data asal, kualitas, harga acuan, dan alur perdagangan kopi dalam satu platform terintegrasi.</p>
      <div class="lp-cta-actions">
        @if($isAuth)
          <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-light">Masuk ke Dashboard <i class="ri-arrow-right-line"></i></a>
        @else
          @if($registrationEnabled && $registerUrl)
            <a href="{{ $registerUrl }}" class="lp-btn lp-btn-light">Daftar Sekarang <i class="ri-arrow-right-line"></i></a>
          @endif
          <a href="{{ $loginUrl }}" class="lp-btn lp-btn-outline-light">Masuk ke Platform</a>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection
