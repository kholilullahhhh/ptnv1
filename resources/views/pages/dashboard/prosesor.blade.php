@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Prosesor')

@section('page-style')
   <style>
      .welcome-bg {
         background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.1) 0%, rgba(var(--bs-primary-rgb), 0) 100%);
      }
   </style>
@endsection

@section('content')
   <div class="row g-6">
      <!-- Welcome Banner -->
      <div class="col-12">
         <div class="card welcome-bg border-0">
            <div class="card-body p-8">
               <div class="row align-items-center">
                  <div class="col-md-8">
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! ☕</h3>
                     <p class="mb-5 fs-5">Anda bertugas mengolah kopi Robusta menjadi Fine Robusta / Robusta 6.1,
                        melakukan QC hasil olahan, menyimpan stok hasil olahan, lalu menyerahkannya ke gudang Koperasi.</p>
                     <div class="d-flex align-items-center flex-wrap gap-4">
                        <div class="d-flex align-items-center">
                           <div class="avatar me-2">
                              <div class="avatar-initial bg-label-primary rounded">
                                 <i class="ri-user-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Role</p>
                              <h5 class="mb-0">{{ auth()->user()->role->name ?? '-' }}</h5>
                           </div>
                        </div>
                        <div class="d-flex align-items-center">
                           <div class="avatar me-2">
                              <div class="avatar-initial bg-label-success rounded">
                                 <i class="ri-menu-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Menu Akses</p>
                              <h5 class="mb-0">{{ $menuCount }}</h5>
                           </div>
                        </div>
                        <div class="d-flex align-items-center">
                           <div class="avatar me-2">
                              <div class="avatar-initial bg-label-warning rounded">
                                 <i class="ri-flask-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Total Proses</p>
                              <h5 class="mb-0">{{ $stats['total'] }}</h5>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-4 text-center">
                     <img src="{{ asset('assets/img/illustrations/illustration-john-' . $configData['style'] . '.png') }}"
                        height="160" alt="Ilustrasi Prosesor" class="scaleX-n1-rtl">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Statistik pengolahan -->
      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-primary rounded-3">
                     <i class="ri-inbox-archive-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ number_format($stats['processed_kg'], 2) }} kg</h5>
                  <p>Bahan Diolah</p>
                  <div class="badge bg-label-secondary rounded-pill">Total input</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-success rounded-3">
                     <i class="ri-seedling-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ number_format($stats['output_kg'], 2) }} kg</h5>
                  <p>Hasil Olahan</p>
                  <div class="badge bg-label-secondary rounded-pill">Fine Robusta / 6.1</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-warning rounded-3">
                     <i class="ri-shield-check-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['qc_passed'] }}</h5>
                  <p>Lolos QC</p>
                  <div class="badge bg-label-secondary rounded-pill">Siap diserahkan</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-info rounded-3">
                     <i class="ri-store-3-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['in_warehouse'] }}</h5>
                  <p>Di Gudang Koperasi</p>
                  <div class="badge bg-label-secondary rounded-pill">Sudah serah terima</div>
               </div>
            </div>
         </div>
      </div>

      <!-- Proses terbaru -->
      <div class="col-lg-8">
         <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
               <div>
                  <h5 class="mb-1">Proses Pengolahan Terbaru</h5>
                  <p class="mb-0 card-subtitle">Fine Robusta & Robusta 6.1</p>
               </div>
               <a href="{{ route('processings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
               <table class="table table-sm mb-0">
                  <thead>
                     <tr>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Lot Sumber</th>
                        <th class="text-end">Output (kg)</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($recentProcessings as $processing)
                        <tr>
                           <td>
                              <a href="{{ route('processings.show', $processing->id) }}">{{ $processing->code }}</a>
                           </td>
                           <td><span class="badge bg-label-primary">{{ $processing->process_type_label }}</span></td>
                           <td>{{ $processing->sourceLot->code ?? '-' }}</td>
                           <td class="text-end">{{ number_format((float) $processing->output_kg, 2) }}</td>
                           <td><span class="badge bg-label-secondary">{{ $processing->status_label }}</span></td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="5" class="text-center py-4 text-muted">Belum ada proses pengolahan.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
            <div class="card-footer">
               <a href="{{ route('processings.create') }}" class="btn btn-sm btn-primary">
                  <i class="ri-add-line me-1"></i>Proses Baru
               </a>
            </div>
         </div>
      </div>

      <!-- Aktivitas -->
      <div class="col-lg-4">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Aktivitas Terakhir</h5>
               <p class="mb-0 card-subtitle">Riwayat tindakan Anda</p>
            </div>
            <div class="card-body">
               <ul class="list-unstyled mb-0">
                  @forelse ($activities as $activity)
                     <li class="d-flex align-items-start mb-4">
                        <div class="avatar avatar-sm me-3">
                           <span
                              class="avatar-initial rounded-circle bg-label-{{ $activity->action_color ?? 'secondary' }}">
                              <i class="ri-history-line ri-16px"></i>
                           </span>
                        </div>
                        <div class="w-100">
                           <h6 class="mb-0">{{ $activity->description ?? $activity->action_label }}</h6>
                           <small class="text-muted">
                              {{ $activity->user->name ?? 'Sistem' }} · {{ $activity->created_at->diffForHumans() }}
                           </small>
                        </div>
                     </li>
                  @empty
                     <li class="text-muted text-center py-4">
                        <i class="ri-history-line ri-3x mb-2 d-block"></i>
                        Belum ada aktivitas tercatat.
                     </li>
                  @endforelse
               </ul>
            </div>
         </div>
      </div>
   </div>
@endsection
