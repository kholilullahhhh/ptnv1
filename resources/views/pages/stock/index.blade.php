@extends('layouts/layoutMaster')
@section('title','Pergerakan Stok')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Perdagangan /</span> Pergerakan Stok</h4>
  <div class="alert alert-info"><i class="ri-information-line me-1"></i>Stok hanya berubah melalui pergerakan sah (handover/accept offer). Tidak ada perubahan manual.</div>
  <div class="card"><div class="table-responsive"><table class="table table-sm">
    <thead><tr><th>Waktu</th><th>Lot</th><th>Tipe</th><th>Qty</th><th>Before</th><th>After</th><th>Dari</th><th>Ke</th><th>Ref</th></tr></thead>
    <tbody>@forelse($movements as $m)
      <tr><td>{{ $m->created_at?->format('d M Y H:i') }}</td><td>{{ $m->lot->code ?? '-' }}</td><td><span class="badge bg-label-secondary">{{ $m->movement_type }}</span></td><td>{{ number_format((float)$m->quantity_kg,2) }}</td><td>{{ number_format((float)$m->before_qty,2) }}</td><td>{{ number_format((float)$m->after_qty,2) }}</td><td>{{ $m->fromOwner->name ?? '-' }}</td><td>{{ $m->toOwner->name ?? '-' }}</td><td>{{ class_basename($m->reference_type ?? '') }}#{{ $m->reference_id }}</td></tr>
    @empty<tr><td colspan="9" class="text-center py-4 text-muted">Belum ada pergerakan stok.</td></tr>@endforelse
    </tbody></table></div></div>
</div>
@endsection
