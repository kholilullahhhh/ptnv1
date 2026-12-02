@extends('layouts.public')

@php
    $isAuth = $auth['check'] ?? auth()->check();
    $dashboardUrl = $auth['dashboardUrl'] ?? url('/dashboard');
    $loginUrl = $auth['loginUrl'] ?? url('/login');
    $registerUrl = $auth['registerUrl'] ?? url('/register');
    $registrationEnabled = $auth['registrationEnabled'] ?? get_setting('allow_registration', '1') === '1';
    $auth = [
        'check' => $isAuth,
        'dashboardUrl' => $dashboardUrl,
        'loginUrl' => $loginUrl,
        'registerUrl' => $registerUrl,
        'registrationEnabled' => $registrationEnabled,
    ];
@endphp

@section('title', 'Tentang COFTRACE — Membangun Kepercayaan dalam Rantai Kopi')
@section('meta_description',
    'Tentang COFTRACE: platform B2B perdagangan kopi yang menghubungkan transparansi harga
    acuan, verifikasi asal, kualitas, dan keterlacakan komoditas dari origin hingga global trade.')
@section('og_title', 'Tentang COFTRACE — Membangun Kepercayaan dalam Rantai Kopi')
@section('og_description',
    'Kenapa COFTRACE dibangun: platform B2B perdagangan kopi untuk data lahan, verifikasi, harga
    acuan, kualitas, stok, transaksi, dan traceability yang dapat diaudit.')
@section('og_image', asset('images/landing/origin-coffee-farmer.jpg'))
@section('og_type', 'website')

@section('content')
    @include('pages.public.partials.page-hero', [
        'eyebrow' => 'Tentang COFTRACE',
        'eyebrowIcon' => 'ri-leaf-line',
        'eyebrowStyle' => 'light',
        'title' => 'Kepercayaan dimulai dari data yang dapat dipertanggungjawabkan.',
        'lead' =>
            'COFTRACE dibangun untuk rantai pasok kopi yang lebih transparan, verifikasi asal lebih kuat, kualitas lebih terukur, dan alur perdagangan lebih dapat ditelusuri.',
        'image' => asset('images/landing/origin-coffee-farmer.jpg'),
        'imageAlt' => 'Petani kopi dan perkebunan di tengah pembangunan COFTRACE',
        'meta' => [
            ['label' => 'Posisi', 'value' => 'B2B coffee trading'],
            ['label' => 'Fokus', 'value' => 'Origin, kualitas, harga acuan'],
        ],
    ])

    <section class="lp-section">
        <div class="container">
            @include('pages.public.partials.section-head', [
                'embedded' => true,
                'eyebrow' => 'Latar Belakang',
                'title' => 'Masalah yang dihadapi rantai pasok kopi.',
                'lead' =>
                    'Rantai pasok kopi jarang memiliki tiga fondasi yang saling terkait: kebenaran harga, kebenaran asal, dan kebenaran kualitas.',
            ])

            <div class="row g-4">
                @foreach ($problems as $problem)
                    <div class="col-md-6 col-lg-4">
                        <div class="lp-benefit">
                            <h3><i class="{{ $problem['icon'] }}" aria-hidden="true"></i>{{ $problem['title'] }}</h3>
                            <p>{{ $problem['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <img src="{{ asset('images/landing/quality-green-beans.jpg') }}"
                        alt="Biji kopi hijau untuk pemeriksaan kualitas" class="lp-story-img" style="min-height:360px;"
                        loading="lazy">
                </div>
                <div class="col-lg-6">
                    <span class="lp-eyebrow">Mengapa COFTRACE</span>
                    <h2 class="lp-title">Solusi untuk ketelusuran yang selama ini sulit dicapai.</h2>
                    <p class="lp-lead mb-4">COFTRACE menghubungkan data asal, verifikasi lapangan, harga acuan, dan proses
                        produksi dalam satu sistem. Setiap tahap diberi label dan status, sehingga alur perdagangan menjadi
                        dapat diaudit.</p>
                    <ul class="lp-check-list">
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Data lahan dengan batas polygon
                                dan luas terhitung.</span></li>
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Status verifikasi collector dan
                                riwayat perubahan.</span></li>
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Referensi harga acuan global dan
                                simulasi indikatif lokal.</span></li>
                        <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>Pemeriksaan kualitas, lot, stok,
                                kontrak, transaksi, dan pembayaran.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section lp-section-dark">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <span class="lp-eyebrow">Visi &amp; Misi</span>

                    <h2 class="lp-title">Visi kewajiban platform ini.</h2>

                    <p class="lp-lead">
                        Menjadikan perdagangan kopi B2B lebih transparan, wajar, dan dapat ditelusuri,
                        mulai dari kebun hingga perjanjian ekspor.
                    </p>

                    <div class="lp-story-card">

                        <h3 class="lp-story-card-title"
                            style="font-family: 'Cormorant Garamond', Georgia, serif;
                   font-size: 38px;
                   font-weight: 600;
                   font-style: italic;
                   letter-spacing: -1.5px;
                   color: #D6B77A;
                   line-height: 1.1;
                   margin-bottom: 14px;
                   position: relative;">
                            Visi
                            <span
                                style="display: block;
                         width: 55px;
                         height: 2px;
                         margin-top: 7px;
                         background: linear-gradient(90deg, #D6B77A, transparent);
                         border-radius: 50%;
                         transform: rotate(-3deg);">
                            </span>
                        </h3>

                        <p>
                            Menjadi platform perdagangan kopi terintegrasi yang transparan,
                            terpercaya, dan berkelanjutan melalui pemanfaatan teknologi digital
                            serta harga acuan global untuk menghubungkan seluruh pelaku rantai
                            pasok kopi dari petani hingga eksportir.
                        </p>

                        <h3 class="lp-story-card-title"
                            style="font-family: 'Cormorant Garamond', Georgia, serif;
                   font-size: 38px;
                   font-weight: 600;
                   font-style: italic;
                   letter-spacing: -1.5px;
                   color: #D6B77A;
                   line-height: 1.1;
                   margin-top: 30px;
                   margin-bottom: 14px;
                   position: relative;">
                            Misi
                            <span
                                style="display: block;
                         width: 55px;
                         height: 2px;
                         margin-top: 7px;
                         background: linear-gradient(90deg, #D6B77A, transparent);
                         border-radius: 50%;
                         transform: rotate(-3deg);">
                            </span>
                        </h3>

                        <p>
                            Membangun ekosistem perdagangan kopi yang transparan melalui
                            penyediaan harga acuan global, ketertelusuran asal dan kualitas kopi,
                            integrasi rantai pasok, serta pencatatan transaksi yang akuntabel
                            dari petani hingga eksportir.
                        </p>

                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="lp-eyebrow">Nilai Utama</span>
                    <h2 class="lp-title">Prinsip yang tidak berubah.</h2>
                    <p class="lp-lead">Setiap fitur platform dirancang mengikuti batas peran dan prinsip akuntabilitas yang
                        sama.</p>
                    <div class="lp-values-grid">
                        @foreach ($values as $value)
                            <div class="lp-value-card">
                                <span class="lp-value-icon"><i class="{{ $value['icon'] }}"></i></span>
                                <div>
                                    <h3>{{ $value['title'] }}</h3>
                                    <p>{{ $value['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="lp-eyebrow">Komitmen</span>
                    <h2 class="lp-title">Komitmen terhadap petani dan rantai pasok.</h2>
                    <p class="lp-lead mb-0">Platform menghargai peran petani sebagai pemasok awal. COFTRACE tidak
                        menghakimi, tetapi memastikan setiap klaim dapat divalidasi, dicatat, dan ditelusuri.</p>
                </div>
                <div class="col-lg-6">
                    <div class="lp-quote-card">
                        <i class="ri-quote-line" aria-hidden="true"></i>
                        <p>“Dari kebun hingga perdagangan global, setiap data penting harus bisa dipertanggungjawabkan.”</p>
                        <span class="lp-quote-author">Filosofi COFTRACE</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('pages.public.partials.final-cta', [
        'eyebrow' => 'Ekosistem COFTRACE',
        'title' => 'Mulai dari kepercayaan pertama sebelum masuk ke perdagangan.',
        'lead' =>
            'Pelajari alur perdagangan, peran aktor, dan cara platform mendokumentasikan asal kopi sebelum Anda bergabung sebagai petani, pengepul, koperasi, eksportir, atau admin.',
        'image' => asset('images/landing/supply-chain-warehouse.jpg'),
        'auth' => $auth,
        'dashboardUrl' => $dashboardUrl,
        'loginUrl' => $loginUrl,
        'registerUrl' => $registerUrl,
        'registrationEnabled' => $registrationEnabled,
    ])
@endsection
