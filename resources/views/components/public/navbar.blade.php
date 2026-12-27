@php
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
          @php
            $cartCount = app(\App\Services\Catalog\CartService::class)->count();
          @endphp
          <a href="{{ route('public.cart.index') }}" class="lp-nav-cart{{ request()->routeIs('public.cart.*', 'public.checkout.*') ? ' is-active' : '' }}" aria-label="Keranjang belanja, {{ $cartCount }} item">
            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
            <span class="lp-nav-cart-label">Keranjang</span>
            @if($cartCount > 0)
              <span class="lp-nav-cart-count">{{ $cartCount }}</span>
            @endif
          </a>
        </div>
      </div>
    </div>
  </div>
</nav>
