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

  $usdIdrRate = isset($exchangeRate['rate']) ? (float) $exchangeRate['rate'] : null;
  $usdIdrDate = !empty($exchangeRate['rateDate'])
    ? \Illuminate\Support\Carbon::parse($exchangeRate['rateDate'])->translatedFormat('d M Y')
    : '—';
  $usdIdrStatus = ($exchangeRate['isSimulated'] ?? false)
    ? 'Simulasi'
    : (($exchangeRate['isLive'] ?? false) ? 'Live' : 'Tersimpan');
@endphp

@section('title', 'Harga Acuan Global Kopi — COFTRACE')
@section('meta_description', 'Penjelasan harga acuan global kopi, perbedaan harga global, indikatif lokal, dan transaksi aktual, serta simulasi perhitungan harga yang berlabel indikatif.')
@section('og_title', 'Harga Acuan Global Kopi — COFTRACE')
@section('og_description', 'Harga acuan global sebagai referensi indikatif pasar kopi, konversi kurs, komponen biaya, simulasi indikatif lokal, dan klarifikasi perbedaan dengan harga transaksi aktual.')
@section('og_image', asset('images/landing/quality-green-beans.jpg'))
@section('og_type', 'website')

@section('content')
@include('pages.public.partials.page-hero', [
    'eyebrow' => 'Harga Acuan Global',
    'eyebrowIcon' => 'ri-global-line',
    'eyebrowStyle' => 'light',
    'title' => 'Referensi pasar, bukan klaim harga transaksi.',
    'lead' => 'Harga acuan global membantu membaca arah pasar kopi. Harga transaksi tetap ditentukan oleh kesepakatan antar pelaku berdasarkan kualitas, volume, waktu, dan ketentuan perdagangan.',
    'image' => asset('images/landing/quality-green-beans.jpg'),
    'imageAlt' => 'Biji kopi hijau untuk pemeriksaan kualitas dan penentuan harga',
    'meta' => [
        ['label' => 'Sumber', 'value' => $hasSimulatedData ? 'Sumber dapat diterima' : 'Data aktif'],
        ['label' => 'Jumlah komoditas', 'value' => (string) $commodityCount],
        ['label' => 'Terakhir diperbarui', 'value' => $lastUpdated?->format('d M Y H:i') ?? 'Belum tersedia'],
    ],
])

