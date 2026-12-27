@extends('layouts.public')

@section('title', 'Simulasi Pembayaran ' . $order->code . ' — COFTRACE')
@section('meta_description', 'Halaman simulasi pembayaran untuk pengembangan lokal.')
@section('og_title', 'Simulasi Pembayaran — COFTRACE')
@section('og_description', 'Mode simulasi pembayaran lokal COFTRACE.')
@section('og_image', asset('images/landing/hero-slide-warehouse.jpg'))
@section('og_type', 'website')

@section('content')
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Mode Simulasi',
      'eyebrowIcon' => 'ri-flask-line',
      'eyebrowStyle' => 'light',
      'title' => 'Simulasi pembayaran pesanan.',
      'lead' => 'Server Key Midtrans belum diisi. Gunakan tombol di bawah untuk menguji alur pembayaran berhasil atau pembatalan.',
      'image' => asset('images/landing/hero-slide-warehouse.jpg'),
      'imageAlt' => 'Gudang kopi COFTRACE',
      'meta' => [
          ['label' => 'Kode', 'value' => $order->code],
          ['label' => 'Total', 'value' => $order->formatted_total],
      ],
  ])

  <section class="lp-section">
    <div class="container">
      <div class="lp-alert is-error mb-4" role="status">
        <i class="ri-flask-line" aria-hidden="true"></i>
        <span>Mode simulasi lokal — bukan transaksi Midtrans sungguhan. Isi Midtrans Server Key di Pengaturan Website untuk memakai pembayaran nyata.</span>
      </div>

      @include('pages.public.checkout._order-details', ['order' => $order])

      @if ($order->is_awaiting_payment)
        <div class="lp-simulation-actions mt-4">
          <form action="{{ route('public.checkout.simulate.pay', ['order' => $order->code, 'token' => $order->access_token]) }}" method="POST">
            @csrf
            <button type="submit" class="lp-btn lp-btn-primary">
              <i class="ri-check-double-line" aria-hidden="true"></i> Tandai Sudah Dibayar
            </button>
          </form>
          <form action="{{ route('public.checkout.simulate.cancel', ['order' => $order->code, 'token' => $order->access_token]) }}" method="POST">
            @csrf
            <button type="submit" class="lp-btn lp-btn-outline">
              <i class="ri-close-circle-line" aria-hidden="true"></i> Batalkan Pesanan
            </button>
          </form>
        </div>
      @endif
    </div>
  </section>
@endsection
