@extends('layouts.public')

@section('title', 'Pesanan ' . $order->code . ' — COFTRACE')
@section('meta_description', 'Status dan ringkasan pesanan COFTRACE.')
@section('og_title', 'Pesanan ' . $order->code . ' — COFTRACE')
@section('og_description', 'Pantau status pembayaran dan pengiriman pesanan COFTRACE Anda.')
@section('og_image', asset('images/landing/hero-slide-warehouse.jpg'))
@section('og_type', 'website')

@section('content')
  @include('pages.public.partials.page-hero', [
      'eyebrow' => 'Detail Pesanan',
      'eyebrowIcon' => 'ri-file-list-3-line',
      'eyebrowStyle' => 'light',
      'title' => 'Pesanan ' . $order->code,
      'lead' => 'Pantau status pembayaran dan pengiriman pesanan Anda di sini.',
      'image' => asset('images/landing/hero-slide-warehouse.jpg'),
      'imageAlt' => 'Gudang kopi COFTRACE',
      'meta' => [
          ['label' => 'Status', 'value' => $order->status_label],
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
