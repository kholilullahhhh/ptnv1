{{--
  Cerita dari Mitra Kami (landing page).

  Sumber data:
  - Bila tersedia tabel review, kirim koleksi review yang SUDAH terverifikasi dan
    disetujui admin melalui parameter $reviews (field: name, initials, role, badge,
    organization, product, rating, quote, date). Jangan pernah mengirim review
    berstatus pending/rejected ke komponen ini.
  - Parameter $products (opsional) dipakai untuk menautkan nama produk yang diulas
    ke halaman detailnya bila produk ditemukan.
  - Selama belum ada review aktual, komponen menampilkan contoh bertanda "Simulasi"
    agar tidak diklaim sebagai testimoni pelanggan sungguhan.
--}}
@php
  $demoReviews = [
      [
          'name' => 'Andi Pratama',
          'initials' => 'AP',
          'role' => 'Roastery Partner',
          'badge' => 'Roastery',
          'organization' => null,
          'product' => 'Robusta Lampung Green Bean Grade 1',
          'rating' => 5,
          'quote' => 'Informasi asal-usul kopi sangat membantu kami dalam memahami kualitas dan konsistensi produk sebelum melakukan pembelian.',
          'date' => null,
      ],
      [
          'name' => 'Budi Santoso',
          'initials' => 'BS',
          'role' => 'Coffee Shop Partner',
          'badge' => 'Coffee Shop',
          'organization' => null,
          'product' => 'Robusta Gayo Green Bean Premium',
          'rating' => 5,
          'quote' => 'Kualitas produk dan informasi proses pengolahan memberikan kepercayaan lebih dalam memilih pasokan kopi untuk kebutuhan bisnis kami.',
          'date' => null,
      ],
      [
          'name' => 'Rahmat Hidayat',
          'initials' => 'RH',
          'role' => 'Business Buyer',
          'badge' => 'Buyer',
          'organization' => null,
          'product' => 'Robusta Bengkulu Green Bean',
          'rating' => 5,
          'quote' => 'Sistem keterlacakan produk memudahkan kami mengetahui perjalanan kopi mulai dari kebun hingga gudang koperasi.',
          'date' => null,
      ],
  ];

  $isSimulation = empty($reviews);
  $items = collect($isSimulation ? $demoReviews : $reviews)->values();
  $featured = $items->first();
  $supporting = $items->slice(1, 3)->values();
  $catalogProducts = collect($products ?? []);
  $productUrl = function (?string $name) use ($catalogProducts) {
      $match = $name ? $catalogProducts->first(fn ($p) => strcasecmp((string) $p->name, $name) === 0) : null;

      return $match ? route('public.catalog.show', $match->slug) : null;
  };
@endphp

