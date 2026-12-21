<article class="lp-product-card">
  <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-product-media" aria-label="Lihat detail {{ $product->name }}">
    @if ($product->image_url)
      <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
    @else
      <span class="lp-product-placeholder"><i class="ri-image-line"></i></span>
    @endif
    @if ($product->category)
      <span class="lp-product-tag">{{ $product->category }}</span>
    @endif
  </a>
  <div class="lp-product-body">
    <div class="lp-product-origin">{{ $product->origin ?: 'Origin Indonesia' }}</div>
    <h3 class="lp-product-title">
      <a href="{{ route('public.catalog.show', $product->slug) }}">{{ $product->name }}</a>
    </h3>
    <p class="lp-product-desc">{{ \Illuminate\Support\Str::limit($product->description, 96) }}</p>
    @if ($product->lot || $product->processing || $product->cooperativeIntake)
      <div class="lp-product-chain small text-muted mb-2">
        <i class="ri-git-merge-line" aria-hidden="true"></i>
        Rantai: Lahan → Petani → Kelompok → Prosesor → Koperasi
      </div>
    @endif
    <div class="lp-product-foot">
      <div class="lp-product-price-wrap">
        <span class="lp-product-price">{{ $product->formatted_price }}</span>
        <span class="lp-product-unit">/ {{ $product->unit }}</span>
      </div>
      <span class="lp-product-stock {{ $product->quantity > 0 ? 'is-available' : 'is-empty' }}">
        {{ $product->quantity > 0 ? 'Tersedia' : 'Stok Habis' }}
      </span>
    </div>
    <div class="lp-product-actions">
      <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-btn lp-btn-outline lp-btn-sm">Detail</a>
      @if ($product->quantity > 0)
        <form action="{{ route('public.cart.add', $product) }}" method="POST" class="lp-product-add-form">
          @csrf
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="lp-btn lp-btn-primary lp-btn-sm">
            <i class="ri-shopping-bag-3-line" aria-hidden="true"></i> Tambah
          </button>
        </form>
      @else
        <button type="button" class="lp-btn lp-btn-outline lp-btn-sm" disabled>Stok Habis</button>
      @endif
    </div>
  </div>
</article>
