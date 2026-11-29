@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
  $loginUrl = $auth['loginUrl'] ?? route('login');
  $registerUrl = $auth['registerUrl'] ?? (Route::has('register') ? route('register') : null);
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
@endphp
<footer class="lp-footer">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-4">
        <a href="{{ url('/') }}" class="lp-footer-brand">
          <span class="lp-brand-mark">@include('_partials.macros',["width"=>28,"withbg"=>'#F5F0E8'])</span>
          <span>{{ config('variables.templateName', 'COFTRACE') }}</span>
        </a>
        <p class="lp-footer-desc">Platform B2B perdagangan kopi terintegrasi untuk transparansi harga acuan, verifikasi asal, standar kualitas, dan keterlacakan komoditas dari origin hingga global trade.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="lp-footer-title">Navigasi</h6>
        <ul class="lp-footer-links">
          <li><a href="#about">Tentang</a></li>
          <li><a href="#ecosystem">Ekosistem</a></li>
          <li><a href="#workflow">Alur</a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-3">
        <h6 class="lp-footer-title">Platform</h6>
        <ul class="lp-footer-links">
          <li><a href="#pricing-ref">Harga Acuan Global</a></li>
          <li><a href="#traceability">Traceability</a></li>
          <li><a href="#benefits">Manfaat</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h6 class="lp-footer-title">Akses</h6>
        <div class="d-flex flex-wrap gap-2">
          @if($isAuth)
            <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-light lp-btn-sm">Dashboard</a>
          @else
            <a href="{{ $loginUrl }}" class="lp-btn lp-btn-outline-light lp-btn-sm">Login</a>
            @if($registrationEnabled && $registerUrl)
              <a href="{{ $registerUrl }}" class="lp-btn lp-btn-light lp-btn-sm">Daftar</a>
            @endif
          @endif
        </div>
      </div>
    </div>
    <div class="lp-footer-bottom">
      <span>&copy; {{ date('Y') }} {{ config('variables.templateName', 'COFTRACE') }}. All rights reserved.</span>
      <span>From Origin to Global Trade</span>
    </div>
  </div>
</footer>
