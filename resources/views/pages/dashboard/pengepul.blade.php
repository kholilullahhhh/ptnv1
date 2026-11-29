@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Pengepul')

@section('page-style')
   @vite(['resources/assets/vendor/scss/pages/cards-statistics.scss'])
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
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! 📦</h3>
                     <p class="mb-5 fs-5">Kelola pembelian dari petani, stok, dan penawaran Anda melalui menu di
                        sebelah kiri.</p>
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
                              <div class="avatar-initial bg-label-warning rounded">
                                 <i class="ri-store-2-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Organisasi</p>
                              <h5 class="mb-0">{{ $organization->name ?? 'Belum terdaftar' }}</h5>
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
                     </div>
                  </div>
                  <div class="col-md-4 text-center">
                     <img src="{{ asset('assets/img/illustrations/illustration-john-' . $configData['style'] . '.png') }}"
                        height="160" alt="Ilustrasi Pengepul" class="scaleX-n1-rtl">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Ringkasan Master Data -->
      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-success rounded-3">
                     <i class="ri-plant-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['farmers'] }}</h5>
                  <p>Petani Terdaftar</p>
                  <div class="badge bg-label-secondary rounded-pill">Calon Pemasok</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-primary rounded-3">
                     <i class="ri-building-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['organizations'] }}</h5>
                  <p>Organisasi</p>
                  <div class="badge bg-label-secondary rounded-pill">Pengepul / Koperasi / Eksportir</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-warning rounded-3">
                     <i class="ri-seedling-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['commodities'] }}</h5>
                  <p>Komoditas Kopi</p>
                  <div class="badge bg-label-secondary rounded-pill">Arabica & Robusta</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-info rounded-3">
                     <i class="ri-team-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['users'] }}</h5>
                  <p>Total Pengguna</p>
                  <div class="badge bg-label-secondary rounded-pill">Semua Role</div>
               </div>
            </div>
         </div>
      </div>

      <!-- Organisasi Saya -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Profil Organisasi</h5>
               <p class="mb-0 card-subtitle">Data usaha Anda</p>
            </div>
            <div class="card-body">
               @if ($organization)
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">Nama</span>
                     <span class="fw-medium">{{ $organization->name }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">NPWP</span>
                     <span class="fw-medium">{{ $organization->npwp ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">Telepon</span>
                     <span class="fw-medium">{{ $organization->phone ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between">
                     <span class="text-muted">Status</span>
                     @if ($organization->status === 'active')
                        <span class="badge bg-success">Aktif</span>
                     @else
                        <span class="badge bg-secondary">Non-Aktif</span>
                     @endif
                  </div>
               @else
                  <div class="text-center py-4 text-muted">
                     <i class="ri-store-2-line ri-3x mb-2 d-block"></i>
                     <p>Organisasi Anda belum terdaftar.</p>
                     <small>Hubungi admin untuk mendaftarkan usaha Anda.</small>
                  </div>
               @endif
            </div>
         </div>
      </div>

      <!-- Aktivitas Terbaru -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Aktivitas Terakhir</h5>
               <p class="mb-0 card-subtitle">Riwayat tindakan di sistem</p>
            </div>
            <div class="card-body">
               <ul class="list-unstyled mb-0">
                  @forelse($activities as $activity)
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
