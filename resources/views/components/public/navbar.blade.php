@php
  $isAuth = $auth['check'] ?? auth()->check();
  $dashboardUrl = $auth['dashboardUrl'] ?? (Route::has('dashboard') ? route('dashboard') : url('/dashboard'));
  $loginUrl = $auth['loginUrl'] ?? route('login');
  $registerUrl = $auth['registerUrl'] ?? (Route::has('register') ? route('register') : null);
  $registrationEnabled = $auth['registrationEnabled'] ?? (get_setting('allow_registration', '1') === '1');
  $navigation = config('public-content.navigation', []);
@endphp
<nav class="lp-nav" id="lpNav" aria-label="Navigasi utama">
  <div class="container">
    <div class="lp-nav-inner">
      <a href="{{ route('public.landing') }}" class="lp-brand" aria-label="{{ config('variables.templateName', 'COFTRACE') }} beranda">
        <span class="lp-brand-mark">@include('_partials.macros',["width"=>28,"withbg"=>'#603b00'])</span>
        <span class="lp-brand-name">{{ config('variables.templateName', 'COFTRACE') }}</span>
      </a>

      <button class="lp-nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#lpNavMenu" aria-controls="lpNavMenu" aria-expanded="false" aria-label="Buka menu">
        <i class="ri-menu-3-line"></i>
      </button>

      <div class="collapse lp-nav-menu" id="lpNavMenu">
        <ul class="lp-nav-links">
          @foreach($navigation as $item)
            <li>
              <a href="{{ route($item['route']) }}" class="lp-nav-link{{ request()->routeIs($item['active']) ? ' is-active' : '' }}" aria-current="{{ request()->routeIs($item['active']) ? 'page' : 'false' }}">
                {{ $item['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
        <div class="lp-nav-actions">
          @if($isAuth)
            <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-primary lp-btn-sm"><i class="ri-dashboard-line me-1"></i>Dashboard</a>
          @else
            <a href="{{ $loginUrl }}" class="lp-btn lp-btn-ghost lp-btn-sm">Masuk</a>
            @if($registrationEnabled && $registerUrl)
              <a href="{{ $registerUrl }}" class="lp-btn lp-btn-primary lp-btn-sm">Daftar</a>
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>
</nav>
