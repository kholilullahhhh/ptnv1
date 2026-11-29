@extends('layouts/layoutMaster')
@section('title', 'Detail Penawaran')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('offers.index') }}">Penawaran</a> /</span> {{ $offer->code }}</h4><a href="{{ route('offers.index') }}" class="btn btn-outline-secondary">Kembali</a></div>
  <div class="card"><div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-4">Kode</dt><dd class="col-sm-8">{{ $offer->code }}</dd>
    <dt class="col-sm-4">Arah</dt><dd class="col-sm-8">{{ $offer->direction }}</dd>
    <dt class="col-sm-4">Dari</dt><dd class="col-sm-8">{{ $offer->offerer->name ?? '-' }}</dd>
    <dt class="col-sm-4">Ke</dt><dd class="col-sm-8">{{ $offer->receiver->name ?? '-' }}</dd>
    <dt class="col-sm-4">Lot</dt><dd class="col-sm-8">{{ $offer->lot->code ?? '-' }}</dd>
    <dt class="col-sm-4">Qty</dt><dd class="col-sm-8">{{ number_format((float)$offer->quantity_kg,2) }} kg</dd>
    <dt class="col-sm-4">Harga/kg</dt><dd class="col-sm-8">{{ number_format((float)$offer->unit_price,2) }} {{ $offer->currency }}</dd>
    <dt class="col-sm-4">Total</dt><dd class="col-sm-8">{{ number_format((float)$offer->total_amount,2) }} {{ $offer->currency }}</dd>
    <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><span class="badge bg-label-primary">{{ $offer->status }}</span></dd>
    <dt class="col-sm-4">Transaksi</dt><dd class="col-sm-8">{{ $offer->transaction->code ?? '-' }}</dd>
    <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8">{{ $offer->notes ?? '-' }}</dd>
  </dl></div></div>
</div>
@endsection
