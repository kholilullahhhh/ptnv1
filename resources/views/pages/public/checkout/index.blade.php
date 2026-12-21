@extends('layouts.public')

@section('title', 'Checkout — COFTRACE')
@section('meta_description', 'Checkout produk kopi Robusta COFTRACE dengan pembayaran aman melalui Midtrans.')
@section('og_title', 'Checkout — COFTRACE')
@section('og_description', 'Selesaikan pesanan kopi Robusta Anda dengan pembayaran Midtrans.')
@section('og_image', asset('images/landing/hero-slide-warehouse.jpg'))
@section('og_type', 'website')

@section('content')
  @php
    $midtrans = app(\App\Services\Catalog\MidtransService::class);
  @endphp
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Checkout',
      'eyebrowIcon' => 'ri-secure-payment-line',
      'eyebrowStyle' => 'light',
      'title' => 'Lengkapi data pengiriman.',
      'lead' => 'Isi data penerima, lalu lanjutkan pembayaran melalui Midtrans Snap yang aman.',
      'image' => asset('images/landing/supply-chain-warehouse.jpg'),
      'imageAlt' => 'Gudang dan logistik kopi',
      'meta' => [
          ['label' => 'Total', 'value' => 'Rp ' . number_format($subtotal, 0, ',', '.')],
          ['label' => 'Pembayaran', 'value' => $midtrans->isConfigured() ? 'Midtrans Snap' : ($midtrans->isSimulation() ? 'Simulasi lokal' : 'Belum tersedia')],
      ],
  ])

  <section class="lp-section">
    <div class="container">
      @if (! $midtrans->isConfigured() && $midtrans->isSimulation())
        <div class="lp-note mb-4">
          <strong>Mode simulasi pembayaran:</strong> Server Key Midtrans belum diisi, sehingga setelah checkout Anda akan
          diarahkan ke halaman simulasi lokal untuk menandai pesanan lunas atau membatalkan pesanan. Mode ini tidak aktif di
          produksi.
        </div>
      @endif

      <div class="row g-5">
        <div class="col-lg-7">
          <form action="{{ route('public.checkout.store') }}" method="POST" class="lp-form-card">
            @csrf
            <h2 class="lp-form-title"><i class="ri-user-location-line" aria-hidden="true"></i> Data Penerima &amp; Pengiriman</h2>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="customer_name">Nama lengkap <span>*</span></label>
                  <input id="customer_name" type="text" name="customer_name" class="lp-input @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" required maxlength="150" autocomplete="name">
                  @error('customer_name')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="customer_email">Email <span>*</span></label>
                  <input id="customer_email" type="email" name="customer_email" class="lp-input @error('customer_email') is-invalid @enderror" value="{{ old('customer_email') }}" required maxlength="150" autocomplete="email">
                  @error('customer_email')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="customer_phone">No. telepon / WhatsApp <span>*</span></label>
                  <input id="customer_phone" type="text" name="customer_phone" class="lp-input @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone') }}" required maxlength="40" autocomplete="tel">
                  @error('customer_phone')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="postal_code">Kode pos</label>
                  <input id="postal_code" type="text" name="postal_code" class="lp-input @error('postal_code') is-invalid @enderror" value="{{ old('postal_code') }}" maxlength="20" autocomplete="postal-code">
                  @error('postal_code')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-12">
                <div class="lp-field">
                  <label class="lp-form-label" for="shipping_address">Alamat pengiriman <span>*</span></label>
                  <textarea id="shipping_address" name="shipping_address" rows="3" class="lp-input @error('shipping_address') is-invalid @enderror" required maxlength="500" autocomplete="street-address">{{ old('shipping_address') }}</textarea>
                  @error('shipping_address')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="city">Kota / Kabupaten</label>
                  <input id="city" type="text" name="city" class="lp-input @error('city') is-invalid @enderror" value="{{ old('city') }}" maxlength="100" autocomplete="address-level2">
                  @error('city')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="lp-field">
                  <label class="lp-form-label" for="province">Provinsi</label>
                  <input id="province" type="text" name="province" class="lp-input @error('province') is-invalid @enderror" value="{{ old('province') }}" maxlength="100" autocomplete="address-level1">
                  @error('province')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
              <div class="col-12">
                <div class="lp-field">
                  <label class="lp-form-label" for="notes">Catatan pesanan <span class="lp-optional">(opsional)</span></label>
                  <textarea id="notes" name="notes" rows="2" class="lp-input @error('notes') is-invalid @enderror" maxlength="1000" placeholder="Contoh: preferensi kurir, jam pengiriman, atau catatan lain">{{ old('notes') }}</textarea>
                  @error('notes')<small class="lp-field-error">{{ $message }}</small>@enderror
                </div>
              </div>
            </div>

            <div class="lp-form-actions">
              <button type="submit" class="lp-btn lp-btn-primary">
                <i class="ri-secure-payment-line" aria-hidden="true"></i> Lanjut ke Pembayaran
              </button>
              <a href="{{ route('public.cart.index') }}" class="lp-btn lp-btn-outline">
                <i class="ri-arrow-left-line" aria-hidden="true"></i> Kembali ke Keranjang
              </a>
            </div>
            <p class="lp-form-note">Dengan melanjutkan, Anda akan diarahkan ke halaman pembayaran Midtrans Snap. Stok produk dikunci sementara selama 24 jam sampai pembayaran selesai atau kedaluwarsa.</p>
          </form>
        </div>

        <div class="col-lg-5">
          <div class="lp-cart-summary">
            <h2 class="lp-cart-summary-title">Ringkasan Pesanan</h2>
            <ul class="lp-order-items-list">
              @foreach ($items as $item)
                <li>
                  <span>{{ $item['product']->name }} <small>&times; {{ $item['quantity'] }} {{ $item['product']->unit }}</small></span>
                  <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                </li>
              @endforeach
            </ul>
            <div class="lp-cart-summary-row"><span>Subtotal</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
            <div class="lp-cart-summary-row"><span>Ongkos kirim</span><strong>Dikonfirmasi admin</strong></div>
            <div class="lp-cart-summary-row is-total"><span>Total</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
            <p class="lp-cart-summary-note"><i class="ri-lock-2-line" aria-hidden="true"></i> Transaksi diproses aman oleh Midtrans.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
