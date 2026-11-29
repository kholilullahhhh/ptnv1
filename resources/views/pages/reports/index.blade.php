@extends('layouts/layoutMaster')

@section('title', 'Laporan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Dashboard /</span> Laporan Ringkasan</h4>
    <div class="d-flex gap-2">
      <a href="{{ route('reports.export.excel') }}" class="btn btn-label-success"><i class="ri-file-excel-2-line me-1"></i>Excel</a>
      <a href="{{ route('reports.export.pdf') }}" class="btn btn-label-danger"><i class="ri-file-pdf-line me-1"></i>PDF</a>
    </div>
  </div>

  <div class="row g-4 mb-4">
    @php
      $cards = [
        ['label'=>'Lahan','value'=>$summary['lands'],'sub'=>$summary['lands_verified'].' terverifikasi','icon'=>'ri-map-pin-line','color'=>'primary'],
        ['label'=>'Lot','value'=>$summary['lots'],'sub'=>number_format($summary['lot_qty'],2).' kg','icon'=>'ri-archive-line','color'=>'info'],
        ['label'=>'Penawaran','value'=>$summary['offers'],'sub'=>$summary['offers_accepted'].' accepted','icon'=>'ri-price-tag-3-line','color'=>'warning'],
        ['label'=>'Transaksi','value'=>$summary['transactions'],'sub'=>number_format($summary['transaction_value'],2),'icon'=>'ri-bill-line','color'=>'success'],
        ['label'=>'Kontrak','value'=>$summary['contracts'],'sub'=>$summary['contracts_active'].' aktif','icon'=>'ri-file-text-line','color'=>'dark'],
        ['label'=>'Pembayaran','value'=>$summary['payments'],'sub'=>number_format($summary['payments_confirmed'],2).' confirmed','icon'=>'ri-bank-card-line','color'=>'danger'],
      ];
    @endphp
    @foreach($cards as $c)
      <div class="col-sm-6 col-xl-4">
        <div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between">
          <div><p class="mb-1 text-muted">{{ $c['label'] }}</p><h4 class="mb-1">{{ $c['value'] }}</h4><small class="text-muted">{{ $c['sub'] }}</small></div>
          <div class="avatar"><span class="avatar-initial rounded bg-label-{{ $c['color'] }}"><i class="{{ $c['icon'] }} ri-24px"></i></span></div>
        </div></div></div>
      </div>
    @endforeach
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card h-100">
        <div class="card-header"><h5 class="mb-0">Transaksi Terbaru</h5></div>
        <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Kode</th><th>Penjual</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead><tbody>
          @forelse($transactions as $t)
            <tr><td>{{ $t->code }}</td><td>{{ $t->seller->name ?? '-' }}</td><td>{{ $t->buyer->name ?? '-' }}</td><td>{{ number_format((float)$t->total_amount,2) }} {{ $t->currency }}</td><td>{{ $t->status }}</td></tr>
          @empty<tr><td colspan="5" class="text-center text-muted py-3">Belum ada data.</td></tr>@endforelse
        </tbody></table></div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card h-100">
        <div class="card-header"><h5 class="mb-0">Pembayaran Terbaru</h5></div>
        <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Kode</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
          @forelse($payments as $p)
            <tr><td>{{ $p->code }}</td><td>{{ number_format((float)$p->amount,2) }} {{ $p->currency }}</td><td>{{ $p->status }}</td></tr>
          @empty<tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>@endforelse
        </tbody></table></div>
      </div>
    </div>
  </div>
</div>
@endsection