<section class="lp-section">
    <div class="container">
        @include('pages.public.partials.section-head', [
            'embedded' => true,
            'eyebrow' => 'Konsep Harga',
            'title' => 'Perbedaan tiga jenis harga kopi.',
            'lead' => 'Memahami perbedaan antara harga acuan, harga indikatif lokal, dan harga transaksi aktual adalah dasar keputusan perdagangan yang lebih jelas.',
        ])

        <div class="row g-4">
            @foreach($concepts as $concept)
                <div class="col-md-6 col-lg-4">
                    <div class="lp-benefit">
                        <div class="lp-role-icon"><i class="{{ $concept['icon'] }}"></i></div>
                        <span class="lp-badge">{{ $concept['badge'] }}</span>
                        <h3 class="lp-concept-title">{{ $concept['label'] }}</h3>
                        <p>{{ $concept['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="lp-section lp-section-alt">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <span class="lp-eyebrow">Data Terkini</span>
                <h2 class="lp-title">Referensi harga global dari database.</h2>
                <p class="lp-lead mb-4">Tabel berikut menampilkan data harga acuan aktif yang tersedia. Sumber, mata uang, unit, dan waktu pembaruan dicatat sebagai data tersedia; harga dianggap indikatif.</p>

                @if($latestPrices->isNotEmpty())
                    <div class="lp-data-panel">
                        <div class="lp-data-head">
                            <h3><i class="ri-bar-chart-box-line me-1"></i> Harga Acuan Aktif</h3>
                            <span class="lp-badge">Indikatif</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table lp-table">
                                <thead><tr><th>Komoditas</th><th>Harga (USD)</th><th>Setara Rupiah</th><th>Mata Uang</th><th>Unit</th><th>Tanggal</th><th>Sumber</th></tr></thead>
                                <tbody>
                                    @foreach($latestPrices as $price)
                                        <tr>
                                            <td><div class="fw-semibold">{{ $price->commodity?->name ?? '-' }}</div><small class="text-muted">{{ $price->variety?->name ?? 'Semua varietas' }}</small></td>
                                            <td class="lp-price">{{ number_format((float) $price->price, 2) }}</td>
                                            <td class="lp-price-idr" data-usd-to-idr data-usd="{{ (float) $price->price }}" data-currency="{{ $price->currency }}" data-unit="{{ $price->unit }}">
                                                @if($usdIdrRate && strtoupper((string) $price->currency) === 'USD')
                                                    <span data-idr-value>Rp {{ number_format((float) $price->price * $usdIdrRate, 0, ',', '.') }}</span>
                                                    <small class="d-block">per {{ $price->unit }}</small>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>{{ $price->currency }}</td>
                                            <td>{{ $price->unit }}</td>
                                            <td>{{ $price->effective_date?->format('d M Y') }}</td>
                                            <td><span class="lp-source">{{ $price->source }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($usdIdrRate)
                            <p class="lp-table-note">Setara Rupiah memakai kurs USD/IDR <span data-rate-value>Rp {{ number_format($usdIdrRate, 0, ',', '.') }}</span> (<span data-rate-status>{{ $usdIdrStatus }}</span> · <span data-rate-date>{{ $usdIdrDate }}</span>) dan diperbarui otomatis. Nilai bersifat indikatif, bukan harga transaksi.</p>
                        @endif
                    </div>
                @else
                    <div class="lp-empty lp-empty-state">
                        <i class="ri-database-2-line"></i>
                        <h3>Data harga acuan global belum tersedia.</h3>
                        <p>Informasi harga acuan akan ditampilkan setelah data dikirim ke sistem.</p>
                        <small>Silakan cek kembali nanti atau hubungi administrator platform.</small>
                    </div>
                @endif
            </div>
            <div class="col-lg-5">
                @if($sources->isNotEmpty())
                    <div class="lp-card">
                        <h3 class="lp-card-title"><i class="ri-database-line me-1"></i> Sumber &amp; Pembaruan</h3>
                        <ul class="lp-source-list">
                            @foreach($sources as $source)
                                <li>
                                    <div>
                                        <strong>{{ $source['source'] }}</strong>
                                        <small class="text-muted">{{ $source['count'] }} entri tercatat</small>
                                    </div>
                                    <span class="lp-source-badge {{ $source['isSimulated'] ? 'is-simulated' : 'is-live' }}">{{ $source['isSimulated'] ? 'Simulasi' : 'Aktif' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($exchangeRate)
                    <div class="lp-card" data-live-rate data-rate-endpoint="{{ route('public.pricing.rate') }}" data-rate-poll="60000">
                        <h3 class="lp-card-title"><i class="ri-exchange-dollar-line me-1"></i> Kurs USD → IDR</h3>
                        <div class="lp-meta-list">
                            <div class="lp-meta"><span>1 USD</span><span data-rate-value>Rp {{ number_format((float) ($exchangeRate['rate'] ?? 0), 0, ',', '.') }}</span></div>
                            <div class="lp-meta"><span>Sumber</span><span data-rate-source>{{ $exchangeRate['source'] ?? 'Tidak tercatat' }}</span></div>
                            <div class="lp-meta"><span>Diperbarui</span><span data-rate-date>{{ $usdIdrDate }}</span></div>
                            <div class="lp-meta"><span>Status</span><span class="lp-rate-status {{ ($exchangeRate['isSimulated'] ?? false) ? 'is-simulated' : 'is-live' }}" data-rate-status>{{ $usdIdrStatus }}</span></div>
                        </div>
                        <p class="lp-card-note">Nilai rupiah pada halaman ini dihitung dari kurs ini dan diperbarui otomatis. Kurs adalah indikasi pasar, bukan jaminan harga transaksi.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="lp-section lp-section-chart">
    <div class="container">
        <div class="lp-section-head center">
            <span class="lp-eyebrow">Riwayat Harga</span>
            <h2 class="lp-title">Perubahan harga acuan dalam data tersedia.</h2>
            <p class="lp-lead">Grafik menampilkan data historis aktif. Perubahan antar titik dibaca dari database, bukan dari simulasi tambahan.</p>
        </div>

        @if($history->isNotEmpty())
            <x-public.price-chart id="lpPricingPriceChart" default-range="1m" />
        @else
            <div class="lp-empty lp-empty-state">
                <i class="ri-database-2-line"></i>
                <h3>Riwayat harga belum tersedia.</h3>
                <p>Harga acuan aktif akan dikumpulkan menjadi riwayat apabila data historis tersedia.</p>
            </div>
        @endif
    </div>
</section>

<section class="lp-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <span class="lp-eyebrow">Faktor Harga</span>
                <h2 class="lp-title">Faktor yang memengaruhi harga kopi.</h2>
                <p class="lp-lead mb-4">Harga tidak lahir dari satu nilai tunggal. Faktor kualitas, proses, volume, dan pasar bersama-sama membentuk nilai komoditas.</p>
                <div class="row g-3">
                    @foreach($factors as $factor)
                        <div class="col-md-6">
                            <div class="lp-benefit">
                                <h3><i class="{{ $factor['icon'] }}"></i>{{ $factor['title'] }}</h3>
                                <p>{{ $factor['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                @if($formula)
                    <div class="lp-card">
                        <h3 class="lp-card-title"><i class="ri-calculator-line me-1"></i> Komponen Perhitungan</h3>
                        <p class="lp-card-note">{{ $formula->name }}</p>
                        <div class="lp-meta-list">
                            <div class="lp-meta"><span>Biaya proses / kg</span><span>{{ number_format((float) $formula->processing_cost_per_kg, 2, ',', '.') }}</span></div>
                            <div class="lp-meta"><span>Biaya distribusi / kg</span><span>{{ number_format((float) $formula->distribution_cost_per_kg, 2, ',', '.') }}</span></div>
                            <div class="lp-meta"><span>Margin</span><span>{{ number_format((float) $formula->margin_percent, 2, ',', '.') }}%</span></div>
                        </div>
                    </div>
                @else
                    <div class="lp-card">
                        <h3 class="lp-card-title"><i class="ri-calculator-line me-1"></i> Komponen Perhitungan</h3>
                        <p class="lp-card-note">Data komponen harga belum tersedia.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="lp-section lp-section-dark">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <span class="lp-eyebrow">Simulasi Indikatif</span>
                <h2 class="lp-title">Contoh perhitungan harga indikatif lokal.</h2>
                @if($simulation)
                    <p class="lp-lead">Contoh perhitungan berdasarkan data terkini. Hasil ini <strong>bukan harga transaksi final</strong>, melainkan indikasi berbasis data dan konfigurasi formula.</p>
                    <div class="lp-simulation">
                        <div class="lp-sim-row"><span>Harga acuan global</span><strong>{{ number_format((float) $simulation['globalPriceUsd'], 2, ',', '.') }} {{ $simulation['currency'] }} / {{ $simulation['unit'] }}</strong></div>
                        <div class="lp-sim-row"><span>Konversi kurs</span><strong>{{ number_format((float) $simulation['rate'], 2, ',', '.') }} {{ $simulation['currency'] }}</strong></div>
                        <div class="lp-sim-row"><span>Subtotal</span><strong>Rupiah {{ number_format((float) $simulation['subtotal'], 2, ',', '.') }}</strong></div>
                        <div class="lp-sim-row"><span>Margin</span><strong>{{ number_format((float) $simulation['marginPercent'], 2, ',', '.') }}%</strong></div>
                        <div class="lp-sim-row lp-sim-total"><span>Indikatif lokal</span><strong>Rupiah {{ number_format((float) $simulation['indicative'], 2, ',', '.') }}</strong></div>
                    </div>
                    <p class="lp-card-note mt-3">Formula: {{ $simulation['formulaName'] }}.</p>
                @else
                    <p class="lp-lead">Data simulasi untuk contoh perhitungan belum tersedia. Pastikan data harga acuan, kurs, dan formula tersedia sebelum menampilkan simulasi.</p>
                @endif
            </div>
            <div class="col-lg-5">
                <div class="lp-card">
                    <h3 class="lp-card-title"><i class="ri-information-line me-1"></i> Penerapan</h3>
                    <ul class="lp-check-list">
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Harga acuan digunakan sebagai referensi pembacaan pasar.</span></li>
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Kurs dan komponen biaya dikalkulasi untuk indikasi lokal.</span></li>
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Harga transaksi berasal dari kesepakatan dalam penawaran dan kontrak.</span></li>
                    </ul>
                    <p class="lp-card-note mt-3">Simulasi dihitung dari data tersedia. Angka disusun berdasarkan formula aktif; bukan harga transaksi final.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@include('pages.public.partials.final-cta', [
    'eyebrow' => 'Harga Acuan & Transaksi',
    'title' => 'Diskusikan harga acuan dengan proses transaksi Anda.',
    'lead' => 'COFTRACE menyediakan data acuan dan alur perhitungan yang dapat dipakai dalam perencanaan, negosiasi, dan kontrak kopi.',
    'image' => asset('images/landing/quality-green-beans.jpg'),
    'auth' => $auth,
    'dashboardUrl' => $dashboardUrl,
    'loginUrl' => $loginUrl,
    'registerUrl' => $registerUrl,
    'registrationEnabled' => $registrationEnabled,
])
@endsection
