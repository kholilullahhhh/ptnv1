@extends('layouts.public')

@section('title', 'Status Pesanan ' . $order->code . ' — COFTRACE')
@section('meta_description', 'Status pembayaran dan ringkasan pesanan COFTRACE.')
@section('og_title', 'Status Pesanan ' . $order->code . ' — COFTRACE')
@section('og_description', 'Ringkasan dan status pembayaran pesanan Anda di COFTRACE.')
@section('og_image', asset('images/landing/hero-slide-warehouse.jpg'))
@section('og_type', 'website')

@section('content')
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Status Pesanan',
      'eyebrowIcon' => 'ri-file-list-3-line',
      'eyebrowStyle' => 'light',
      'title' => $order->is_paid ? 'Pembayaran berhasil.' : ($order->is_awaiting_payment ? 'Menunggu pembayaran.' : 'Pesanan tidak aktif.'),
      'lead' => 'Simpan tautan halaman ini untuk memantau status pesanan ' . $order->code . '.',
      'image' => asset('images/landing/hero-slide-warehouse.jpg'),
      'imageAlt' => 'Gudang kopi COFTRACE',
      'meta' => [
          ['label' => 'Kode', 'value' => $order->code],
          ['label' => 'Total', 'value' => $order->formatted_total],
      ],
  ])

  <section class="lp-section">
    <div class="container">
      @include('pages.public.checkout._order-details', ['order' => $order])

      <div class="mt-4 d-flex flex-wrap gap-2">
        <a href="{{ route('public.catalog.index') }}" class="lp-btn lp-btn-outline">
          <i class="ri-store-2-line" aria-hidden="true"></i> Kembali ke Katalog
        </a>
      </div>
    </div>
  </section>

  @if ($order->is_awaiting_payment)
    <script>
      setTimeout(function () { window.location.reload(); }, 20000);
    </script>
  @endif
@endsection
