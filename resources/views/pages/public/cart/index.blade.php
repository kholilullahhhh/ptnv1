@extends('layouts.public')

@section('title', 'Keranjang Belanja — COFTRACE')
@section('meta_description', 'Keranjang belanja produk kopi Robusta COFTRACE.')
@section('og_title', 'Keranjang Belanja — COFTRACE')
@section('og_description', 'Tinjau produk kopi Robusta pilihan Anda sebelum checkout.')
@section('og_image', asset('images/landing/hero-slide-warehouse.jpg'))
@section('og_type', 'website')

@section('content')
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Keranjang',
      'eyebrowIcon' => 'ri-shopping-bag-3-line',
      'eyebrowStyle' => 'light',
      'title' => 'Keranjang belanja Anda.',
      'lead' => 'Periksa kembali produk dan jumlahnya sebelum melanjutkan ke pembayaran.',
      'image' => asset('images/landing/hero-slide-warehouse.jpg'),
      'imageAlt' => 'Karung kopi di gudang',
      'meta' => [
          ['label' => 'Item', 'value' => count($items) . ' produk'],
          ['label' => 'Subtotal', 'value' => 'Rp ' . number_format($subtotal, 0, ',', '.')],
      ],
  ])

  <section class="lp-section">
    <div class="container">
      @if ($items === [])
        <div class="lp-empty-state">
          <i class="ri-shopping-bag-3-line"></i>
          <h3>Keranjang masih kosong</h3>
          <p>Jelajahi katalog kopi Robusta dan tambahkan produk yang Anda butuhkan.</p>
          <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-primary">
            <i class="ri-store-2-line" aria-hidden="true"></i> Buka Katalog
          </a>
        </div>
      @else
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="lp-cart-card">
              <div class="table-responsive">
                <table class="table lp-cart-table align-middle">
                  <thead>
                    <tr>
                      <th>Produk</th>
                      <th>Harga</th>
                      <th>Jumlah</th>
                      <th class="text-end">Subtotal</th>
                      <th><span class="lp-sr-only">Aksi</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($items as $item)
                      @php $product = $item['product']; @endphp
                      <tr>
                        <td>
                          <div class="lp-cart-product">
                            @if ($product->image_url)
                              <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                            @endif
                            <div>
                              <a href="{{ route('public.catalog.show', $product->slug) }}" class="lp-cart-product-name">{{ $product->name }}</a>
                              <small>{{ $product->sku ?: 'Tanpa SKU' }} &middot; {{ $product->origin ?: 'Origin Indonesia' }}</small>
                            </div>
                          </div>
                        </td>
                        <td>{{ $product->formatted_price }} <small>/ {{ $product->unit }}</small></td>
                        <td>
                          <form action="{{ route('public.cart.update', $product) }}" method="POST" class="lp-cart-qty-form">
                            @csrf
                            @method('PATCH')
                            <label class="lp-sr-only" for="qty-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                            <input id="qty-{{ $product->id }}" type="number" name="quantity" class="lp-input" value="{{ $item['quantity'] }}" min="0" max="{{ $product->quantity }}" aria-label="Jumlah">
                            <button type="submit" class="lp-btn lp-btn-outline lp-btn-sm" title="Perbarui jumlah">Perbarui</button>
                          </form>
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        <td class="text-end">
                          <form action="{{ route('public.cart.remove', $product) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="lp-cart-remove" aria-label="Hapus {{ $product->name }} dari keranjang" title="Hapus">
                              <i class="ri-delete-bin-6-line"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
              <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-outline lp-btn-sm">
                <i class="ri-arrow-left-line" aria-hidden="true"></i> Lanjut Belanja
              </a>
              <form action="{{ route('public.cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="lp-btn lp-btn-outline lp-btn-sm">Kosongkan Keranjang</button>
              </form>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="lp-cart-summary">
              <h2 class="lp-cart-summary-title">Ringkasan Pesanan</h2>
              <div class="lp-cart-summary-row"><span>Jumlah produk</span><strong>{{ count($items) }} item</strong></div>
              <div class="lp-cart-summary-row"><span>Subtotal</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
              <div class="lp-cart-summary-row"><span>Ongkos kirim</span><strong>Dikonfirmasi admin</strong></div>
              <div class="lp-cart-summary-row is-total"><span>Total</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
              <a href="{{ route('public.checkout.index') }}" class="lp-btn lp-btn-primary lp-cart-checkout-btn">
                Lanjut ke Checkout <i class="ri-arrow-right-line" aria-hidden="true"></i>
              </a>
              <p class="lp-cart-summary-note">Pembayaran aman diproses melalui Midtrans Snap.</p>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection
