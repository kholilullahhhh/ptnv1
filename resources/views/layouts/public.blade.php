<!DOCTYPE html>
@php
  $configData = Helper::appClasses();
  $customizerHidden = 'customizer-hide';
@endphp
<html lang="{{ session()->get('locale') ?? app()->getLocale() }}"
  class="{{ $configData['style'] }}-style layout-wide {{ $customizerHidden }}"
  dir="{{ $configData['textDirection'] }}" data-theme="{{ $configData['theme'] }}"
  data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{ url('/') }}" data-framework="laravel"
  data-template="front-menu-{{ $configData['themeOpt'] }}-{{ $configData['styleOpt'] }}"
  data-style="{{ $configData['styleOptVal'] }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>@yield('title', 'COFTRACE — Sistem Perdagangan Kopi Berbasis Harga Acuan Global')</title>
  <meta name="description" content="@yield('meta_description', 'Platform B2B perdagangan kopi terintegrasi yang menghubungkan petani, collector, kelompok, koperasi, dan eksportir melalui harga acuan global, verifikasi lahan, dan keterlacakan komoditas.')" />
  <meta name="keywords" content="perdagangan kopi, harga acuan global, traceability kopi, verifikasi lahan, eksportir kopi, supply chain kopi" />
  <meta property="og:title" content="@yield('og_title', 'COFTRACE - Dari Origin hingga Perdagangan Global')" />
  <meta property="og:description" content="@yield('og_description', 'Platform B2B perdagangan kopi terintegrasi untuk transparansi harga, verifikasi asal, kualitas, dan keterlacakan komoditas.')" />
  <meta property="og:type" content="@yield('og_type', 'website')" />
  <meta property="og:site_name" content="{{ config('variables.templateName', 'COFTRACE') }}" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="@yield('og_image', asset('images/landing/hero-coffee-plantation.jpg'))" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="@yield('og_title', 'COFTRACE - Dari Origin hingga Perdagangan Global')" />
  <meta name="twitter:description" content="@yield('og_description', 'Platform B2B perdagangan kopi terintegrasi untuk transparansi harga, verifikasi asal, kualitas, dan keterlacakan komoditas.')" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <link rel="icon" type="image/x-icon" href="{{ config('variables.templateFavicon') ? asset('storage/' . config('variables.templateFavicon')) : asset('assets/img/favicon/favicon.ico') }}" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  @include('layouts.sections.stylesFront')
  @vite(['resources/assets/css/public-landing.css'])
  @include('layouts.sections.scriptsIncludesFront')
  @stack('structured-data')
</head>
<body class="public-landing @yield('body_class')">
  <a class="lp-skip-link" href="#main-content">Lewati ke konten utama</a>
  <div class="lp-scroll-progress" data-scroll-progress aria-hidden="true">
    <span class="lp-scroll-progress-bar"></span>
  </div>
  @include('components.public.navbar')
  <main id="main-content">
    @include('components.public.flash')
    @yield('content')
  </main>
  @include('components.public.footer')
  @include('layouts.sections.scriptsFront')
  @vite(['resources/assets/js/public-landing.js'])
</body>
</html>
