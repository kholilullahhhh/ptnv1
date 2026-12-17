@extends('layouts/layoutMaster')

@section('title', 'Detail Lahan')

@section('content')
   @php
      $role = auth()->user()->role->slug ?? '';
      $statusClasses = [
          'draft' => 'bg-label-warning',
          'submitted' => 'bg-label-warning',
          'verified' => 'bg-label-success',
          'rejected' => 'bg-label-danger',
          'revision' => 'bg-label-info',
      ];
      $cls = $statusClasses[$land->status] ?? 'bg-label-secondary';
      $canManage =
          in_array($role, ['super-admin', 'admin'], true) ||
          ($land->farmer_id === auth()->id() && !$land->hasActiveAssignment());
   @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
         <div>
            <h4 class="fw-bold mb-1">
               <span class="text-muted fw-light">Lahan & Produksi / <a
                     href="{{ route('lands.index') }}">Lahan</a> /</span> {{ $land->name }}
            </h4>
            <div class="d-flex align-items-center flex-wrap gap-2">
               <span class="badge {{ $cls }}">{{ $land->status_label }}</span>
               <span class="badge bg-label-primary">{{ $land->land_code ?? '-' }}</span>
               @if ($land->hasBoundary())
                  <span class="badge bg-label-success"><i class="ri-shape-line me-1"></i>Batas polygon tersimpan</span>
               @else
                  <span class="badge bg-label-secondary">Batas belum digambar</span>
               @endif
               @if ($land->completed_at)
                  <span class="badge bg-label-info"><i class="ri-user-star-line me-1"></i>Data dilengkapi
                     collector</span>
               @endif
            </div>
         </div>
         <div class="d-flex gap-2 flex-wrap">
            @if ($role === 'collector' && $land->status === 'submitted')
               <a href="{{ route('lands.survey', $land->id) }}" class="btn btn-primary">
                  <i class="ri-user-star-line me-1"></i>Lengkapi & Verifikasi
               </a>
            @endif
            @if ($canManage && $land->status !== 'verified')
               <a href="{{ route('lands.edit', $land->id) }}" class="btn btn-outline-primary">
                  <i class="ri-pencil-line me-1"></i>Edit
               </a>
            @endif
            @if ($canManage && in_array($land->status, ['draft', 'rejected', 'revision'], true))
               <form action="{{ route('lands.submit', $land->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-outline-success"
                     onclick="return confirm('Ajukan lahan ini untuk verifikasi?')">
                     <i class="ri-send-plane-line me-1"></i>Ajukan Verifikasi
                  </button>
               </form>
            @endif
            <a href="{{ route('lands.index') }}" class="btn btn-outline-secondary">
               <i class="ri-arrow-left-line me-1"></i>Kembali
            </a>
         </div>
      </div>

      <div class="row g-4">
         <div class="col-xl-8">
            <div class="card">
               <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <div>
                     <h5 class="card-title mb-0"><i class="ri-map-2-line me-1"></i> Visualisasi Lahan 2D</h5>
                     <small class="text-muted">Batas lahan berdasarkan koordinat GeoJSON aktual.</small>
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
                     <div id="land-detail-map" class="land-map"></div>
                  </div>

                  <div class="land-map-stats mt-3">
                     <div class="land-stat">
                        <span class="land-stat-label">Luas m²</span>
                        <span class="land-stat-value">
                           {{ $land->calculated_area_sqm ? number_format((float) $land->calculated_area_sqm, 0, ',', '.') . ' m²' : '—' }}
                        </span>
                     </div>
                     <div class="land-stat">
                        <span class="land-stat-label">Luas hektare</span>
                        <span class="land-stat-value">
                           {{ $land->calculated_area_hectare ? number_format((float) $land->calculated_area_hectare, 4, ',', '.') . ' ha' : '—' }}
                        </span>
                     </div>
                     <div class="land-stat">
                        <span class="land-stat-label">Titik batas</span>
                        <span class="land-stat-value">{{ number_format($mapData['point_count']) }}</span>
                     </div>
                     <div class="land-stat">
                        <span class="land-stat-label">Pusat lahan</span>
                        <span class="land-stat-value">
                           {{ $land->centroid_latitude !== null ? $land->centroid_latitude . ', ' . $land->centroid_longitude : '—' }}
                        </span>
                     </div>
                  </div>

                  @if (!empty($land->detail_geojson['features']))
                     <div class="mt-3">
                        <div class="small text-muted mb-2">Layer detail perkebunan (opsional):</div>
                        <div class="land-detail-toggle-list" id="land-detail-toggles"></div>
                     </div>
                  @else
                     <div class="alert alert-info mt-3 mb-0 small">
                        <i class="ri-information-line me-1"></i>
                        Data detail perkebunan (blok tanaman, jalan, bangunan, sumber air, penyimpanan) belum tersedia.
                        Peta hanya menampilkan batas lahan dan informasi yang benar-benar ada.
                     </div>
                  @endif

                  @if ($mapData['coordinates'] !== [])
                     <div class="accordion mt-3" id="landCoordinatesAccordion">
                        <div class="accordion-item">
                           <h2 class="accordion-header">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                 data-bs-target="#landCoordinatesCollapse">
                                 <i class="ri-list-check-2 me-1"></i> Koordinat batas (lon, lat)
                              </button>
                           </h2>
                           <div id="landCoordinatesCollapse" class="accordion-collapse collapse"
                              data-bs-parent="#landCoordinatesAccordion">
                              <div class="accordion-body">
                                 <ol class="land-coordinate-list">
                                    @foreach ($mapData['coordinates'] as $position)
                                       <li>Lon: <strong>{{ number_format($position[0], 7, '.', '') }},
                                             {{ number_format($position[1], 7, '.', '') }}</strong></li>
                                    @endforeach
                                 </ol>
                                 <div class="form-text mb-0">Urutan standar GeoJSON: longitude, latitude.</div>
                              </div>
                           </div>
                        </div>
                     </div>
                  @endif
               </div>
            </div>
         </div>

         <div class="col-xl-4">
            <div class="card mb-4">
               <div class="card-header border-bottom">
                  <h5 class="card-title mb-0"><i class="ri-file-info-line me-1"></i> Informasi Lahan</h5>
               </div>
               <div class="card-body">
                  <dl class="row mb-0">
                     <dt class="col-sm-5">Kode Lahan</dt>
                     <dd class="col-sm-7">{{ $land->land_code ?? '-' }}</dd>
                     <dt class="col-sm-5">Pemilik</dt>
                     <dd class="col-sm-7">{{ $land->farmer->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Status</dt>
                     <dd class="col-sm-7"><span class="badge {{ $cls }}">{{ $land->status_label }}</span></dd>
                     <dt class="col-sm-5">Luas input</dt>
                     <dd class="col-sm-7">{{ number_format((float) $land->area_hectares, 2, ',', '.') }} ha</dd>
                     <dt class="col-sm-5">Luas hitung</dt>
                     <dd class="col-sm-7">
                        {{ $land->calculated_area_hectare ? number_format((float) $land->calculated_area_hectare, 4, ',', '.') . ' ha' : '-' }}
                     </dd>
                     <dt class="col-sm-5">Jenis kopi</dt>
                     <dd class="col-sm-7">{{ $land->variety->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Jumlah tanaman</dt>
                     <dd class="col-sm-7">{{ $land->plant_count !== null ? number_format($land->plant_count) : '-' }}</dd>
                     <dt class="col-sm-5">Tahun tanam</dt>
                     <dd class="col-sm-7">{{ $land->planting_year ?? '-' }}</dd>
                     <dt class="col-sm-5">Ketinggian</dt>
                     <dd class="col-sm-7">{{ $land->altitude_label ?? '-' }}</dd>
                     <dt class="col-sm-5">Koordinat pusat</dt>
                     <dd class="col-sm-7">
                        {{ $land->centroid_latitude !== null ? $land->centroid_latitude . ', ' . $land->centroid_longitude : ($land->latitude !== null ? $land->latitude . ', ' . $land->longitude : '-') }}
                     </dd>
                     <dt class="col-sm-5">Pendaftaran</dt>
                     <dd class="col-sm-7">{{ $land->created_at?->format('d M Y H:i') ?? '-' }}</dd>
                     <dt class="col-sm-5">Diajukan</dt>
                     <dd class="col-sm-7">{{ $land->submitted_at?->format('d M Y H:i') ?? '-' }}</dd>
                     @if ($land->completed_at)
                        <dt class="col-sm-5">Dilengkapi</dt>
                        <dd class="col-sm-7">
                           {{ $land->completed_at->format('d M Y H:i') }}
                           <div class="small text-muted">oleh {{ $land->completedBy->name ?? 'collector' }}</div>
                        </dd>
                     @endif
                     <dt class="col-sm-5">Alamat</dt>
                     <dd class="col-sm-7">{{ $land->address ?? '-' }}</dd>
                     @if ($land->description)
                        <dt class="col-sm-5">Deskripsi</dt>
                        <dd class="col-sm-7">{{ $land->description }}</dd>
                     @endif
                  </dl>

                  @if (!empty($land->photos))
                     <hr>
                     <h6>Foto Lahan</h6>
                     <div class="d-flex flex-wrap gap-2">
                        @foreach ($land->photos as $photo)
                           <a href="{{ asset('storage/' . $photo) }}" target="_blank" rel="noopener">
                              <img src="{{ asset('storage/' . $photo) }}" alt="Foto lahan" class="rounded"
                                 style="height:80px;width:auto;object-fit:cover;">
                           </a>
                        @endforeach
                     </div>
                  @endif
               </div>
            </div>

            <div class="card">
               <div class="card-header border-bottom">
                  <h5 class="card-title mb-0"><i class="ri-history-line me-1"></i> Riwayat Perubahan</h5>
               </div>
               <div class="card-body" style="max-height: 420px; overflow-y: auto;">
                  @forelse ($activityLogs as $log)
                     <div class="d-flex gap-2 pb-3 {{ !$loop->last ? 'border-bottom mb-3' : '' }}">
                        <div class="flex-shrink-0">
                           <span class="avatar avatar-sm">
                              <span class="avatar-initial rounded-circle bg-label-primary">
                                 <i class="ri-history-line"></i>
                              </span>
                           </span>
                        </div>
                        <div class="flex-grow-1">
                           <div class="small fw-semibold">{{ $log->description ?? $log->action_label }}</div>
                           <div class="small text-muted">
                              {{ $log->user->name ?? 'Sistem' }} ·
                              {{ $log->created_at?->format('d M Y H:i') }}
                           </div>
                        </div>
                     </div>
                  @empty
                     <p class="text-muted mb-0 small">Belum ada riwayat perubahan.</p>
                  @endforelse
               </div>
            </div>
         </div>

         <div class="col-xl-6">
            <div class="card h-100">
               <div class="card-header border-bottom">
                  <h5 class="card-title mb-0"><i class="ri-shield-check-line me-1"></i> Riwayat Verifikasi</h5>
               </div>
               <div class="card-body">
                  @forelse ($land->verifications->sortByDesc('verified_at') as $v)
                     <div class="border rounded p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                           <strong>{{ ucfirst(str_replace('_', ' ', $v->action)) }}</strong>
                           <small class="text-muted">{{ $v->verified_at?->format('d M Y H:i') }}</small>
                        </div>
                        <div class="text-muted small">Collector: {{ $v->collector->name ?? '-' }}</div>
                        @if ($v->verified_area)
                           <div class="small mt-1">Luas terverifikasi: {{ number_format((float) $v->verified_area, 2, ',', '.') }} ha</div>
                        @endif
                        @if ($v->notes)
                           <div class="mt-1 small">{{ $v->notes }}</div>
                        @endif
                     </div>
                  @empty
                     <p class="text-muted mb-0">Belum ada riwayat verifikasi.</p>
                  @endforelse
               </div>
            </div>
         </div>

         <div class="col-xl-6">
            <div class="card h-100">
               <div class="card-header border-bottom">
                  <h5 class="card-title mb-0"><i class="ri-survey-line me-1"></i> Laporan Survei Collector</h5>
               </div>
               <div class="table-responsive">
                  <table class="table table-sm mb-0">
                     <thead>
                        <tr>
                           <th>Tanggal</th>
                           <th>Collector</th>
                           <th>Luas Dicek</th>
                           <th>Kondisi</th>
                           <th>Rekomendasi</th>
                           <th>Laporan</th>
                        </tr>
                     </thead>
                     <tbody>
                        @forelse ($land->reports->sortByDesc('created_at') as $r)
                           <tr>
                              <td>{{ $r->created_at?->format('d M Y H:i') }}</td>
                              <td>{{ $r->collector->name ?? '-' }}</td>
                              <td>{{ number_format((float) $r->checked_area, 2, ',', '.') }} ha</td>
                              <td>{{ $r->plant_condition ?? '-' }}</td>
                              <td><span class="badge bg-label-primary">{{ $r->recommendation }}</span></td>
                              <td>{{ \Illuminate\Support\Str::limit($r->report, 80) }}</td>
                           </tr>
                        @empty
                           <tr>
                              <td colspan="6" class="text-center text-muted py-3">Belum ada laporan survei.</td>
                           </tr>
                        @endforelse
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>

      <script type="application/json" id="land-map-data">@json($mapData)</script>
   </div>
@endsection

@section('page-script')
   @vite(['resources/assets/js/land-map.js'])
@endsection
