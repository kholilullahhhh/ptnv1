@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Petani')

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
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! 🌱</h3>
                     <p class="mb-5 fs-5">Pantau profil, lahan, panen, dan penawaran kopi Anda dari menu di sebelah
                        kiri.</p>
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
                                 <i class="ri-plant-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Status Profil</p>
                              <h5 class="mb-0">
                                 @if ($profile && $profile->is_complete)
                                    <span class="badge bg-success">Lengkap</span>
                                 @elseif ($profile)
                                    <span class="badge bg-warning">Belum Lengkap</span>
                                 @else
                                    <span class="badge bg-secondary">Belum Ada Profil</span>
                                 @endif
                              </h5>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-4 text-center">
                     <img src="{{ asset('assets/img/illustrations/illustration-john-' . $configData['style'] . '.png') }}"
                        height="160" alt="Ilustrasi Petani" class="scaleX-n1-rtl">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Profil Petani -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
               <h5 class="mb-0">Profil Saya</h5>
            </div>
            <div class="card-body">
               @if ($profile)
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">NIK</span>
                     <span class="fw-medium"><code>{{ $profile->nik_display ?? 'Belum diisi' }}</code></span>
                  </div>
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">Telepon</span>
                     <span class="fw-medium">{{ $profile->phone ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">Tanggal Lahir</span>
                     <span class="fw-medium">{{ $profile->birth_date?->format('d M Y') ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between mb-4">
                     <span class="text-muted">Rekening</span>
                     <span class="fw-medium">{{ $profile->bank_account ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between">
                     <span class="text-muted">Alamat</span>
                     <span class="fw-medium text-end" style="max-width: 60%">
                        {{ $profile->address ?? '-' }}</span>
                  </div>
               @else
                  <div class="text-center py-4 text-muted">
                     <i class="ri-user-search-line ri-3x mb-2 d-block"></i>
                     <p>Profil petani Anda belum dibuat.</p>
                     <small>Hubungi admin untuk menghubungkan akun Anda ke profil petani.</small>
                  </div>
               @endif
            </div>
         </div>
      </div>

      <!-- Kelompok Saya -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
               <h5 class="mb-0">Kelompok Saya</h5>
               @if (auth()->user()->hasPermission('farmer-groups.index', 'read'))
                  <a href="{{ route('farmer-groups.index') }}" class="btn btn-sm btn-outline-primary">
                     <i class="ri-group-line me-1"></i> Lihat Semua
                  </a>
               @endif
            </div>
            <div class="card-body">
               @if ($profile && $profile->group)
                  <div class="d-flex align-items-center gap-3 mb-4">
                     <div class="avatar avatar-lg">
                        <span class="avatar-initial rounded bg-label-success">
                           <i class="ri-group-line ri-24px"></i>
                        </span>
                     </div>
                     <div>
                        <h5 class="mb-0">{{ $profile->group->name }}</h5>
                        <small class="text-muted">{{ $profile->group->locationLabel() }}</small>
                     </div>
                  </div>
                  <div class="d-flex justify-content-between mb-3">
                     <span class="text-muted">Ketua Kelompok</span>
                     <span class="fw-medium text-end">
                        {{ $profile->group->leader->name ?? 'Belum ditetapkan' }}
                        @if ($profile->isLeader())
                           <span class="badge bg-label-primary ms-1">Anda</span>
                        @endif
                     </span>
                  </div>
                  <div class="d-flex justify-content-between mb-3">
                     <span class="text-muted">Jumlah Anggota</span>
                     <span class="fw-medium">{{ $profile->group->profiles_count ?? $profile->group->profiles()->count() }}
                        petani</span>
                  </div>
                  <div class="d-flex justify-content-between mb-3">
                     <span class="text-muted">Bergabung Sejak</span>
                     <span class="fw-medium">{{ $profile->joined_at?->format('d M Y') ?? '-' }}</span>
                  </div>
                  <div class="d-flex justify-content-between">
                     <span class="text-muted">Status</span>
                     <span>
                        @if ($profile->group->status === 'active')
                           <span class="badge bg-label-success">Aktif</span>
                        @else
                           <span class="badge bg-label-secondary">Nonaktif</span>
                        @endif
                     </span>
                  </div>
               @else
                  <div class="text-center py-4 text-muted">
                     <i class="ri-group-line ri-3x mb-2 d-block"></i>
                     <p>Anda belum terhubung ke kelompok petani.</p>
                     <small>Hubungi admin atau ketua kelompok agar akun Anda ditautkan ke kelompok.</small>
                  </div>
               @endif
            </div>
         </div>
      </div>

      <!-- Aktivitas Saya -->
      <div class="col-12">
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
