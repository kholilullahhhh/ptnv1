@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Koperasi')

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
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! 🏦</h3>
                     <p class="mb-5 fs-5">Kelola anggota, konsolidasi lot, dan pembayaran kopi melalui menu di sebelah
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
                                 <i class="ri-building-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Organisasi</p>
                              <h5 class="mb-0">{{ $organization->name ?? 'Belum terdaftar' }}</h5>
                           </div>
                        </div>
                        <div class="d-flex align-items-center">
                           <div class="avatar me-2">
                              <div class="avatar-initial bg-label-warning rounded">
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
                        height="160" alt="Ilustrasi Koperasi" class="scaleX-n1-rtl">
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
                  <p>Petani / Anggota</p>
                  <div class="badge bg-label-secondary rounded-pill">Calon Anggota</div>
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
                  <div class="badge bg-label-secondary rounded-pill">Koperasi & Mitra</div>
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
                  <div class="badge bg-label-secondary rounded-pill">Robusta</div>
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

      <!-- Tugas Gudang (penggabungan aktor Gudang ke Koperasi) -->
      <div class="col-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
               <div>
                  <h5 class="mb-1">Persediaan Gudang Koperasi</h5>
                  <p class="mb-0 card-subtitle">Stok fisik hasil olahan prosesor dan pergerakan stok yang sah</p>
               </div>
               <a href="{{ route('warehouse.index') }}" class="btn btn-sm btn-outline-primary">
                  <i class="ri-inbox-archive-line me-1"></i>Buka Stok Gudang
               </a>
            </div>
            <div class="card-body">
               <div class="row g-4">
                  <div class="col-md-3 col-sm-6">
                     <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                           <div class="avatar-initial bg-label-primary rounded">
                              <i class="ri-inbox-archive-line ri-22px"></i>
                           </div>
                        </div>
                        <div>
                           <p class="mb-0 text-muted">Total Stok</p>
                           <h5 class="mb-0">{{ number_format($warehouseStats['total_kg'], 2) }} kg</h5>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3 col-sm-6">
                     <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                           <div class="avatar-initial bg-label-success rounded">
                              <i class="ri-checkbox-circle-line ri-22px"></i>
                           </div>
                        </div>
                        <div>
                           <p class="mb-0 text-muted">Tersedia</p>
                           <h5 class="mb-0">{{ number_format($warehouseStats['available_kg'], 2) }} kg</h5>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3 col-sm-6">
                     <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                           <div class="avatar-initial bg-label-warning rounded">
                              <i class="ri-time-line ri-22px"></i>
                           </div>
                        </div>
                        <div>
                           <p class="mb-0 text-muted">Dipesan</p>
                           <h5 class="mb-0">{{ number_format($warehouseStats['reserved_kg'], 2) }} kg</h5>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3 col-sm-6">
                     <div class="d-flex align-items-center">
                        <div class="avatar me-3">
                           <div class="avatar-initial bg-label-info rounded">
                              <i class="ri-exchange-line ri-22px"></i>
                           </div>
                        </div>
                        <div>
                           <p class="mb-0 text-muted">Pergerakan</p>
                           <h5 class="mb-0">{{ $warehouseStats['movements_today'] }} hari ini</h5>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="table-responsive border-top">
               <table class="table table-sm mb-0">
                  <thead>
                     <tr>
                        <th>Waktu</th>
                        <th>Lot</th>
                        <th>Tipe</th>
                        <th class="text-end">Qty (kg)</th>
                        <th>Dari → Ke</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($movements as $movement)
                        <tr>
                           <td>{{ $movement->created_at?->format('d M Y H:i') ?? '-' }}</td>
                           <td>
                              @if ($movement->lot)
                                 <a href="{{ route('lots.show', $movement->lot->id) }}">{{ $movement->lot->code }}</a>
                              @else
                                 -
                              @endif
                           </td>
                           <td><span class="badge bg-label-secondary">{{ $movement->movement_type }}</span></td>
                           <td class="text-end">{{ number_format((float) $movement->quantity_kg, 2) }}</td>
                           <td class="small">
                              {{ $movement->fromOwner->name ?? '-' }} → {{ $movement->toOwner->name ?? '-' }}
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="5" class="text-center py-4 text-muted">Belum ada pergerakan stok.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
      </div>

      <!-- Profil Koperasi -->
      <div class="col-md-6">
         <div class="card h-100">
            <div class="card-header">
               <h5 class="mb-1">Profil Koperasi</h5>
               <p class="mb-0 card-subtitle">Data lembaga Anda</p>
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
                     <i class="ri-building-line ri-3x mb-2 d-block"></i>
                     <p>Koperasi Anda belum terdaftar.</p>
                     <small>Hubungi admin untuk mendaftarkan lembaga Anda.</small>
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
