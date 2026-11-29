@extends('layouts/layoutMaster')

@section('title', 'Detail Lahan')

@section('content')
   @php
      $statusMap = [
          'draft' => ['bg-label-secondary', 'Draft'],
          'submitted' => ['bg-label-warning', 'Diajukan'],
          'verified' => ['bg-label-success', 'Terverifikasi'],
          'rejected' => ['bg-label-danger', 'Ditolak'],
          'revision' => ['bg-label-info', 'Revisi'],
      ];
      [$cls, $label] = $statusMap[$land->status] ?? ['bg-label-secondary', $land->status];
   @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lands.index') }}">Lahan</a> /</span> {{ $land->name }}
         </h4>
         <div class="d-flex gap-2">
            @if ($land->status !== 'verified' && (in_array(auth()->user()->role->slug ?? '', ['super-admin','admin']) || $land->farmer_id === auth()->id()))
               <a href="{{ route('lands.edit', $land->id) }}" class="btn btn-outline-primary"><i class="ri-pencil-line me-1"></i>Edit</a>
            @endif
            <a href="{{ route('lands.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Kembali</a>
         </div>
      </div>

      <div class="row">
         <div class="col-lg-6 mb-4">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Informasi Lahan</h5></div>
               <div class="card-body">
                  <dl class="row mb-0">
                     <dt class="col-sm-5">Petani</dt><dd class="col-sm-7">{{ $land->farmer->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Status</dt><dd class="col-sm-7"><span class="badge {{ $cls }}">{{ $label }}</span></dd>
                     <dt class="col-sm-5">Luas</dt><dd class="col-sm-7">{{ number_format((float) $land->area_hectares, 2) }} ha</dd>
                     <dt class="col-sm-5">Varietas</dt><dd class="col-sm-7">{{ $land->variety->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Tahun Tanam</dt><dd class="col-sm-7">{{ $land->planting_year ?? '-' }}</dd>
                     <dt class="col-sm-5">Koordinat</dt><dd class="col-sm-7">{{ $land->latitude ?? '-' }}, {{ $land->longitude ?? '-' }}</dd>
                     <dt class="col-sm-5">Alamat</dt><dd class="col-sm-7">{{ $land->address ?? '-' }}</dd>
                     <dt class="col-sm-5">Diajukan</dt><dd class="col-sm-7">{{ $land->submitted_at?->format('d M Y H:i') ?? '-' }}</dd>
                  </dl>
                  @if (!empty($land->photos))
                     <hr>
                     <h6>Foto Lahan</h6>
                     <div class="d-flex flex-wrap gap-2">
                        @foreach ($land->photos as $photo)
                           <a href="{{ asset('storage/' . $photo) }}" target="_blank">
                              <img src="{{ asset('storage/' . $photo) }}" alt="Foto" class="rounded" style="height:90px; width:auto; object-fit:cover;">
                           </a>
                        @endforeach
                     </div>
                  @endif
               </div>
            </div>
         </div>

         <div class="col-lg-6 mb-4">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Riwayat Verifikasi</h5></div>
               <div class="card-body">
                  @forelse ($land->verifications->sortByDesc('verified_at') as $v)
                     <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between">
                           <strong>{{ ucfirst(str_replace('_', ' ', $v->action)) }}</strong>
                           <small class="text-muted">{{ $v->verified_at?->format('d M Y H:i') }}</small>
                        </div>
                        <div class="text-muted small">Collector: {{ $v->collector->name ?? '-' }}</div>
                        @if ($v->notes)<div class="mt-1">{{ $v->notes }}</div>@endif
                     </div>
                  @empty
                     <p class="text-muted mb-0">Belum ada riwayat verifikasi.</p>
                  @endforelse
               </div>
            </div>
         </div>

         <div class="col-12 mb-4">
            <div class="card">
               <div class="card-header"><h5 class="mb-0">Laporan Survei Collector</h5></div>
               <div class="table-responsive">
                  <table class="table table-sm mb-0">
                     <thead><tr><th>Tanggal</th><th>Collector</th><th>Luas Dicek</th><th>Kondisi</th><th>Rekomendasi</th><th>Laporan</th></tr></thead>
                     <tbody>
                        @forelse ($land->reports->sortByDesc('created_at') as $r)
                           <tr>
                              <td>{{ $r->created_at?->format('d M Y H:i') }}</td>
                              <td>{{ $r->collector->name ?? '-' }}</td>
                              <td>{{ $r->checked_area }} ha</td>
                              <td>{{ $r->plant_condition ?? '-' }}</td>
                              <td><span class="badge bg-label-primary">{{ $r->recommendation }}</span></td>
                              <td>{{ \Illuminate\Support\Str::limit($r->report, 80) }}</td>
                           </tr>
                        @empty
                           <tr><td colspan="6" class="text-center text-muted py-3">Belum ada laporan survei.</td></tr>
                        @endforelse
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
