@extends('layouts.public')

@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? url('/dashboard');
  $loginUrl = $auth['loginUrl'] ?? url('/login');
  $registerUrl = $auth['registerUrl'] ?? url('/register');
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
  $auth = [
    'check' => $isAuth,
    'dashboardUrl' => $dashboardUrl,
    'loginUrl' => $loginUrl,
    'registerUrl' => $registerUrl,
    'registrationEnabled' => $registrationEnabled,
  ];
@endphp

@section('title', 'Traceability Kopi — COFTRACE')
@section('meta_description', 'Kemampuan traceability COFTRACE untuk melacak asal, panen, lot, kualitas, stok, transaksi, dan pembayaran kopi dari origin hingga ekspor.')
@section('og_title', 'Traceability Kopi — COFTRACE')
@section('og_description', 'Visual perjalanan satu coffee lot dari perkebunan hingga ekspor: asal lahan, panen, lot, inspeksi kualitas, stok, perdagangan, dan pembayaran.')
@section('og_image', asset('images/landing/traceability-coffee-cherries.jpg'))
@section('og_type', 'article')

@section('content')
{{-- Hero traceability: tepat satu window desktop, tidak melewati lipatan. --}}
<style>
  @media (min-width: 992px) {
    .public-landing .lp-page-hero-trace { height: 100vh; min-height: 0; }
  }
</style>
@include('pages.public.partials.page-hero', [
    'class' => 'lp-page-hero-trace',
    'eyebrow' => 'Traceability',
    'eyebrowIcon' => 'ri-route-line',
    'eyebrowStyle' => 'light',
    'title' => 'Setiap lot kopi memiliki cerita yang dapat ditelusuri.',
    'lead' => 'Dari lahan petani hingga pengiriman dan pembayaran, COFTRACE menelusuri satu lot kopi melalui data yang dicatat secara berurutan.',
    'image' => asset('images/landing/traceability-coffee-cherries.jpg'),
    'imageAlt' => 'Ceri kopi di perkebunan sebagai awal keterlacakan komoditas',
    'journey' => [
        ['label' => 'Asal lahan', 'icon' => 'ri-map-pin-2-line'],
        ['label' => 'Panen', 'icon' => 'ri-plant-line'],
        ['label' => 'Coffee lot', 'icon' => 'ri-archive-2-line'],
        ['label' => 'Kualitas', 'icon' => 'ri-flask-line'],
        ['label' => 'Perpindahan stok', 'icon' => 'ri-exchange-box-line'],
        ['label' => 'Perdagangan', 'icon' => 'ri-hand-coin-line'],
        ['label' => 'Pembayaran', 'icon' => 'ri-secure-payment-line'],
    ],
])

<section class="lp-section lp-section-alt">
    <div class="container">
        <div class="lp-section-head center">
            <span class="lp-eyebrow">Konsep</span>
            <h2 class="lp-title">Empat pilar pelacakan kopi.</h2>
            <p class="lp-lead">Traceability bukan sekadar menampilkan satu angka, tetapi menghubungkan perubahan dan bukti pada setiap tahap pembelian kopi.</p>
        </div>
        <div class="row g-4">
            @foreach($pillars as $pillar)
                <div class="col-md-6 col-xl-3">
                    <div class="lp-benefit">
                        <div class="lp-role-icon"><i class="{{ $pillar['icon'] }}"></i></div>
                        <h3>{{ $pillar['title'] }}</h3>
                        <p>{{ $pillar['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@if($hasData)
    <section class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <span class="lp-eyebrow">Perjalanan Lot</span>
                <h2 class="lp-title">Perjalanan satu coffee lot.</h2>
                <p class="lp-lead">Visual berikut disusun dari data lot yang tersedia. Setiap tahap disusun sesuai urutan asal hingga pelacakan.</p>
            </div>

            <div class="lp-trace-summary">
                <div class="lp-trace-summary-head">
                    <div>
                        <span class="lp-badge {{ $isDemo ? 'is-demo' : 'is-live' }}">{{ $isDemo ? 'Contoh Data Demo' : 'Data Terdaftar' }}</span>
                        <h3 class="lp-trace-lot-title">{{ $summary['commodity'] ?? 'Coffee Lot' }} <span>{{ $summary['lotCode'] ?? '-' }}</span></h3>
                    </div>
                    <span class="lp-badge">{{ $summary['status'] }}</span>
                </div>
                <div class="lp-meta-list">
                    <div class="lp-meta"><span>Klon</span><span>{{ $summary['variety'] ?? '-' }}</span></div>
                    <div class="lp-meta"><span>Grade</span><span>{{ $summary['grade'] ?? '-' }}</span></div>
                    <div class="lp-meta"><span>Luas / kuantitas</span><span>{{ $summary['quantityKg'] !== null ? number_format((float) $summary['quantityKg'], 2, ',', '.') . ' kg' : '-' }}</span></div>
                    <div class="lp-meta"><span>Wilayah</span><span>{{ $summary['region'] ?? '-' }}</span></div>
                </div>
            </div>

            <ol class="lp-timeline lp-journey">
                @foreach($journey as $stage)
                    @php
                        $stageDef = collect($stages)->firstWhere('key', $stage['key']);
                    @endphp
                    <li class="lp-timeline-item">
                        <div class="lp-timeline-marker">
                            <span class="lp-timeline-dot">
                                <i class="{{ $stageDef['icon'] ?? 'ri-map-pin-line' }}" aria-hidden="true"></i>
                                <span class="lp-timeline-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </span>
                        </div>
                        <div class="lp-timeline-body">
                            <div class="lp-timeline-head">
                                <h3>{{ $stage['label'] }}</h3>
                            </div>
                            @if($stage['available'])
                                <dl class="lp-journey-list">
                                    @foreach($stage['items'] as $item)
                                        <div class="lp-journey-item">
                                            <dt>{{ $item['label'] }}</dt>
                                            <dd>{{ $item['value'] ?? 'Belum tersedia' }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @else
                                <p class="lp-journey-empty">Data tahap ini belum tersedia.</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="lp-data-note">
                <i class="ri-information-line" aria-hidden="true"></i>
                <p>Data yang ditampilkan berasal dari database. Identitas pribadi tidak ditampilkan pada halaman publik, dan data demo ditandai sebagai contoh. Untuk riwayat lengkap sesuai hak akses, gunakan dashboard platform.</p>
            </div>
        </div>
    </section>
@else
    <section class="lp-section">
        <div class="container">
            <div class="lp-empty lp-empty-state">
                <i class="ri-shape-line"></i>
                <h3>Belum ada contoh lot untuk ditampilkan.</h3>
                <p>Belum ada lot kopi dengan data pemeriksaan atau rantai transaksi yang tersedia saat ini.</p>
                <small>Gunakan data demo melalui alur produksi dan perdagangan kopi pada halaman Alur.</small>
            </div>
        </div>
    </section>
@endif

@include('pages.public.partials.final-cta', [
    'eyebrow' => 'Traceability',
    'title' => 'Lihat asal-usul kopi Anda secara penuh.',
    'lead' => 'Daftar akun, kirim data lahan, dan ikuti alur verifikasi, panen, lot, kualitas, stok, transaksi, dan pembayaran hingga ekspor.',
    'image' => asset('images/landing/traceability-coffee-cherries.jpg'),
    'auth' => $auth,
    'dashboardUrl' => $dashboardUrl,
    'loginUrl' => $loginUrl,
    'registerUrl' => $registerUrl,
    'registrationEnabled' => $registrationEnabled,
])
@endsection
