@extends('layouts.public')

@section('title', 'COFTRACE — From Origin to Global Trade')
@section('meta_description', 'COFTRACE adalah platform B2B perdagangan kopi terintegrasi yang menghubungkan petani, collector, pengepul, koperasi, dan eksportir melalui harga acuan global, verifikasi lahan, dan keterlacakan komoditas.')
@section('og_title', 'COFTRACE — From Origin to Global Trade')
@section('og_description', 'Ekosistem perdagangan kopi terintegrasi untuk transparansi harga acuan, verifikasi asal, standar kualitas, dan keterlacakan dari origin hingga global trade.')
@section('og_image', asset('images/landing/hero-coffee-plantation.jpg'))

@section('content')
@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
  $loginUrl = $auth['loginUrl'] ?? route('login');
  $registerUrl = $auth['registerUrl'] ?? (Route::has('register') ? route('register') : null);
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
@endphp

{{-- HERO --}}
<section id="hero" class="lp-hero">
  <div class="lp-hero-bg" role="img" aria-label="Perkebunan kopi dengan lanskap hijau" style="background-image: url('{{ asset('images/landing/hero-coffee-plantation.jpg') }}');"></div>
  <div class="lp-hero-overlay"></div>
  <div class="container">
    <div class="lp-hero-content">
      <span class="lp-eyebrow">Premium Coffee Trading Platform</span>
      <h1 class="lp-hero-title">From Origin to <em>Global Trade</em>.</h1>
      <p class="lp-hero-desc">COFTRACE menghubungkan petani, collector, pengepul, koperasi, dan eksportir dalam satu ekosistem B2B yang menghadirkan transparansi harga acuan, verifikasi asal, standar kualitas, dan keterlacakan komoditas kopi.</p>
      <div class="lp-hero-actions">
        <a href="#about" class="lp-btn lp-btn-primary">Jelajahi Ekosistem <i class="ri-arrow-right-line"></i></a>
        @if($isAuth)
          <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-ghost">Masuk ke Dashboard</a>
        @else
          <a href="{{ $loginUrl }}" class="lp-btn lp-btn-ghost">Masuk ke Platform</a>
        @endif
      </div>
      <ul class="lp-hero-points">
        <li><i class="ri-line-chart-line"></i><span>Harga acuan transparan</span></li>
        <li><i class="ri-verified-badge-line"></i><span>Asal terverifikasi</span></li>
        <li><i class="ri-route-line"></i><span>Traceability end-to-end</span></li>
      </ul>
    </div>
  </div>
  <div class="lp-scroll-hint" aria-hidden="true">Scroll</div>
</section>

{{-- VALUE STRIP --}}
<section class="lp-value-strip" aria-label="Nilai utama platform">
  <div class="container">
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-funds-line"></i></span><div><h3>Transparent Reference Price</h3><p>Harga acuan global sebagai referensi indikatif.</p></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-map-pin-user-line"></i></span><div><h3>Verified Coffee Origin</h3><p>Data lahan dan pemasok melalui verifikasi lapangan.</p></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-award-line"></i></span><div><h3>Quality Traceability</h3><p>Kualitas, grade, dan lot dapat ditelusuri.</p></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="lp-value-item"><span class="lp-value-icon"><i class="ri-links-line"></i></span><div><h3>Integrated Supply Chain</h3><p>Alur perdagangan terhubung antar pelaku.</p></div></div></div>
    </div>
  </div>
</section>

{{-- ABOUT --}}
<section id="about" class="lp-section">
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

{{-- GLOBAL REFERENCE PRICE --}}
<section id="pricing-ref" class="lp-section lp-section-alt">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5">
        <span class="lp-eyebrow">Harga Acuan Global</span>
        <h2 class="lp-title">Referensi pasar, bukan klaim harga transaksi.</h2>
        <p class="lp-lead mb-0">Sistem menyediakan informasi harga acuan global sebagai referensi indikatif untuk memahami dinamika pasar kopi. Harga acuan ini <strong>berbeda dari harga transaksi lokal</strong> yang disepakati antar pelaku perdagangan.</p>
        <div class="lp-meta-list">
          <div class="lp-meta"><span>Sumber data</span><span>{{ $latestPrice?->source ?? 'Belum tersedia' }}</span></div>
          <div class="lp-meta"><span>Pembaruan terakhir</span><span>{{ $latestPrice?->fetched_at?->format('d M Y H:i') ?? ($latestPrice?->effective_date?->format('d M Y') ?? 'Belum tersedia') }}</span></div>
          <div class="lp-meta"><span>Komoditas aktif</span><span>{{ $commodities->count() }}</span></div>
        </div>
        @if($isAuth)
          <a href="{{ Route::has('prices.index') ? route('prices.index') : $dashboardUrl }}" class="lp-btn lp-btn-outline">Kelola Harga Acuan</a>
        @else
          <a href="{{ $loginUrl }}" class="lp-btn lp-btn-outline">Lihat Detail di Platform</a>
        @endif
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
                @forelse($globalPrices as $price)
                  <tr>
                    <td><div class="fw-semibold">{{ $price->commodity?->name ?? '-' }}</div><small class="text-muted">{{ $price->variety?->name ?? 'Semua varietas' }}</small></td>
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

