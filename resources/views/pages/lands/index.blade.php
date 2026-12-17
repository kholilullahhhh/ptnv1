@extends('layouts/layoutMaster')

@section('title', 'Lahan Petani')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi /</span> Lahan Petani
         </h4>
         @if (in_array($role, ['super-admin', 'admin', 'farmer']))
            <a href="{{ route('lands.create') }}" class="btn btn-primary">
               <i class="ri-add-line me-1"></i> {{ $role === 'farmer' ? 'Tambah Lahan Saya' : 'Tambah Lahan' }}
            </a>
         @endif
      </div>

      @if ($role === 'farmer')
         <div class="alert alert-success d-flex gap-2 align-items-start">
            <i class="ri-information-line ri-lg"></i>
            <div>
               <strong>Cukup isi nama lahan. Luas, titik lokasi, dan foto dilengkapi collector saat verifikasi.</strong>
               <div class="small mb-0">
                  Collector akan melengkapi klon, batas lahan, dan data lainnya sekaligus memverifikasi.
                  Setelah dikirim, lahan berstatus <em>Menunggu Verifikasi</em>.
               </div>
            </div>
         </div>
      @endif

      <div class="card mb-4">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
               <h5 class="card-title mb-0"><i class="ri-map-2-line me-1"></i> Peta Sebaran Lahan</h5>
               <small class="text-muted">Visualisasi 2D batas lahan berdasarkan koordinat GeoJSON aktual.</small>
            </div>
            <div class="land-legend">
               <span class="land-legend-item"><span class="land-legend-swatch" style="color:#FFC107"></span>Pending</span>
               <span class="land-legend-item"><span class="land-legend-swatch" style="color:#28A745"></span>Verified</span>
               <span class="land-legend-item"><span class="land-legend-swatch" style="color:#DC3545"></span>Rejected</span>
               <span class="land-legend-item"><span class="land-legend-swatch" style="color:#FD7E14"></span>Revisi</span>
            </div>
         </div>
         <div class="card-body">
            <div class="land-map-wrapper">
               <div id="lands-overview-map" class="land-map land-map-sm"></div>
               <div id="lands-overview-empty" class="land-map-empty d-none">
                  <i class="ri-map-pin-2-line ri-2x d-block mb-1"></i>
                  Belum ada lahan dengan batas polygon. Tambahkan lahan lalu gambar batasnya pada peta.
               </div>
            </div>
            <div class="form-text mt-2 mb-0">
               <i class="ri-information-line me-1"></i>
               Klik polygon untuk melihat ringkasan lahan. Warna polygon mengikuti status verifikasi.
            </div>
         </div>
      </div>

      <div class="card">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0">Daftar Lahan</h5>
            <span class="badge bg-label-primary">{{ $lands->total() }} lahan</span>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('lands.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari nama lahan, kode, alamat, petani, atau klon..."
                     value="{{ request('search') }}" aria-label="Cari lahan">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('lands.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover align-middle">
               <thead>
                  <tr>
                     <th>#</th>
                     <th>Lahan</th>
                     <th>Petani</th>
                     <th>Klon</th>
                     <th>Luas</th>
                     <th>Ketinggian</th>
                     <th>Batas</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($lands as $land)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           <span class="fw-bold">{{ $land->name }}</span>
                           <div class="small text-muted">{{ $land->land_code ?? '-' }}</div>
                           @if ($land->address)
                              <small class="text-muted">{{ \Illuminate\Support\Str::limit($land->address, 60) }}</small>
                           @endif
                        </td>
                        <td>{{ $land->farmer->name ?? '-' }}</td>
                        <td>{{ $land->variety->name ?? '-' }}</td>
                        <td>
                           <span class="fw-semibold">{{ number_format((float) $land->display_area_hectare, 2) }} ha</span>
                           @if ($land->calculated_area_sqm)
                              <div class="small text-muted">{{ number_format((float) $land->calculated_area_sqm, 0, ',', '.') }} m²</div>
                           @endif
                        </td>
                        <td>{{ $land->altitude_label ?? '-' }}</td>
                        <td>
                           @if ($land->hasBoundary())
                              <span class="badge bg-label-success"><i class="ri-shape-line me-1"></i>Polygon</span>
                           @else
                              <span class="badge bg-label-secondary">Belum ada</span>
                           @endif
                        </td>
                        <td>
                           @php
                              $statusClasses = [
                                  'draft' => 'bg-label-warning',
                                  'submitted' => 'bg-label-warning',
                                  'verified' => 'bg-label-success',
                                  'rejected' => 'bg-label-danger',
                                  'revision' => 'bg-label-info',
                              ];
                              $cls = $statusClasses[$land->status] ?? 'bg-label-secondary';
                           @endphp
                           <span class="badge {{ $cls }}">{{ $land->status_label }}</span>
                           @if (in_array($role, ['super-admin', 'admin', 'collector'], true) && in_array($land->status, ['submitted', 'revision'], true))
                              <div class="mt-1">
                                 @if ($land->is_data_complete)
                                    <span class="badge bg-label-success">Data lengkap</span>
                                 @else
                                    <span class="badge bg-label-warning">Perlu dilengkapi</span>
                                 @endif
                              </div>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1 flex-wrap">
                              <a href="{{ route('lands.show', $land->id) }}" class="btn btn-sm btn-outline-info"
                                 title="Detail & Peta">
                                 <i class="ri-eye-line"></i>
                              </a>
                              @if ($role === 'collector' && $land->status === 'submitted')
                                 <a href="{{ route('lands.survey', $land->id) }}" class="btn btn-sm btn-outline-success"
                                    title="Lengkapi & Verifikasi">
                                    <i class="ri-shield-check-line"></i>
                                 </a>
                              @endif
                              @if (
                                  in_array($role, ['super-admin', 'admin']) ||
                                      ($role === 'farmer' && $land->farmer_id === auth()->id() && !$land->hasActiveAssignment()))
                                 @if (in_array($land->status, ['draft', 'rejected', 'revision']))
                                    <form action="{{ route('lands.submit', $land->id) }}" method="POST" class="d-inline">
                                       @csrf
                                       <button type="submit" class="btn btn-sm btn-outline-success"
                                          title="Ajukan Verifikasi"
                                          onclick="return confirm('Ajukan lahan ini untuk verifikasi?')">
                                          <i class="ri-send-plane-line"></i>
                                       </button>
                                    </form>
                                 @endif
                                 @if ($land->status !== 'verified')
                                    <a href="{{ route('lands.edit', $land->id) }}"
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                       <i class="ri-pencil-line"></i>
                                    </a>
                                 @endif
                                 <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                    data-id="{{ $land->id }}" data-name="{{ $land->name }}" title="Hapus">
                                    <i class="ri-delete-bin-line"></i>
                                 </button>
                              @endif
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="8" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-map-pin-2-line ri-3x mb-2"></i>
                              <p>Belum ada data lahan.</p>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $lands->withQueryString()->links() }}
         </div>
      </div>

      <script type="application/json" id="lands-map-data">@json($mapLands)</script>
   </div>
@endsection

@section('page-script')
   @vite(['resources/assets/js/land-map.js'])
   <script>
      document.addEventListener('DOMContentLoaded', function() {
         $('.delete-record').on('click', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let url = "{{ route('lands.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Lahan?',
               `Hapus lahan "${name}"? Data yang dihapus tidak dapat dikembalikan.`,
               'Ya, Hapus!',
               function() {
                  $.ajax({
                     url: url,
                     method: 'DELETE',
                     dataType: 'json',
                     headers: { 'Accept': 'application/json' },
                     data: { _token: '{{ csrf_token() }}' },
                     success: function(response) {
                        window.AlertHandler.handle(response);
                        setTimeout(() => window.location.reload(), 1200);
                     },
                     error: function(xhr) { window.AlertHandler.handle(xhr.responseJSON); }
                  });
               }
            );
         });
      });
   </script>
@endsection
