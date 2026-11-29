@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Collector')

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
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! 🚚</h3>
                     <p class="mb-5 fs-5">Anda bertugas mengumpulkan dan memindahkan kopi dari lahan petani. Akses
                        lahan yang ditugaskan kepada Anda melalui menu di sebelah kiri.</p>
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
                                 <i class="ri-truck-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Modul Aktif</p>
                              <h5 class="mb-0">Pengumpulan</h5>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-4 text-center">
                     <img src="{{ asset('assets/img/illustrations/illustration-john-' . $configData['style'] . '.png') }}"
                        height="160" alt="Ilustrasi Collector" class="scaleX-n1-rtl">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Informasi Tugas -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Informasi Tugas</h5>
               <p class="mb-0 card-subtitle">Ringkasan peran Anda dalam rantai pasok</p>
            </div>
            <div class="card-body">
               <ul class="list-unstyled mb-0">
                  <li class="d-flex align-items-start mb-4">
                     <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded bg-label-primary"><i
                              class="ri-map-pin-line ri-16px"></i></span>
                     </div>
                     <div>
                        <h6 class="mb-0">Lahan Ditugaskan</h6>
                        <small class="text-muted">Anda hanya dapat mengakses lahan yang ditetapkan untuk Anda.</small>
                     </div>
                  </li>
                  <li class="d-flex align-items-start mb-4">
                     <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded bg-label-success"><i
                              class="ri-exchange-funds-line ri-16px"></i></span>
                     </div>
                     <div>
                        <h6 class="mb-0">Serah Terima Kopi</h6>
                        <small class="text-muted">Setiap perpindahan kopi dicatat sebagai serah terima yang
                           sah.</small>
                     </div>
                  </li>
                  <li class="d-flex align-items-start">
                     <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded bg-label-warning"><i
                              class="ri-eye-line ri-16px"></i></span>
                     </div>
                     <div>
                        <h6 class="mb-0">Jejak Lot</h6>
                        <small class="text-muted">Kode unik setiap lot memastikan kopi dapat ditelusuri hingga
                           asalnya.</small>
                     </div>
                  </li>
               </ul>
            </div>
         </div>
      </div>

      <!-- Aktivitas -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Aktivitas Terakhir</h5>
               <p class="mb-0 card-subtitle">Riwayat tindakan Anda di sistem</p>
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
                           <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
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
