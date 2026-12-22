@extends('layouts.public')

@section('title', 'Katalog Produk Kopi Robusta — COFTRACE')
@section('meta_description', 'Katalog produk kopi Robusta COFTRACE: green bean, roasted, dan sampel cupping dari origin terverifikasi. Tambah ke keranjang dan bayar aman melalui Midtrans.')
@section('og_title', 'Katalog Produk Kopi Robusta — COFTRACE')
@section('og_description', 'Belanja produk kopi Robusta dari origin terverifikasi, lengkap dengan keranjang dan pembayaran via Midtrans.')
@section('og_image', asset('images/landing/quality-green-beans.jpg'))
@section('og_type', 'website')

@section('content')
  @include('pages.public.partials.page-hero', [
      'class' => 'lp-page-hero-catalog',
      'eyebrow' => 'Katalog Produk',
      'eyebrowIcon' => 'ri-store-2-line',
      'eyebrowStyle' => 'light',
      'title' => 'Kopi Robusta dari origin yang dapat ditelusuri.',
      'lead' => 'Pilih green bean, roasted bean, hingga paket sampel cupping. Setiap produk memiliki asal dan stok yang jelas, langsung dari ekosistem COFTRACE.',
      'image' => asset('images/landing/quality-green-beans.jpg'),
      'imageAlt' => 'Biji kopi hijau Robusta siap diproses',
      'journey' => [
          ['label' => 'Lahan', 'icon' => 'ri-map-pin-line'],
          ['label' => 'Petani', 'icon' => 'ri-user-line'],
          ['label' => 'Kelompok', 'icon' => 'ri-team-line'],
          ['label' => 'Prosesor', 'icon' => 'ri-flask-line'],
          ['label' => 'Koperasi', 'icon' => 'ri-store-3-line'],
      ],
      'journeyBranch' => [
          'label' => 'Distribusi / Konsumen',
          'items' => [
              ['label' => 'Roastery', 'icon' => 'ri-fire-line', 'description' => 'Pengolahan dan penyangraian biji kopi.'],
              ['label' => 'Coffee Shop', 'icon' => 'ri-cup-line', 'description' => 'Penyajian dan penjualan kopi kepada pelanggan.'],
              ['label' => 'Ekspor', 'icon' => 'ri-ship-2-line', 'description' => 'Distribusi kopi ke pasar internasional.'],
              ['label' => 'Retail', 'icon' => 'ri-shopping-bag-3-line', 'description' => 'Penjualan produk kopi kepada konsumen.'],
          ],
      ],
      'meta' => [
          ['label' => 'Produk', 'value' => $products->total() . ' tersedia'],
          ['label' => 'Pembayaran', 'value' => 'Midtrans'],
      ],
  ])

  <section class="lp-section lp-catalog-section">
    <div class="container">
      <form class="lp-catalog-toolbar" method="GET" action="{{ route('public.catalog.index') }}" role="search">
        <div class="lp-field lp-catalog-search">
          <label class="lp-sr-only" for="catalog-search">Cari produk</label>
          <i class="ri-search-line" aria-hidden="true"></i>
          <input id="catalog-search" type="search" name="search" class="lp-input" placeholder="Cari nama, origin, kategori..." value="{{ $filters['search'] ?? '' }}">
        </div>
        <div class="lp-field">
          <label class="lp-sr-only" for="catalog-category">Kategori</label>
          <select id="catalog-category" name="category" class="lp-select">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
            @endforeach
          </select>
        </div>
        <div class="lp-field">
          <label class="lp-sr-only" for="catalog-sort">Urutkan</label>
          <select id="catalog-sort" name="sort" class="lp-select">
            <option value="featured" @selected(($filters['sort'] ?? 'featured') === 'featured')>Unggulan</option>
            <option value="latest" @selected(($filters['sort'] ?? '') === 'latest')>Terbaru</option>
            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga Terendah</option>
            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga Tertinggi</option>
            <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Nama A-Z</option>
          </select>
        </div>
        <button type="submit" class="lp-btn lp-btn-primary">Terapkan</button>
        @if (filled($filters['search'] ?? null) || filled($filters['category'] ?? null))
          <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-outline">Reset</a>
        @endif
      </form>

      <div class="lp-catalog-meta">
        <span>Menampilkan <strong>{{ $products->total() }}</strong> produk</span>
        @if (filled($filters['category'] ?? null))
          <span>Kategori: <strong>{{ $filters['category'] }}</strong></span>
        @endif
      </div>

      @if ($products->isEmpty())
        <div class="lp-empty-state">
          <i class="ri-search-line"></i>
          <h3>Produk tidak ditemukan</h3>
          <p>Coba ubah kata kunci atau filter kategori, atau lihat semua produk yang tersedia.</p>
          <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-primary">Lihat Semua Produk</a>
        </div>
      @else
        <div class="row g-4">
          @foreach ($products as $product)
            <div class="col-sm-6 col-lg-4 col-xl-3">
              @include('components.public.product-card', ['product' => $product])
            </div>
          @endforeach
        </div>
        <div class="lp-pagination mt-5">
          {{ $products->links() }}
        </div>
      @endif
    </div>
  </section>
@endsection
