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
          ['label' => 'Lahan', 'icon' => 'ri-map-pin-line', 'tip' => 'Asal kebun kopi: batas lahan, luas terhitung, dan status verifikasinya.'],
          ['label' => 'Petani', 'icon' => 'ri-user-line', 'tip' => 'Pemilik lahan dan pencatat panen yang terhubung dengan kelompok tani.'],
          ['label' => 'Kelompok', 'icon' => 'ri-team-line', 'tip' => 'Wadah petani untuk mencatat pasokan dan menyiapkan penawaran.'],
          ['label' =>   'Prosesor', 'icon' => 'ri-flask-line', 'tip' => 'Mengolah Fine Robusta / Robusta 6.1, melakukan QC, dan menyimpan hasil olahan.'],
          ['label' => 'Koperasi', 'icon' => 'ri-store-3-line', 'tip' => 'Menerima hasil olahan ke gudang, mengelola stok, dan administrasi transaksi.'],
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
  @php
    // Logo resmi disimpan lokal di public/images/payment/ agar tidak hotlink.
    $paymentGroups = [
        [
            'title' => 'E-wallet & QR',
            'icon' => 'ri-qr-code-line',
            'note' => 'Tergantung aktivasi/kelayakan akun Midtrans.',
            'methods' => [
                ['name' => 'GoPay', 'logo' => 'ewallet/gopay.svg'],
                ['name' => 'QRIS', 'logo' => 'ewallet/qris.svg'],
                ['name' => 'ShopeePay', 'logo' => 'ewallet/shopeepay.svg'],
                ['name' => 'DANA', 'logo' => 'ewallet/dana.png'],
                ['name' => 'OVO', 'logo' => 'ewallet/ovo.svg'],
                ['name' => 'Google Pay', 'logo' => 'ewallet/google-pay.svg'],
            ],
        ],
        [
            'title' => 'Bank Transfer & Virtual Account',
            'icon' => 'ri-bank-line',
            'note' => 'Virtual account dan bill payment sesuai bank penerbit.',
            'methods' => [
                ['name' => 'BCA', 'logo' => 'banks/bca.svg'],
                ['name' => 'BNI', 'logo' => 'banks/bni.svg'],
                ['name' => 'BRI (BRIVA)', 'logo' => 'banks/bri.svg'],
                ['name' => 'Mandiri', 'logo' => 'banks/mandiri.svg'],
                ['name' => 'Permata', 'logo' => 'banks/permata.svg'],
                ['name' => 'CIMB Niaga', 'logo' => 'banks/cimb-niaga.svg'],
                ['name' => 'Danamon', 'logo' => 'banks/danamon.svg'],
                ['name' => 'BSI', 'logo' => 'banks/bsi.svg'],
                ['name' => 'SeaBank', 'logo' => 'banks/seabank.svg'],
                ['name' => 'Bank Saqu', 'logo' => 'banks/bank-saqu.svg'],
            ],
        ],
        [
            'title' => 'Kartu Kredit & Debit',
            'icon' => 'ri-bank-card-line',
            'note' => 'Cicilan atau tokenisasi mengikuti ketentuan penerbit.',
            'methods' => [
                ['name' => 'Visa', 'logo' => 'cards/visa.svg'],
                ['name' => 'Mastercard', 'logo' => 'cards/mastercard.svg'],
                ['name' => 'JCB', 'logo' => 'cards/jcb.svg'],
                ['name' => 'American Express', 'logo' => 'cards/american-express.svg'],
                ['name' => 'UnionPay', 'logo' => 'cards/unionpay.svg'],
            ],
        ],
    ];
  @endphp

  <section class="lp-section lp-payment-section" aria-labelledby="lpPaymentTitle">
    <div class="container">
      <div class="lp-section-head center">
        <span class="lp-eyebrow">Pembayaran</span>
        <h2 class="lp-title" id="lpPaymentTitle">Bayar dengan metode yang Anda kenal.</h2>
        <p class="lp-lead">Pembayaran diproses aman oleh Midtrans. Metode yang tampil saat pembayaran mengikuti pengaturan dan kelayakan akun Midtrans Anda.</p>
      </div>
      <div class="row g-4">
        @foreach ($paymentGroups as $group)
          <div class="col-lg-4">
            <div class="lp-payment-card">
              <div class="lp-payment-head">
                <span class="lp-payment-icon"><i class="{{ $group['icon'] }}" aria-hidden="true"></i></span>
                <h3>{{ $group['title'] }}</h3>
              </div>
              <ul class="lp-payment-list">
                @foreach ($group['methods'] as $method)
                  <li class="lp-payment-method">
                    <span class="lp-payment-logo">
                      <img src="{{ asset('images/payment/' . $method['logo']) }}" alt="{{ $method['name'] }}" loading="lazy" decoding="async">
                    </span>
                  </li>
                @endforeach
              </ul>
              <p class="lp-payment-note">{{ $group['note'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
      <p class="lp-note mt-4 mb-0"><strong>Catatan:</strong> Ketersediaan metode pembayaran dapat berbeda tergantung akun Midtrans, bank, dan jenis transaksi.</p>
    </div>
  </section>
@endsection
