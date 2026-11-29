@extends('layouts/layoutMaster')
@section('title','Detail Transaksi')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('transactions.index') }}">Transaksi</a> /</span> {{ $tx->code }}</h4><a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">Kembali</a></div>
  <div class="card mb-4"><div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $tx->code }}</dd>
    <dt class="col-sm-3">Penjual</dt><dd class="col-sm-9">{{ $tx->seller->name ?? '-' }}</dd>
    <dt class="col-sm-3">Pembeli</dt><dd class="col-sm-9">{{ $tx->buyer->name ?? '-' }}</dd>
    <dt class="col-sm-3">Total</dt><dd class="col-sm-9">{{ number_format((float)$tx->total_amount,2) }} {{ $tx->currency }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge bg-label-primary">{{ $tx->status }}</span></dd>
  </dl></div></div>
  <div class="card"><div class="card-header"><h5 class="mb-0">Item</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Lot</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>
    @foreach($tx->items as $it)<tr><td>{{ $it->lot->code ?? '-' }}</td><td>{{ number_format((float)$it->quantity_kg,2) }}</td><td>{{ number_format((float)$it->unit_price,2) }}</td><td>{{ number_format((float)$it->subtotal,2) }}</td></tr>@endforeach
  </tbody></table></div></div>
</div>
@endsection
