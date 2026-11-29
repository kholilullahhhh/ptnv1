@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
  $loginUrl = $auth['loginUrl'] ?? route('login');
  $registerUrl = $auth['registerUrl'] ?? (Route::has('register') ? route('register') : null);
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
@endphp
<nav class="lp-nav" id="lpNav" aria-label="Navigasi utama">
  <div class="container">
    <div class="lp-nav-inner">
      <a href="{{ url('/') }}" class="lp-brand" aria-label="{{ config('variables.templateName', 'COFTRACE') }} beranda">
        <span class="lp-brand-mark">@include('_partials.macros',["width"=>28,"withbg"=>'#183D2B'])</span>
        <span class="lp-brand-name">{{ config('variables.templateName', 'COFTRACE') }}</span>
      </a>

      <button class="lp-nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#lpNavMenu" aria-controls="lpNavMenu" aria-expanded="false" aria-label="Buka menu">
        <i class="ri-menu-3-line"></i>
      </button>

      <div class="collapse lp-nav-menu" id="lpNavMenu">
        <ul class="lp-nav-links">
          <li><a href="#hero" class="lp-nav-link">Beranda</a></li>
          <li><a href="#about" class="lp-nav-link">Tentang</a></li>
          <li><a href="#pricing-ref" class="lp-nav-link">Harga Acuan</a></li>
          <li><a href="#ecosystem" class="lp-nav-link">Ekosistem</a></li>
          <li><a href="#workflow" class="lp-nav-link">Alur</a></li>
          <li><a href="#traceability" class="lp-nav-link">Traceability</a></li>
          <li><a href="#faq" class="lp-nav-link">FAQ</a></li>
        </ul>
        <div class="lp-nav-actions">
          @if($isAuth)
            <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-primary lp-btn-sm"><i class="ri-dashboard-line me-1"></i>Dashboard</a>
          @else
            <a href="{{ $loginUrl }}" class="lp-btn lp-btn-ghost lp-btn-sm">Login</a>
            @if($registrationEnabled && $registerUrl)
              <a href="{{ $registerUrl }}" class="lp-btn lp-btn-primary lp-btn-sm">Daftar</a>
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>
</nav>
