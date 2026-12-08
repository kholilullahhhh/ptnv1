@php
  $configData = Helper::appClasses();
  $hour = now()->format('H');
  $greeting = $hour < 11 ? 'Selamat Pagi' : ($hour < 15 ? 'Selamat Siang' : ($hour < 18 ? 'Selamat Sore' : 'Selamat Malam'));
  $periodLabels = ['7d'=>'7 Hari','30d'=>'30 Hari','90d'=>'3 Bulan','6m'=>'6 Bulan','1y'=>'1 Tahun'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Admin')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('page-style')
<style>
  .admin-dash .ad-kpi .ad-icon { width:42px;height:42px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center; }
  .admin-dash .ad-kpi .ad-value { font-size:1.45rem; font-weight:700; line-height:1.2; }
  .admin-dash .ad-kpi .ad-label { font-size:.82rem; }
  .admin-dash .ad-section-title { font-size:1rem; font-weight:600; margin-bottom:0; }
  .admin-dash .ad-muted { font-size:.78rem; }
  .admin-dash .ad-badge-status { font-size:.72rem; }
  .admin-dash .table td, .admin-dash .table th { vertical-align: middle; }
</style>
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
<div class="admin-dash">
  <div class="row g-4 mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body p-4 p-md-5">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
              <h4 class="mb-1">{{ $greeting }}, {{ auth()->user()->name }}!</h4>
              <p class="mb-2 text-muted">Ringkasan operasional ekosistem perdagangan kopi: pengguna, lahan, lot, transaksi, stok, kontrak, dan harga acuan.</p>
              <div class="small text-muted"><i class="ri-calendar-line me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="d-flex gap-2">
              <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm"><i class="ri-refresh-line me-1"></i>Refresh</a>
              <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm"><i class="ri-notification-3-line me-1"></i>Notifikasi</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if(!empty($alerts))
  <div class="row g-3 mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent"><h6 class="ad-section-title"><i class="ri-alarm-warning-line me-1 text-warning"></i>Peringatan Operasional</h6></div>
        <div class="card-body pt-0">
          <div class="row g-2">
            @foreach($alerts as $alert)
              <div class="col-md-6 col-xl-3">
                <a href="{{ $alert['route'] }}" class="alert alert-{{ $alert['type'] === 'primary' ? 'info' : $alert['type'] }} d-flex align-items-center gap-2 mb-0 py-2 text-decoration-none h-100">
                  <i class="{{ $alert['icon'] }}"></i><span class="small">{{ $alert['message'] }}</span>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
  @endif

  @php
    $kpis = [
      ['label'=>'Total Petani','value'=>$stats['farmers'],'icon'=>'ri-plant-line','route'=>route('farmers.index')],
      ['label'=>'Lahan Terdaftar','value'=>$stats['lands_total'],'icon'=>'ri-map-pin-line','route'=>route('lands.index')],
      ['label'=>'Lahan Menunggu Verifikasi','value'=>$stats['lands_pending'],'icon'=>'ri-shield-check-line','route'=>route('lands.index')],
      ['label'=>'Total Lot Kopi','value'=>$stats['lots_total'],'icon'=>'ri-archive-line','route'=>route('lots.index')],
      ['label'=>'Transaksi Perdagangan','value'=>$stats['transactions_total'],'icon'=>'ri-exchange-dollar-line','route'=>route('transactions.index')],
      ['label'=>'Stok Tersedia (kg)','value'=>number_format((float)$stats['stock_available_kg'],2,',','.'),'icon'=>'ri-stack-line','route'=>route('stock.index')],
      ['label'=>'Kontrak Aktif','value'=>$stats['contracts_active'],'icon'=>'ri-file-text-line','route'=>route('contracts.index')],
      ['label'=>'Pengguna/Organisasi','value'=>$stats['kelompok']+$stats['cooperatives']+$stats['exporters'],'icon'=>'ri-building-line','route'=>route('organizations.index')],
    ];
  @endphp
  <div class="row g-4 mb-4">
    @foreach($kpis as $kpi)
      <div class="col-sm-6 col-xl-3">
        <a href="{{ $kpi['route'] }}" class="card ad-kpi h-100 text-decoration-none">
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <span class="ad-icon bg-label-primary text-primary"><i class="{{ $kpi['icon'] }} ri-20px"></i></span>
            </div>
            <div class="ad-value text-heading">{{ $kpi['value'] }}</div>
            <div class="ad-label text-muted">{{ $kpi['label'] }}</div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-8">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h6 class="ad-section-title">Tren Transaksi Perdagangan</h6>
            <div class="ad-muted text-muted">Data aktual dari tabel transaksi</div>
          </div>
          <form method="GET" action="{{ route('dashboard') }}" class="d-flex gap-2">
            <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
              @foreach($periodLabels as $k=>$label)
                <option value="{{ $k }}" @selected($period===$k)>{{ $label }}</option>
              @endforeach
            </select>
          </form>
        </div>
        <div class="card-body"><div id="adTrendChart" style="min-height:320px;"></div>
          @if(empty($trend['labels']))
            <div class="text-center text-muted py-4">Belum ada data transaksi pada periode ini.</div>
          @endif
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent"><h6 class="ad-section-title">Status Transaksi</h6><div class="ad-muted text-muted">Distribusi status aktual</div></div>
        <div class="card-body"><div id="adStatusChart" style="min-height:320px;"></div>
          @if(empty($statusDist['labels']))
            <div class="text-center text-muted py-4">Belum ada data status transaksi.</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
          <div><h6 class="ad-section-title">Harga Acuan Global</h6><div class="ad-muted text-muted">Indikatif, bukan harga transaksi</div></div>
          <a href="{{ route('prices.index') }}" class="btn btn-sm btn-outline-primary">Kelola</a>
        </div>
        <div class="table-responsive">
          <table class="table table-sm mb-0">
            <thead><tr><th>Komoditas</th><th>Harga</th><th>Sumber</th><th>Update</th></tr></thead>
            <tbody>
              @forelse($globalPrices as $gp)
                <tr>
                  <td><div class="fw-medium">{{ $gp->commodity?->name ?? '-' }}</div><small class="text-muted">{{ $gp->variety?->name ?? 'Semua varietas' }}</small></td>
                  <td>{{ number_format((float)$gp->price,2,',','.') }} <small class="text-muted">{{ $gp->currency }}/{{ $gp->unit }}</small></td>
                  <td>{{ $gp->source ?? '-' }}</td>
                  <td><small>{{ $gp->fetched_at?->format('d/m/Y H:i') ?? $gp->effective_date?->format('d/m/Y') ?? '-' }}</small></td>
                </tr>
              @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Data harga acuan global belum tersedia. <a href="{{ route('prices.index') }}">Tambah data</a>.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-xl-7">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
          <div><h6 class="ad-section-title">Verifikasi Lahan Menunggu Tindakan</h6><div class="ad-muted text-muted">Data aktual lahan status submitted/revision</div></div>
          <a href="{{ route('lands.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
          <table class="table table-sm mb-0">
            <thead><tr><th>Petani</th><th>Lahan</th><th>Status</th><th>Diajukan</th><th></th></tr></thead>
            <tbody>
              @forelse($pendingLands as $land)
                @php $collector = $land->assignments->sortByDesc('id')->first()?->collector; @endphp
                <tr>
                  <td>{{ $land->farmer?->name ?? '-' }}</td>
                  <td><div class="fw-medium">{{ $land->name }}</div><small class="text-muted">{{ $land->area_hectares ? number_format((float)$land->area_hectares,2,',','.').' ha' : '-' }}</small></td>
                  <td><span class="badge bg-label-warning ad-badge-status">{{ $land->status }}</span></td>
                  <td><small>{{ $land->submitted_at?->format('d/m/Y') ?? $land->created_at?->format('d/m/Y') }}</small></td>
                  <td><a href="{{ route('lands.show', $land->id) }}" class="btn btn-sm btn-icon btn-text-secondary"><i class="ri-eye-line"></i></a></td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada lahan yang menunggu verifikasi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-7">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
          <div><h6 class="ad-section-title">Transaksi Terbaru</h6><div class="ad-muted text-muted">Monitoring perdagangan terkini</div></div>
          <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
          <table class="table table-sm mb-0">
            <thead><tr><th>Kode</th><th>Pihak</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
              @forelse($recentTransactions as $trx)
                <tr>
                  <td><a href="{{ route('transactions.show', $trx->id) }}" class="fw-medium">{{ $trx->code }}</a></td>
                  <td><small>{{ $trx->seller?->name ?? '-' }} → {{ $trx->buyer?->name ?? '-' }}</small></td>
                  <td>{{ number_format((float)$trx->total_amount,0,',','.') }} {{ $trx->currency }}</td>
                  <td><span class="badge bg-label-{{ in_array($trx->status,['completed','confirmed','paid'])?'success':($trx->status==='pending'?'warning':'secondary') }} ad-badge-status">{{ $trx->status }}</span></td>
                  <td><small>{{ $trx->transacted_at?->format('d/m/Y') ?? '-' }}</small></td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-xl-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent"><h6 class="ad-section-title">Stok & Grade</h6><div class="ad-muted text-muted">Ringkasan stok dan distribusi grade lot</div></div>
        <div class="card-body">
          <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1"><span>Total stok</span><span class="fw-medium">{{ number_format((float)$stockSummary['total_kg'],2,',','.') }} kg</span></div>
            <div class="d-flex justify-content-between small mb-3"><span>Reserved</span><span class="fw-medium">{{ number_format((float)$stockSummary['reserved_kg'],2,',','.') }} kg</span></div>
            @forelse($stockSummary['by_commodity'] as $sc)
              <div class="d-flex justify-content-between small border-bottom py-1"><span>{{ $sc->label }}</span><span>{{ number_format((float)$sc->total,2,',','.') }} kg</span></div>
            @empty
              <div class="text-muted small">Belum ada data stok.</div>
            @endforelse
          </div>
          <div id="adGradeChart" style="min-height:220px;"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-xl-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent"><h6 class="ad-section-title">Pengguna per Role</h6><div class="ad-muted text-muted">Distribusi role aktual</div></div>
        <div class="card-body">
          @forelse($userChart as $roleName => $count)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <span>{{ $roleName }}</span><span class="badge bg-label-primary rounded-pill">{{ $count }}</span>
            </div>
          @empty
            <div class="text-muted small">Belum ada data role.</div>
          @endforelse
          <div class="mt-3 ad-muted">
            RFQ/Shipment: {{ $rfqContractSummary['rfq_available'] ? 'tersedia' : 'belum diimplementasikan' }} / {{ $rfqContractSummary['shipments_available'] ? 'tersedia' : 'belum diimplementasikan' }}.
            Kontrak selesai/non-aktif: {{ $rfqContractSummary['contracts_done'] }}.
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-8">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
          <div><h6 class="ad-section-title">Aktivitas Terbaru</h6><div class="ad-muted text-muted">Sumber: audit trail activity log</div></div>
          <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-outline-primary">Audit Log</a>
        </div>
        <div class="card-body">
          <ul class="list-unstyled mb-0">
            @forelse($activities as $activity)
              <li class="d-flex align-items-start mb-3 pb-3 border-bottom">
                <span class="avatar avatar-sm me-3"><span class="avatar-initial rounded-circle bg-label-secondary"><i class="ri-history-line ri-16px"></i></span></span>
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between gap-2">
                    <h6 class="mb-1 small">{{ $activity->description ?? $activity->action_label ?? $activity->action }}</h6>
                    <small class="text-muted text-nowrap">{{ $activity->created_at?->diffForHumans() }}</small>
                  </div>
                  <small class="text-muted">{{ $activity->user?->name ?? 'Sistem' }}</small>
                </div>
              </li>
            @empty
              <li class="text-muted text-center py-4">Belum ada aktivitas tercatat.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof ApexCharts === 'undefined') return;
  const trend = @json($trend);
  const statusDist = @json($statusDist);
  const gradeDist = @json($gradeDist);
  const primary = (window.config && config.colors && config.colors.primary) || '#8c57ff';
  const secondary = (window.config && config.colors && config.colors.secondary) || '#8a8d93';
  const success = (window.config && config.colors && config.colors.success) || '#56ca00';
  const warning = (window.config && config.colors && config.colors.warning) || '#ffb400';
  const info = (window.config && config.colors && config.colors.info) || '#16b1ff';

  const trendEl = document.querySelector('#adTrendChart');
  if (trendEl && trend.labels && trend.labels.length) {
    new ApexCharts(trendEl, {
      chart: { type: 'area', height: 320, toolbar: { show: false } },
      stroke: { curve: 'smooth', width: [3,2] },
      colors: [primary, success],
      fill: { type: ['gradient','solid'], opacity: [0.18, 1] },
      series: [{ name: 'Jumlah Transaksi', data: trend.counts }, { name: 'Nilai (Rp)', data: trend.amounts, type:'line' }],
      xaxis: { categories: trend.labels, labels:{rotate:-45} },
      yaxis: [{ title:{text:'Transaksi'} }, { opposite:true, title:{text:'Nilai'} }],
      dataLabels: { enabled: false },
      grid: { strokeDashArray: 4 }
    }).render();
  }

  const statusEl = document.querySelector('#adStatusChart');
  if (statusEl && statusDist.labels && statusDist.labels.length) {
    new ApexCharts(statusEl, {
      chart: { type: 'donut', height: 320 },
      labels: statusDist.labels,
      series: statusDist.values,
      colors: [primary, success, warning, info, secondary, '#ff4c51'],
      legend: { position: 'bottom' },
      dataLabels: { enabled: true }
    }).render();
  }

  const gradeEl = document.querySelector('#adGradeChart');
  if (gradeEl && gradeDist.labels && gradeDist.labels.length) {
    new ApexCharts(gradeEl, {
      chart: { type: 'bar', height: 220, toolbar:{show:false} },
      series: [{ name:'Lot', data: gradeDist.values }],
      xaxis: { categories: gradeDist.labels },
      colors: [primary],
      plotOptions: { bar: { borderRadius: 6, columnWidth:'45%' } },
      dataLabels: { enabled: false }
    }).render();
  }
});
</script>
@endsection