{{-- TRACEABILITY --}}
<section id="traceability" class="lp-section">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Traceability</span>
      <h2 class="lp-title">Setiap lot kopi memiliki cerita yang dapat ditelusuri.</h2>
      <p class="lp-lead">Dari lahan petani hingga pengiriman ekspor, COFTRACE mendokumentasikan titik penting dalam rantai pasok kopi untuk meningkatkan kepercayaan dan akuntabilitas.</p>
    </div>
    <div class="lp-timeline mb-5">
      @php $traceSteps = [['Petani','ri-plant-line','Profil & pemasok'],['Lahan','ri-map-pin-line','Data & lokasi'],['Verifikasi','ri-shield-check-line','Pemeriksaan lapangan'],['Panen & Lot','ri-seedling-line','Produksi & batch'],['Perdagangan/Ekspor','ri-ship-2-line','Kontrak & pengiriman']]; @endphp
      @foreach($traceSteps as $step)
      <div class="lp-timeline-step">
        <div class="lp-timeline-dot"><i class="{{ $step[1] }}"></i></div>
        <h3>{{ $step[0] }}</h3>
        <p>{{ $step[2] }}</p>
      </div>
      @endforeach
    </div>
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <img src="{{ asset('images/landing/traceability-coffee-cherries.jpg') }}" alt="Ceri kopi di perkebunan sebagai awal keterlacakan komoditas" class="lp-story-img" loading="lazy" style="min-height:360px;">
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

{{-- ECOSYSTEM --}}
<section id="ecosystem" class="lp-section lp-section-alt">
  <div class="container">
    <div class="lp-section-head center">
      <span class="lp-eyebrow">Ekosistem</span>
      <h2 class="lp-title">Enam peran, satu alur perdagangan yang terhubung.</h2>
      <p class="lp-lead">Setiap aktor memiliki peran jelas dalam menjaga kualitas data, kelancaran perdagangan, dan keterlacakan komoditas kopi.</p>
    </div>
    <div class="row g-4">
      @php
        $roles = [
          ['icon'=>'ri-plant-line','title'=>'Farmer','desc'=>'Petani sebagai pemasok awal komoditas kopi dan pemilik data lahan/perkebunan.'],
          ['icon'=>'ri-user-search-line','title'=>'Collector','desc'=>'Petugas verifikasi lapangan yang memeriksa data dan kondisi lahan. Bukan pelaku transaksi perdagangan.'],
          ['icon'=>'ri-truck-line','title'=>'Pengepul','desc'=>'Pelaku pengumpulan dan perdagangan kopi dari petani, serta pemasok bagi koperasi.'],
          ['icon'=>'ri-community-line','title'=>'Cooperative','desc'=>'Mengelola konsolidasi pasokan, standardisasi kualitas, stok, dan perdagangan dengan eksportir.'],
          ['icon'=>'ri-ship-2-line','title'=>'Exporter','desc'=>'Pembeli B2B yang mengajukan kebutuhan, RFQ, kontrak, dan proses ekspor.'],
          ['icon'=>'ri-shield-user-line','title'=>'Admin','desc'=>'Mengelola konfigurasi, pengguna, monitoring operasional, dan tata kelola sistem.'],
        ];
      @endphp
      @foreach($roles as $role)
      <div class="col-md-6 col-lg-4">
        <div class="lp-role-card">
          <div class="lp-role-icon"><i class="{{ $role['icon'] }}"></i></div>
          <h3>{{ $role['title'] }}</h3>
          <p>{{ $role['desc'] }}</p>
        </div>
      </div>
      @endforeach
    </div>
    <div class="lp-note mt-4"><strong>Catatan penting:</strong> Collector berperan sebagai petugas verifikasi lapangan, bukan pelaku transaksi perdagangan. Pengepul adalah pihak berbeda dengan collector.</div>
  </div>
</section>

