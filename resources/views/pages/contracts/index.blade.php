@extends('layouts/layoutMaster')
@section('title','Kontrak')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan /</span> Kontrak</h4><a href="{{ route('contracts.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Buat Kontrak</a></div>
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('contracts.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari kode, status, pembeli, penjual, atau komoditas..."
            value="{{ request('search') }}" aria-label="Cari kontrak">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Kode</th><th>Pembeli</th><th>Penjual</th><th>Komoditas</th><th>Qty</th><th>Nilai</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($contracts as $c)
          <tr><td class="fw-bold">{{ $c->code }}</td><td>{{ $c->buyer->name ?? '-' }}</td><td>{{ $c->seller->name ?? '-' }}</td><td>{{ $c->commodity->name ?? '-' }}</td><td>{{ number_format((float)$c->quantity_kg,2) }}</td><td>{{ number_format((float)$c->total_value,2) }} {{ $c->currency }}</td><td><span class="badge bg-label-primary">{{ $c->status }}</span></td><td><div class="d-flex gap-1"><a href="{{ route('contracts.show',$c->id) }}" class="btn btn-sm btn-outline-info"><i class="ri-eye-line"></i></a><a href="{{ route('contracts.edit',$c->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a></div></td></tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada kontrak.</td></tr>@endforelse
      </tbody></table></div>
      {{ $contracts->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
