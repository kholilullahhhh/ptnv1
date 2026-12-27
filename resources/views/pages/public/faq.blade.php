@extends('layouts.public')

@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? url('/dashboard');
  $loginUrl = $auth['loginUrl'] ?? url('/login');
  $registerUrl = $auth['registerUrl'] ?? url('/register');
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
@endphp

@section('title', 'FAQ COFTRACE — Pertanyaan Umum')
@section('meta_description', 'Pertanyaan yang sering diajukan seputar harga acuan global, verifikasi lahan, traceability kopi, transaksi, pembayaran, dan keamanan data pada platform COFTRACE.')
@section('og_title', 'FAQ COFTRACE — Pertanyaan Umum')
@section('og_description', 'FAQ COFTRACE: jawaban ringkas tentang harga acuan global, verifikasi lahan, traceability, transaksi, pembayaran, dan keamanan data.')
@section('og_image', asset('images/landing/hero-coffee-plantation.jpg'))
@section('og_type', 'website')

@section('content')
@include('pages.public.partials.page-hero', [
    'eyebrow' => 'FAQ',
    'eyebrowIcon' => 'ri-question-line',
    'eyebrowStyle' => 'light',
    'title' => 'Pertanyaan yang sering diajukan.',
    'lead' => 'Jawaban singkat dan jelas seputar platform, harga acuan, verifikasi, traceability, transaksi, pembayaran, dan keamanan data.',
    'image' => asset('images/landing/hero-coffee-plantation.jpg'),
    'imageAlt' => 'Perkebunan kopi sebagai latar informasi platform COFTRACE',
])

<section class="lp-section">
    <div class="container">
        <div class="lp-faq-tools">
            <div class="lp-faq-search">
                <i class="ri-search-line" aria-hidden="true"></i>
                <input id="faqSearch" type="search" class="lp-faq-input" placeholder="Cari pertanyaan..." aria-label="Cari pertanyaan FAQ">
            </div>
            <div class="lp-faq-filters" id="lpFaqFilters" role="group" aria-label="Filter kategori FAQ">
                <button class="lp-faq-filter is-active" type="button" data-category="all">Semua</button>
                @foreach($categories as $category)
                    <button class="lp-faq-filter" type="button" data-category="{{ $category['key'] }}">{{ $category['label'] }}</button>
                @endforeach
            </div>
            <p class="lp-faq-count" id="lpFaqCount">Menampilkan {{ count($faqs) }} pertanyaan</p>
        </div>

        @foreach($categories as $category)
            @php
                $categoryItems = array_values(array_filter($faqs, fn ($faq) => ($faq['category'] ?? '') === $category['key']));
            @endphp
            @if($categoryItems !== [])
                <h2 class="lp-faq-category-title">{{ $category['label'] }}</h2>
                <div class="accordion lp-accordion" id="lpFaq-{{ $category['key'] }}" data-faq-group="{{ $category['key'] }}">
                    @foreach($categoryItems as $index => $faq)
                        @php
                            $faqId = 'lpFaqItem-' . $category['key'] . '-' . ($index + 1);
                        @endphp
                        <div class="accordion-item {{ $faqId }}" data-faq-item data-faq-category="{{ $category['key'] }}">
                            <h3 class="accordion-header">
                                <button class="accordion-button{{ ($index % 2) ? ' collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $faqId }}-collapse" aria-expanded="{{ ($index % 2) ? 'false' : 'true' }}" aria-controls="{{ $faqId }}-collapse">
                                    {{ $faq['question'] }}
                                </button>
                            </h3>
                            <div id="{{ $faqId }}-collapse" class="accordion-collapse collapse{{ ($index % 2) ? ' collapse' : ' show' }}" aria-labelledby="{{ $faqId }}">
                                <div class="accordion-body">{{ $faq['answer'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach

        <div class="lp-empty lp-faq-empty" id="lpFaqEmpty" hidden>
            <i class="ri-search-line" aria-hidden="true"></i>
            <h3>Tidak ada pertanyaan yang cocok.</h3>
            <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            <button class="lp-btn lp-btn-outline lp-btn-sm" type="button" id="lpFaqReset">Reset Pencarian</button>
        </div>
    </div>
</section>

<section class="lp-section lp-section-alt">
    <div class="container">
        <div class="lp-section-head center">
            <span class="lp-eyebrow">Kontak</span>
            <h2 class="lp-title">Masih ada pertanyaan?</h2>
            <p class="lp-lead">Klik untuk menghubungi admin COFTRACE melalui saluran yang tersedia, atau ajukan pertanyaan melalui halaman platform.</p>
        </div>
        <div class="lp-cta-actions justify-content-center">
            @if($contactEmail)
                <a class="lp-btn lp-btn-primary" href="mailto:{{ $contactEmail }}"><i class="ri-mail-line me-1"></i>Hubungi Admin</a>
            @endif
            <a class="lp-btn lp-btn-outline" href="{{ $loginUrl }}"><i class="ri-login-box-line me-1"></i>Ke Halaman Platform</a>
        </div>
    </div>
</section>

@push('structured-data')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'name' => 'FAQ COFTRACE',
            'mainEntity' => collect($faqs)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ])->values()->all(),
        ]) !!}
    </script>
@endpush

@endsection
