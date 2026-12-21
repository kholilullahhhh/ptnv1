@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
  $loginUrl = $auth['loginUrl'] ?? route('login');
  $registerUrl = $auth['registerUrl'] ?? (Route::has('register') ? route('register') : null);
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
  $navigation = config('public-content.navigation', []);
@endphp
<footer class="lp-footer">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-5">
        <a href="{{ route('public.landing') }}" class="lp-footer-brand">
          <span class="lp-brand-mark">@include('_partials.macros',["width"=>28,"withbg"=>'#F5F0E8'])</span>
          <span>{{ config('variables.templateName', 'COFTRACE') }}</span>
        </a>
        <p class="lp-footer-desc">Platform B2B perdagangan kopi terintegrasi untuk transparansi harga acuan, verifikasi asal, standar kualitas, dan keterlacakan komoditas dari origin hingga perdagangan global.</p>
      </div>
      <div class="col-6 col-lg-3">
        <h6 class="lp-footer-title">Navigasi</h6>
        <ul class="lp-footer-links">
          @foreach($navigation as $item)
            <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <h6 class="lp-footer-title">Akses &amp; Dukungan</h6>
        <ul class="lp-footer-links">
          <li><a href="{{ $loginUrl }}">Masuk</a></li>
          @if($registrationEnabled && $registerUrl)<li><a href="{{ $registerUrl }}">Daftar</a></li>@endif
          <li><a href="{{ $dashboardUrl }}">Dashboard</a></li>
          <li><a href="{{ route('public.catalog.index') }}">Katalog Produk</a></li>
          <li><a href="{{ route('public.cart.index') }}">Keranjang</a></li>
          <li><a href="{{ route('public.faq') }}">FAQ</a></li>
          <li><a href="{{ route('public.pricing') }}">Harga Acuan</a></li>
          <li><a href="{{ route('public.about') }}">Tentang</a></li>
        </ul>
      </div>
    </div>
    <div class="lp-footer-bottom">
      <span>&copy; {{ date('Y') }} {{ config('variables.templateName', 'COFTRACE') }}. All rights reserved.</span>
      <span>Dari Origin hingga Perdagangan Global</span>
    </div>
  </div>
</footer>
