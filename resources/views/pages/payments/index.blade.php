@extends('layouts/layoutMaster')
@section('title','Pembayaran')
@section('content')
@php $uid=auth()->id(); $role=auth()->user()->role->slug??''; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan /</span> Pembayaran</h4><a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Catat Pembayaran</a></div>
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('payments.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari kode, metode, status, atau pihak..."
            value="{{ request('search') }}" aria-label="Cari pembayaran">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive"><table class="table table-hover"><thead><tr><th>Kode</th><th>Kontrak/Tx</th><th>Payer</th><th>Payee</th><th>Jumlah</th><th>Metode</th><th>Status</th><th class="text-center">Aksi</th></tr></thead><tbody>
        @forelse($payments as $p)
          <tr>
            <td class="fw-bold">{{ $p->code }}</td><td>{{ $p->contract->code ?? $p->transaction->code ?? '-' }}</td>
            <td>{{ $p->payer->name ?? '-' }}</td><td>{{ $p->payee->name ?? '-' }}</td>
            <td>{{ number_format((float)$p->amount,2) }} {{ $p->currency }}</td><td>{{ $p->method }}</td>
            <td><span class="badge bg-label-{{ $p->status==='confirmed'?'success':($p->status==='rejected'?'danger':'warning') }}">{{ $p->status }}</span></td>
            <td class="text-center">@if($p->status==='pending' && ($p->payee_id===$uid || in_array($role,['super-admin','admin'])))
              <form action="{{ route('payments.confirm',$p->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success">Konfirmasi</button></form>
              <form action="{{ route('payments.reject',$p->id) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger">Tolak</button></form>
            @endif</td>
          </tr>
        @empty<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada pembayaran.</td></tr>@endforelse
      </tbody></table></div>
      {{ $payments->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
