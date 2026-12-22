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
      <h1 class="lp-hero-title">Dari Origin hingga <em>Perdagangan Global</em>.</h1>
      <p class="lp-hero-desc">COFTRACE menghubungkan petani, collector, kelompok, prosesor, koperasi, dan eksportir dalam satu ekosistem B2B yang menghadirkan transparansi harga acuan, verifikasi asal, pengolahan, standar kualitas, dan keterlacakan komoditas kopi.</p>
      <div class="lp-hero-actions">
        <a href="{{ route('public.ecosystem') }}" class="lp-btn lp-btn-outline-light">Penjamin Mutu <i class="ri-arrow-right-line"></i></a>
      </div>
      <ul class="lp-hero-points">
        <li><i class="ri-line-chart-line"></i><span>Harga acuan transparan</span></li>
        <li><i class="ri-verified-badge-line"></i><span>Asal terverifikasi</span></li>
        <li><i class="ri-route-line"></i><span>Keterlacakan menyeluruh</span></li>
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

{{-- PRODUK UNGGULAN: editorial showcase, satu produk satu baris --}}
@if ($featuredProducts->isNotEmpty())
<section class="lp-section lp-featured-section" aria-labelledby="lpHomeFeaturedTitle">
  <div class="container">
    <header class="lp-featured-head">
      <span class="lp-eyebrow">Produk Unggulan</span>
      <h2 class="lp-title" id="lpHomeFeaturedTitle">Tiga pilihan terbaik dari ekosistem COFTRACE.</h2>
      <p class="lp-lead">Temukan kopi pilihan dengan asal-usul yang jelas, kualitas terjaga, dan keterlacakan dari kebun hingga gudang koperasi.</p>
      <span class="lp-featured-rule" aria-hidden="true"></span>
    </header>

    <div class="lp-featured-list">
      @foreach ($featuredProducts->take(3) as $product)
        @php
          $traits = collect([
              $product->processing?->process_type_label,
              $product->processing?->method ? 'Proses ' . ucfirst($product->processing->method) : null,
              $product->lot?->processing_method ? 'Proses ' . ucfirst($product->lot->processing_method) : null,
              $product->lot?->grade?->name,
              $product->category,
          ])->filter()->unique()->values();

          $originLine = collect([
              $product->origin,
              $product->cooperativeIntake?->location,
          ])->filter()->unique()->implode(' · ');
        @endphp
        <article class="lp-featured-row{{ $loop->even ? ' is-reversed' : '' }}">
          <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-featured-media" aria-label="Lihat detail {{ $product->name }}">
            @if ($product->image_url)
              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
            @else
              <span class="lp-product-placeholder"><i class="ri-image-line"></i></span>
            @endif
            @if ($product->category)
              <span class="lp-product-tag">{{ $product->category }}</span>
            @endif
          </a>

          <div class="lp-featured-body">
            <div class="lp-featured-kicker">
              <span class="lp-featured-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <span class="lp-featured-kicker-line" aria-hidden="true"></span>
              <span class="lp-featured-category">{{ $product->category ?: 'Kopi Robusta' }}</span>
            </div>

            <h3 class="lp-featured-title">
              <a href="{{ route('public.catalog.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>

            <p class="lp-featured-desc">{{ \Illuminate\Support\Str::limit($product->description, 190) }}</p>

            <p class="lp-featured-origin">
              <i class="ri-map-pin-line" aria-hidden="true"></i>
              <span>Origin: {{ $originLine !== '' ? $originLine : 'Ekosistem COFTRACE' }}</span>
            </p>

            @if ($traits->isNotEmpty())
              <div class="lp-featured-traits-wrap">
                <span class="lp-featured-traits-label">Karakteristik</span>
                <ul class="lp-featured-traits">
                  @foreach ($traits as $trait)
                    <li>{{ $trait }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="lp-featured-buy">
              <div class="lp-featured-price">{{ $product->formatted_price }} <span>/ {{ $product->unit }}</span></div>
              <span class="lp-featured-stock {{ $product->quantity > 0 ? 'is-available' : 'is-empty' }}">
                {{ $product->quantity > 0 ? 'Tersedia · ' . $product->quantity . ' ' . $product->unit : 'Stok habis' }}
              </span>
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
        </article>
      @endforeach
    </div>
  </div>
</section>
@endif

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

{{-- WORKFLOW TEASER --}}
<section id="workflow" class="lp-section">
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

{{-- TRACEABILITY TEASER --}}
<section class="lp-section lp-section-alt">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <img src="{{ asset('images/landing/traceability-coffee-cherries.jpg') }}" alt="Ceri kopi di perkebunan sebagai awal keterlacakan komoditas" class="lp-story-img" style="min-height:360px;" loading="lazy">
      </div>
      <div class="col-lg-6">
        <div class="lp-story-card">
          <h3 style="font-size:1.15rem;margin-bottom:1rem;"><i class="ri-file-list-3-line me-1"></i> Data yang dapat ditelusuri</h3>
          <div class="row g-2">
            @foreach(['Asal lahan','Identitas pemasok','Hasil panen','Kode lot/batch','Hasil pemeriksaan kualitas','Grade kopi','Riwayat perpindahan stok','Informasi transaksi'] as $point)
              <div class="col-sm-6"><div class="d-flex gap-2 align-items-start"><i class="ri-checkbox-circle-fill" style="color:var(--lp-forest);margin-top:.15rem;"></i><span style="font-size:.9rem;color:var(--lp-muted);">{{ $point }}</span></div></div>
            @endforeach
          </div>
          <p class="mt-3 mb-0" style="font-size:.82rem;color:var(--lp-muted);">Keterlacakan didasarkan pada data yang dicatat dalam sistem. Klaim teknologi tambahan hanya ditampilkan jika diimplementasikan.</p>
        </div>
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

{{-- PRODUCT CATALOG TEASER --}}
<section class="lp-section lp-catalog-teaser" aria-labelledby="lpHomeCatalogTitle">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Katalog Produk</span>
      <h2 class="lp-title" id="lpHomeCatalogTitle">Kopi Robusta pilihan dari origin terverifikasi.</h2>
      <p class="lp-lead">Green bean, roasted bean, hingga paket cupping. Tambahkan ke keranjang dan selesaikan pembayaran melalui Midtrans.</p>
    </div>
    @if ($featuredProducts->isNotEmpty())
      <div class="row g-4">
        @foreach ($featuredProducts as $product)
          <div class="col-sm-6 col-lg-4 col-xl-3">
            @include('components.public.product-card', ['product' => $product])
          </div>
        @endforeach
      </div>
    @else
      <div class="lp-empty-state">
        <i class="ri-store-2-line"></i>
        <h3>Katalog sedang disiapkan</h3>
        <p>Produk kopi Robusta akan segera tersedia di katalog COFTRACE.</p>
      </div>
    @endif
    <div class="text-center mt-5">
      <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-primary">
        Lihat Semua Produk <i class="ri-arrow-right-line" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</section>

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
