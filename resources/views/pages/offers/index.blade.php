@extends('layouts/layoutMaster')
@section('title', 'Penawaran')
@section('content')
@php $uid=auth()->id(); $role=auth()->user()->role->slug??''; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan /</span> Penawaran</h4>
    <a href="{{ route('offers.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Buat Penawaran</a></div>
  <div class="alert alert-info"><i class="ri-information-line me-1"></i>Penawaran <strong>tidak mengubah stok</strong>. Stok berubah hanya saat penawaran diterima (handover sah).</div>
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('offers.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari kode, status, lot, atau pihak..."
            value="{{ request('search') }}" aria-label="Cari penawaran">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('offers.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Kode</th><th>Arah</th><th>Lot</th><th>Dari</th><th>Ke</th><th>Qty</th><th>Total</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>@forelse($offers as $o)
          @php $s=['draft'=>'secondary','pending'=>'warning','accepted'=>'success','rejected'=>'danger','expired'=>'secondary','cancelled'=>'secondary']; @endphp
          <tr>
            <td><a href="{{ route('offers.show',$o->id) }}" class="fw-bold">{{ $o->code }}</a></td>
            <td>{{ $o->direction }}</td><td>{{ $o->lot->code ?? '-' }}</td>
            <td>{{ $o->offerer->name ?? '-' }}</td><td>{{ $o->receiver->name ?? '-' }}</td>
            <td>{{ number_format((float)$o->quantity_kg,2) }}</td><td>{{ number_format((float)$o->total_amount,2) }} {{ $o->currency }}</td>
            <td><span class="badge bg-label-{{ $s[$o->status] ?? 'secondary' }}">{{ $o->status }}</span></td>
            <td class="text-center"><div class="d-flex justify-content-center gap-1">
              <a href="{{ route('offers.show',$o->id) }}" class="btn btn-sm btn-outline-info"><i class="ri-eye-line"></i></a>
              @if($o->status==='pending' && ($o->receiver_id===$uid || in_array($role,['super-admin','admin'])))
                <form action="{{ route('offers.accept',$o->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success" onclick="return confirm('Terima penawaran? Stok akan dipindahkan.')">Terima</button></form>
                <form action="{{ route('offers.reject',$o->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak penawaran?')">Tolak</button></form>
              @endif
              @if(in_array($o->status,['draft','pending']) && ($o->offerer_id===$uid || in_array($role,['super-admin','admin'])))
                <form action="{{ route('offers.cancel',$o->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-secondary">Batal</button></form>
              @endif
            </div></td>
          </tr>
        @empty<tr><td colspan="9" class="text-center py-4 text-muted">Belum ada penawaran.</td></tr>@endforelse
        </tbody></table></div>
      {{ $offers->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