{{-- HOW IT WORKS --}}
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
        @php
          $steps = [
            ['01','Registrasi & pendataan petani','Petani mendaftar dan melengkapi profil serta data perkebunan.'],
            ['02','Verifikasi lahan','Collector melakukan pemeriksaan lapangan dan validasi data lahan.'],
            ['03','Panen & pembentukan lot','Hasil panen dicatat dan dibentuk menjadi lot/batch kopi.'],
            ['04','Inspeksi kualitas','Kualitas dan grade dicatat berdasarkan pemeriksaan yang tersedia.'],
            ['05','Penawaran & transaksi','Pengepul/koperasi melakukan penawaran, negosiasi, dan transaksi.'],
            ['06','Kontrak, pembayaran, pengiriman','Kontrak disepakati, pembayaran dipantau, dan pengiriman/ekspor dikelola.'],
          ];
        @endphp
        <ol class="lp-step-list">
          @foreach($steps as $step)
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
        $benefits = [
          ['Farmer','ri-plant-line',['Informasi harga acuan lebih transparan.','Data perkebunan dan lahan terdokumentasi.','Riwayat panen dan penjualan tercatat.']],
          ['Collector','ri-user-search-line',['Tugas verifikasi lahan lebih terstruktur.','Dokumentasi survei dan riwayat pemeriksaan.','Batas peran jelas: verifikasi, bukan transaksi.']],
          ['Pengepul','ri-truck-line',['Pengelolaan pemasok dan pembelian.','Manajemen stok dan penjualan.','Data transaksi lebih rapi.']],
          ['Cooperative','ri-community-line',['Konsolidasi pasokan dan stok.','Standardisasi kualitas dan grade.','Pengelolaan penawaran ke pembeli.']],
          ['Exporter','ri-ship-2-line',['Informasi pasokan dan kualitas lebih jelas.','Pengelolaan RFQ dan kontrak.','Monitoring pengiriman dan pembayaran.']],
          ['Admin','ri-shield-user-line',['Monitoring operasional sistem.','Pengelolaan pengguna dan peran.','Audit log dan laporan aktivitas.']],
        ];
      @endphp
      @foreach($benefits as $b)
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

{{-- FAQ --}}
<section id="faq" class="lp-section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <span class="lp-eyebrow">FAQ</span>
        <h2 class="lp-title">Pertanyaan yang sering diajukan.</h2>
        <p class="lp-lead">Informasi dasar tentang peran, harga acuan, verifikasi, dan alur perdagangan di COFTRACE.</p>
      </div>
      <div class="col-lg-8">
        <div class="accordion lp-accordion" id="lpFaq">
          @php
            $faqs = [
              ['q' => 'Apa itu harga acuan global di COFTRACE?', 'a' => 'Harga acuan global adalah referensi indikatif untuk memahami dinamika pasar kopi. Harga ini bukan harga transaksi lokal yang disepakati antar pelaku.'],
              ['q' => 'Apakah harga acuan sama dengan harga transaksi?', 'a' => 'Tidak. Harga transaksi ditentukan oleh kesepakatan pelaku perdagangan sesuai kondisi, kualitas, volume, dan ketentuan yang berlaku.'],
              ['q' => 'Siapa saja yang dapat menggunakan platform?', 'a' => 'Petani, collector, pengepul, koperasi, eksportir, dan admin sesuai peran serta hak akses yang diberikan.'],
              ['q' => 'Bagaimana proses verifikasi lahan dilakukan?', 'a' => 'Petani mengajukan data lahan, lalu collector melakukan pemeriksaan lapangan. Hasil verifikasi digunakan untuk memastikan validitas data asal.'],
              ['q' => 'Bagaimana asal-usul kopi dapat ditelusuri?', 'a' => 'Melalui pencatatan data lahan, panen, lot, inspeksi kualitas, pergerakan stok, dan transaksi yang terhubung dalam sistem.'],
              ['q' => 'Apa peran koperasi dalam ekosistem?', 'a' => 'Koperasi mengelola konsolidasi pasokan, standardisasi kualitas, stok, serta aktivitas perdagangan dengan eksportir.'],
              ['q' => 'Bagaimana eksportir mengajukan permintaan?', 'a' => 'Eksportir dapat menggunakan modul RFQ/permintaan pembelian sesuai implementasi dan hak akses yang tersedia di sistem.'],
            ];
          @endphp
          @foreach($faqs as $i => $faq)
          <div class="accordion-item">
            <h3 class="accordion-header" id="faqH{{ $i }}">
              <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqC{{ $i }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faqC{{ $i }}">{{ $faq['q'] }}</button>
            </h3>
            <div id="faqC{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" aria-labelledby="faqH{{ $i }}" data-bs-parent="#lpFaq">
              <div class="accordion-body">{{ $faq['a'] }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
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
