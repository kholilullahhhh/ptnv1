{{--
  Peta polygon lahan asal produk (read-only).
  $landMap berasal dari LandService::mapData() dan hanya dikirim bila batas lahan tersedia.
--}}
@if (! empty($landMap))
  <section class="lp-section lp-land-map-section" aria-labelledby="lpLandMapTitle">
    <div class="container">
      <header class="lp-land-map-head">
        <span class="lp-eyebrow">Asal-Usul Produk</span>
        <h2 class="lp-title" id="lpLandMapTitle">Jejak kebun asal produk ini.</h2>
        <p class="lp-lead">Lihat lokasi lahan yang menjadi sumber produksi kopi dan telusuri asal-usulnya secara transparan.</p>
        <span class="lp-land-map-rule" aria-hidden="true"></span>
      </header>

      <div class="lp-land-map-layout">
        <div class="lp-land-map-canvas">
          <div id="land-detail-map" class="lp-land-map" role="region" aria-label="Peta batas lahan {{ $landMap['name'] }}"></div>
          <div class="lp-land-map-loading" data-land-map-loading hidden>
            <span class="lp-land-map-spinner" aria-hidden="true"></span>
            <span>Memuat peta…</span>
          </div>
          <div class="lp-land-map-fallback" data-land-map-fallback hidden>
            <i class="ri-map-2-line" aria-hidden="true"></i>
            <p>Peta tidak dapat dimuat saat ini. Batas lahan tersimpan dengan {{ number_format($landMap['point_count'], 0, ',', '.') }} titik koordinat.</p>
          </div>
        </div>

        <aside class="lp-land-map-info" data-land-highlight aria-label="Informasi lahan asal produk">
          <div class="lp-land-map-info-head">
            <span class="lp-land-map-info-label">Informasi Lahan</span>
            <span class="lp-land-map-status">
              <span class="lp-land-map-dot" style="--land-color: {{ $landMap['color'] }}" aria-hidden="true"></span>
              {{ $landMap['status_label'] }}
            </span>
          </div>

          <dl>
            <div><dt>Nama lahan</dt><dd>{{ $landMap['name'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Kode lahan</dt><dd>{{ $landMap['code'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Pemilik</dt><dd>{{ $landMap['owner'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Varietas</dt><dd>{{ $landMap['variety'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Luas lahan</dt><dd>{{ number_format((float) $landMap['area_hectare'], 4, ',', '.') }} ha</dd></div>
            <div><dt>Lokasi</dt><dd>{{ $landMap['address'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Ketinggian</dt><dd>{{ $landMap['altitude'] ?: 'Informasi belum tersedia' }}</dd></div>
            <div><dt>Status verifikasi</dt><dd>{{ $landMap['status_label'] }}</dd></div>
          </dl>

          <p class="lp-land-map-note">
            <i class="ri-shield-check-line" aria-hidden="true"></i>
            Batas lahan diverifikasi oleh tim COFTRACE bersama kelompok tani.
          </p>
        </aside>
      </div>
    </div>
  </section>

  <script type="application/json" id="land-map-data">@json($landMap)</script>
  @vite(['resources/assets/js/public-land-map.js'])
@endif
