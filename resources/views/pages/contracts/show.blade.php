@extends('layouts/layoutMaster')
@section('title','Detail Kontrak')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('contracts.index') }}">Kontrak</a> /</span> {{ $contract->code }}</h4><a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary">Kembali</a></div>
  <div class="card mb-4"><div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $contract->code }}</dd>
    <dt class="col-sm-3">Pembeli</dt><dd class="col-sm-9">{{ $contract->buyer->name ?? '-' }}</dd>
    <dt class="col-sm-3">Penjual</dt><dd class="col-sm-9">{{ $contract->seller->name ?? '-' }}</dd>
    <dt class="col-sm-3">Komoditas</dt><dd class="col-sm-9">{{ $contract->commodity->name ?? '-' }}</dd>
    <dt class="col-sm-3">Qty / Nilai</dt><dd class="col-sm-9">{{ number_format((float)$contract->quantity_kg,2) }} kg / {{ number_format((float)$contract->total_value,2) }} {{ $contract->currency }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge bg-label-primary">{{ $contract->status }}</span></dd>
  </dl></div></div>
  <div class="card"><div class="card-header"><h5 class="mb-0">Pembayaran</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Kode</th><th>Jumlah</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
    @forelse($contract->payments as $p)<tr><td>{{ $p->code }}</td><td>{{ number_format((float)$p->amount,2) }} {{ $p->currency }}</td><td>{{ $p->status }}</td><td>{{ $p->paid_at?->format('d M Y') }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-3">Belum ada pembayaran.</td></tr>@endforelse
  </tbody></table></div></div>
</div>
@endsection