@if ($featured)
<section class="lp-section lp-reviews-section" aria-labelledby="lpHomeReviewsTitle">
  <div class="container">
    <header class="lp-reviews-head">
      <span class="lp-eyebrow">Cerita dari Mitra Kami</span>
      <h2 class="lp-title" id="lpHomeReviewsTitle">Kepercayaan tumbuh dari setiap transaksi.</h2>
      <p class="lp-lead">Pengalaman para pembeli dan mitra menjadi bagian dari perjalanan COFTRACE dalam membangun ekosistem perdagangan kopi yang transparan, berkualitas, dan berkelanjutan.</p>
      <span class="lp-reviews-rule" aria-hidden="true"></span>
    </header>

    <div class="lp-reviews-layout">
      <article class="lp-review-featured" aria-label="Testimoni utama">
        <span class="lp-review-quotemark" aria-hidden="true">&ldquo;</span>

        <div class="lp-review-rating" aria-label="Rating {{ $featured['rating'] }} dari 5">
          <span class="lp-review-stars" aria-hidden="true">
            @for ($i = 1; $i <= 5; $i++)
              <i class="{{ $i <= $featured['rating'] ? 'ri-star-fill' : 'ri-star-line' }}"></i>
            @endfor
          </span>
          <span class="lp-review-score">{{ number_format((float) $featured['rating'], 1) }}</span>
        </div>

        <blockquote class="lp-review-quote">
          <p>{{ $featured['quote'] }}</p>
        </blockquote>

        <footer class="lp-review-author">
          <span class="lp-review-avatar" aria-hidden="true">{{ $featured['initials'] }}</span>
          <span class="lp-review-identity">
            <strong>{{ $featured['name'] }}</strong>
            <span>{{ $featured['role'] }}{{ ! empty($featured['organization']) ? ' · ' . $featured['organization'] : '' }}</span>
          </span>
        </footer>

        <div class="lp-review-featured-meta">
          <span class="lp-review-badge">{{ $featured['badge'] }}</span>
          @php $featuredUrl = $productUrl($featured['product']); @endphp
          <span class="lp-review-product">
            <i class="ri-leaf-line" aria-hidden="true"></i>
            @if ($featuredUrl)
              <a href="{{ $featuredUrl }}">{{ $featured['product'] }}</a>
            @else
              <span>{{ $featured['product'] }}</span>
            @endif
          </span>
        </div>
      </article>

      @if ($supporting->isNotEmpty())
        <div class="lp-reviews-supporting">
          @foreach ($supporting as $review)
            @php $reviewUrl = $productUrl($review['product']); @endphp
            <article class="lp-review-card">
              <span class="lp-review-card-quotemark" aria-hidden="true">&ldquo;</span>

              <div class="lp-review-rating" aria-label="Rating {{ $review['rating'] }} dari 5">
                <span class="lp-review-stars" aria-hidden="true">
                  @for ($i = 1; $i <= 5; $i++)
                    <i class="{{ $i <= $review['rating'] ? 'ri-star-fill' : 'ri-star-line' }}"></i>
                  @endfor
                </span>
                <span class="lp-review-score">{{ number_format((float) $review['rating'], 1) }}</span>
              </div>

              <blockquote class="lp-review-card-quote">
                <p>{{ $review['quote'] }}</p>
              </blockquote>

              <footer class="lp-review-card-author">
                <span class="lp-review-avatar lp-review-avatar--sm" aria-hidden="true">{{ $review['initials'] }}</span>
                <span class="lp-review-identity">
                  <strong>{{ $review['name'] }}</strong>
                  <span>{{ $review['role'] }}{{ ! empty($review['organization']) ? ' · ' . $review['organization'] : '' }}</span>
                </span>
                <span class="lp-review-badge lp-review-badge--soft">{{ $review['badge'] }}</span>
              </footer>

              <div class="lp-review-card-meta">
                <span class="lp-review-product lp-review-product--sm">
                  <i class="ri-leaf-line" aria-hidden="true"></i>
                  @if ($reviewUrl)
                    <a href="{{ $reviewUrl }}">{{ $review['product'] }}</a>
                  @else
                    <span>{{ $review['product'] }}</span>
                  @endif
                </span>
                @if (! empty($review['date']))
                  <time class="lp-review-date" datetime="{{ $review['date'] }}">{{ \Illuminate\Support\Carbon::parse($review['date'])->translatedFormat('d M Y') }}</time>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>

    <div class="lp-reviews-footer">
      <span class="lp-reviews-footer-line" aria-hidden="true"></span>
      <p>Kepercayaan dibangun melalui transparansi, kualitas, dan kemitraan.</p>
      <span class="lp-reviews-footer-line" aria-hidden="true"></span>
    </div>

    @if ($isSimulation)
      <div class="lp-reviews-note">
        <i class="ri-information-line" aria-hidden="true"></i>
        <p><strong>Simulasi.</strong> Konten testimonial saat ini merupakan data simulasi untuk pratinjau desain, bukan testimoni pelanggan aktual. Ulasan mitra akan ditampilkan setelah melalui proses verifikasi dan persetujuan admin.</p>
      </div>
    @endif
  </div>
</section>
@endif
