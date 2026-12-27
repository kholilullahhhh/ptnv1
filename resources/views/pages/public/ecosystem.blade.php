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

@section('title', 'Penjamin Mutu Perdagangan Kopi — COFTRACE')
@section('meta_description', 'Penjamin Mutu COFTRACE: enam aktor B2B perdagangan kopi antara petani, collector, prosesor, koperasi, eksportir, dan admin, dengan peran, hak, tanggung jawab, dan alur hubungan yang jelas.')
@section('og_title', 'Penjamin Mutu Perdagangan Kopi — COFTRACE')
@section('og_description', 'Enam aktor dalam ekosistem perdagangan kopi: petani, collector, prosesor, koperasi, eksportir, dan admin, dengan alur dan hak akses yang jelas.')
@section('og_image', asset('images/landing/traceability-coffee-cherries.jpg'))
@section('og_type', 'website')

@section('content')
@include('pages.public.partials.page-hero', [
    'eyebrow' => 'Penjamin Mutu',
    'eyebrowIcon' => 'ri-community-line',
    'eyebrowStyle' => 'light',
    'title' => 'Enam aktor, satu rantai perdagangan kopi.',
    'lead' => 'Setiap pelaku memiliki peran, hak, dan tanggung jawab masing-masing. COFTRACE menjadikan alur hubungan antaraktor dapat dilihat dan diaudit.',
    'image' => asset('images/landing/traceability-coffee-cherries.jpg'),
    'imageAlt' => 'Ceri kopi sebagai bagian dari rantai perdagangan kopi',
])

<section class="lp-section">
    <div class="container">
        <div class="lp-flow" data-lp-flow>
            <ol class="lp-flow-chain">
                @foreach($roles as $role)
                    <li class="lp-flow-node-wrap">
                        <div class="lp-flow-node">
                            <span class="lp-flow-node-icon"><i class="{{ $role['icon'] }}" aria-hidden="true"></i></span>
                            <strong>{{ $role['name'] }}</strong>
                            <span class="lp-flow-node-text">{{ $role['summary'] }}</span>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
        <p class="lp-note mt-4"><strong>Catatan:</strong> Alur inti pasokan kopi: Petani → Collector (pengumpulan data & verifikasi) → Prosesor → Gudang Koperasi. Collector memverifikasi petani dan asal lahan sebelum data masuk ke rantai perdagangan, sedangkan Koperasi juga menjalankan tugas gudang.</p>
    </div>
</section>

<section class="lp-section lp-section-alt">
    <div class="container">
        <div class="lp-section-head center">
            <span class="lp-eyebrow">Peran</span>
            <h2 class="lp-title">Hak dan tanggung jawab masing-masing aktor.</h2>
            <p class="lp-lead">Setiap peran dibatasi pada tugasnya masing-masing tanpa saling tumpang tindih pada fungsi transaksi.</p>
        </div>
        <div class="row g-4">
            @foreach($roles as $role)
                <div class="col-md-6 col-xl-4">
                    <div class="lp-role-card">
                        <div class="lp-role-icon"><i class="{{ $role['icon'] }}"></i></div>
                        <h3>{{ $role['name'] }}</h3>
                        <p>{{ $role['summary'] }}</p>
                        @if(!empty($role['note']))
                            <p class="lp-role-note"><strong>Catatan:</strong> {{ $role['note'] }}</p>
                        @endif
                        <h4 class="lp-role-subtitle">Tanggung Jawab</h4>
                        <ul class="lp-check-list">
                            @foreach($role['responsibilities'] as $item)
                                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                        <h4 class="lp-role-subtitle">Manfaat</h4>
                        <ul class="lp-check-list">
                            @foreach($role['benefits'] as $item)
                                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('pages.public.partials.final-cta', [
    'eyebrow' => 'Penjamin Mutu COFTRACE',
    'title' => 'Pilih peran Anda dalam rantai perdagangan kopi.',
    'lead' => 'Jika Anda petani, collector, prosesor, koperasi, eksportir, atau admin, jelajahi alur kerja dan fitur yang mencerminkan peran tersebut.',
    'image' => asset('images/landing/traceability-coffee-cherries.jpg'),
    'auth' => $auth,
    'dashboardUrl' => $dashboardUrl,
    'loginUrl' => $loginUrl,
    'registerUrl' => $registerUrl,
    'registrationEnabled' => $registrationEnabled,
])
@endsection
