@extends('layouts/layoutMaster')
@section('title','Transaksi')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Perdagangan /</span> Transaksi</h4>
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('transactions.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari kode, tipe, status, penjual, atau pembeli..."
            value="{{ request('search') }}" aria-label="Cari transaksi">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Tipe</th><th>Penjual</th><th>Pembeli</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>@forelse($transactions as $t)
          <tr><td class="fw-bold">{{ $t->code }}</td><td>{{ $t->transacted_at?->format('d M Y H:i') }}</td><td>{{ $t->type }}</td><td>{{ $t->seller->name ?? '-' }}</td><td>{{ $t->buyer->name ?? '-' }}</td><td>{{ number_format((float)$t->total_amount,2) }} {{ $t->currency }}</td><td><span class="badge bg-label-primary">{{ $t->status }}</span></td><td><a href="{{ route('transactions.show',$t->id) }}" class="btn btn-sm btn-outline-info"><i class="ri-eye-line"></i></a></td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi.</td></tr>@endforelse
        </tbody></table></div>
      {{ $transactions->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
