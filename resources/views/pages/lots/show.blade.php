@extends('layouts/layoutMaster')

@section('title', 'Detail Lot')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lots.index') }}">Lot</a> /</span> {{ $lot->code }}</h4>
         <a href="{{ route('lots.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Kembali</a>
      </div>
      <div class="row">
         <div class="col-lg-6 mb-4">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Informasi Lot</h5></div>
               <div class="card-body">
                  <dl class="row mb-0">
                     <dt class="col-sm-5">Kode</dt><dd class="col-sm-7"><span class="fw-bold">{{ $lot->code }}</span></dd>
                     <dt class="col-sm-5">Pemilik</dt><dd class="col-sm-7">{{ $lot->owner->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Komoditas</dt><dd class="col-sm-7">{{ $lot->commodity->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Varietas</dt><dd class="col-sm-7">{{ $lot->variety->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Grade</dt><dd class="col-sm-7">{{ $lot->grade ? $lot->grade->code.' - '.$lot->grade->name : 'Belum dinilai' }}</dd>
                     <dt class="col-sm-5">Kuantitas</dt><dd class="col-sm-7">{{ number_format((float)$lot->quantity_kg,2) }} kg</dd>
                     <dt class="col-sm-5">Sisa</dt><dd class="col-sm-7">{{ number_format((float)$lot->remaining_kg,2) }} kg</dd>
                     <dt class="col-sm-5">Proses</dt><dd class="col-sm-7">{{ ucfirst($lot->processing_method) }}</dd>
                     <dt class="col-sm-5">Status</dt><dd class="col-sm-7"><span class="badge bg-label-primary">{{ $lot->status }}</span></dd>
                     <dt class="col-sm-5">Lahan Asal</dt><dd class="col-sm-7">{{ $lot->originLand->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Lokasi</dt><dd class="col-sm-7">{{ $lot->location ?? '-' }}</dd>
                  </dl>
               </div>
            </div>
         </div>
         <div class="col-lg-6 mb-4">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Riwayat Inspeksi</h5></div>
               <div class="card-body">
                  @forelse ($lot->inspections->sortByDesc('inspected_at') as $insp)
                     <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between">
                           <strong>Skor {{ $insp->total_score }}</strong>
                           <small class="text-muted">{{ $insp->inspected_at?->format('d M Y H:i') }}</small>
                        </div>
                        <div class="small text-muted">Inspector: {{ $insp->inspector->name ?? '-' }} · Status: {{ $insp->status }} · Grade: {{ $insp->grade->code ?? '-' }}</div>
                        @if($insp->notes)<div class="mt-1">{{ $insp->notes }}</div>@endif
                     </div>
                  @empty
                     <p class="text-muted mb-0">Belum ada inspeksi.</p>
                  @endforelse
               </div>
            </div>
         </div>
         <div class="col-12">
            <div class="card">
               <div class="card-header"><h5 class="mb-0">Asal / Lineage</h5></div>
               <div class="table-responsive">
                  <table class="table table-sm mb-0">
                     <thead><tr><th>Lot Sumber</th><th>Kuantitas (kg)</th><th>Tanggal</th></tr></thead>
                     <tbody>
                        @forelse ($lot->targetLineages as $line)
                           <tr>
                              <td>{{ $line->sourceLot->code ?? '-' }}</td>
                              <td>{{ number_format((float)$line->quantity_kg,2) }}</td>
                              <td>{{ $line->created_at?->format('d M Y H:i') }}</td>
                           </tr>
                        @empty
                           <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada lineage (lot asli dari panen).</td></tr>
                        @endforelse
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
