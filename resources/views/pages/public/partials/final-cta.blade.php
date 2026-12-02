<section class="lp-cta">
  <div class="lp-cta-bg" role="img" aria-label="Gudang dan logistik perdagangan kopi" style="background-image: url('{{ $image }}');"></div>
  <div class="lp-cta-overlay"></div>
  <div class="container">
    <div class="lp-cta-content">
      <span class="lp-eyebrow" style="justify-content:center;color:#d7c3b1;">{{ $eyebrow }}</span>
      <h2 class="lp-title">{{ $title }}</h2>
      <p>{{ $lead }}</p>
      <div class="lp-cta-actions">
        @if($isAuth ?? ($auth['check'] ?? auth()->check()))
          <a href="{{ $dashboardUrl }}" class="lp-btn lp-btn-light">Masuk ke Dashboard <i class="ri-arrow-right-line"></i></a>
        @else
          @if($registrationEnabled && $registerUrl)
            <a href="{{ $registerUrl }}" class="lp-btn lp-btn-light">Daftar Sekarang <i class="ri-arrow-right-line"></i></a>
          @endif
          <a href="{{ $loginUrl }}" class="lp-btn lp-btn-outline-light">Masuk ke Platform</a>
        @endif
      </div>
    </div>
  </div>
</section>
