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

@section('title', 'Alur Perdagangan Kopi — COFTRACE')
@section('meta_description', 'Alur perdagangan kopi dari registrasi petani, verifikasi lahan, panen, lot, kualitas, penawaran, transaksi, kontrak, pengiriman, hingga pembayaran pada platform COFTRACE.')
@section('og_title', 'Alur Perdagangan Kopi — COFTRACE')
@section('og_description', 'Tahapan alur perdagangan kopi COFTRACE dari origin, verifikasi, produksi, kualitas, perdagangan, kontrak, pengiriman, hingga pembayaran.')
@section('og_image', asset('images/landing/supply-chain-warehouse.jpg'))
@section('og_type', 'article')

@section('content')
@include('pages.public.partials.page-hero', [
    'eyebrow' => 'Alur Perdagangan',
    'eyebrowIcon' => 'ri-route-line',
    'eyebrowStyle' => 'light',
    'title' => 'Proses terstruktur, dari registrasi hingga ekspor.',
    'lead' => 'COFTRACE dirancang untuk mendukung alur perdagangan kopi yang dapat diaudit: data dicatat, diverifikasi, diproses, dan ditelusuri di setiap tahap.',
    'image' => asset('images/landing/supply-chain-warehouse.jpg'),
    'imageAlt' => 'Gudang logistik dan rantai perdagangan kopi',
])

<section class="lp-section">
    <div class="container position-relative">
        <div class="lp-timeline-progress" aria-hidden="true"></div>
        @foreach($phases as $phase)
            <div class="lp-timeline-phase">
                <h2 class="lp-timeline-phase-title">{{ $phase['label'] }} <span>{{ $phase['range'] }}</span></h2>
                <ol class="lp-timeline" id="lpTimeline">
                    @foreach($steps as $step)
                        @if(($step['phase'] ?? '') === ($phase['key'] ?? ''))
                            <li class="lp-timeline-item" id="lpStep-{{ $step['number'] }}">
                                <div class="lp-timeline-marker">
                                    <span class="lp-timeline-dot"><i class="{{ $step['icon'] }}" aria-hidden="true"></i></span>
                                    <span class="lp-timeline-number" aria-hidden="true">{{ $step['number'] }}</span>
                                </div>
                                <div class="lp-timeline-body">
                                    <div class="lp-timeline-head">
                                        <h3>{{ $step['title'] }}</h3>
                                        <span class="lp-badge">{{ $step['module'] }}</span>
                                    </div>
                                    <p>{{ $step['description'] }}</p>
                                    <button class="lp-step-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#lpStepDetail-{{ $step['number'] }}" aria-expanded="false" aria-controls="lpStepDetail-{{ $step['number'] }}">
                                        Detail
                                        <span class="lp-step-toggle-icon" aria-hidden="true"></span>
                                    </button>
                                    <div id="lpStepDetail-{{ $step['number'] }}" class="collapse lp-step-collapse" data-bs-parent="#lpTimeline">
                                        <p>{{ $step['detail'] }}</p>
                                    </div>
                                </div>
                            </li>
                        @endif
                    @endforeach
                </ol>
            </div>
        @endforeach
    </div>
</section>

<section class="lp-section lp-section-alt">
    <div class="container">
        <div class="lp-section-head center">
            <span class="lp-eyebrow">Akurasi Alur</span>
            <h2 class="lp-title">Alur ini mengikuti modul yang benar-benar terpasang.</h2>
            <p class="lp-lead">{{ $note }}</p>
        </div>
    </div>
</section>

@include('pages.public.partials.final-cta', [
    'eyebrow' => 'Ekosistem COFTRACE',
    'title' => 'Dapatkan gambaran lengkap alur perdagangan kopi Anda.',
    'lead' => 'Gunakan halaman Ekosistem untuk peran masing-masing, halaman Traceability untuk perjalanan satu lot, dan halaman Harga Acuan untuk konteks harga.',
    'image' => asset('images/landing/supply-chain-warehouse.jpg'),
    'auth' => $auth,
    'dashboardUrl' => $dashboardUrl,
    'loginUrl' => $loginUrl,
    'registerUrl' => $registerUrl,
    'registrationEnabled' => $registrationEnabled,
])
@endsection
