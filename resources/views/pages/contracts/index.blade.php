@extends('layouts/layoutMaster')
@section('title','Kontrak')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan /</span> Kontrak</h4><a href="{{ route('contracts.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Buat Kontrak</a></div>
  <div class="card"><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Kode</th><th>Pembeli</th><th>Penjual</th><th>Komoditas</th><th>Qty</th><th>Nilai</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($contracts as $c)
      <tr><td class="fw-bold">{{ $c->code }}</td><td>{{ $c->buyer->name ?? '-' }}</td><td>{{ $c->seller->name ?? '-' }}</td><td>{{ $c->commodity->name ?? '-' }}</td><td>{{ number_format((float)$c->quantity_kg,2) }}</td><td>{{ number_format((float)$c->total_value,2) }} {{ $c->currency }}</td><td><span class="badge bg-label-primary">{{ $c->status }}</span></td><td><div class="d-flex gap-1"><a href="{{ route('contracts.show',$c->id) }}" class="btn btn-sm btn-outline-info"><i class="ri-eye-line"></i></a><a href="{{ route('contracts.edit',$c->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a></div></td></tr>
    @empty<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada kontrak.</td></tr>@endforelse
  </tbody></table></div></div>
</div>
@endsection
