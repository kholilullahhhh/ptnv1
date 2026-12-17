@php
   $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Dashboard Gudang')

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
                     <h3 class="mb-2 text-primary">Selamat datang, {{ auth()->user()->name }}! 📦</h3>
                     <p class="mb-5 fs-5">Anda bertugas memantau stok kopi di gudang, memastikan ketersediaan
                        barang, dan mengawasi pergerakan stok yang sah.</p>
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
                                 <i class="ri-store-3-line ri-22px"></i>
                              </div>
                           </div>
                           <div>
                              <p class="mb-0 fw-medium">Lokasi Gudang</p>
                              <h5 class="mb-0">{{ $stats['location_count'] }}</h5>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-4 text-center">
                     <img src="{{ asset('assets/img/illustrations/illustration-john-' . $configData['style'] . '.png') }}"
                        height="160" alt="Ilustrasi Gudang" class="scaleX-n1-rtl">
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Statistik stok -->
      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-primary rounded-3">
                     <i class="ri-inbox-archive-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ number_format($stats['total_kg'], 2) }} kg</h5>
                  <p>Total Stok</p>
                  <div class="badge bg-label-secondary rounded-pill">{{ $stats['lot_count'] }} lot</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-success rounded-3">
                     <i class="ri-checkbox-circle-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ number_format($stats['available_kg'], 2) }} kg</h5>
                  <p>Tersedia</p>
                  <div class="badge bg-label-secondary rounded-pill">Siap dipindahkan</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-warning rounded-3">
                     <i class="ri-time-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ number_format($stats['reserved_kg'], 2) }} kg</h5>
                  <p>Dipesan</p>
                  <div class="badge bg-label-secondary rounded-pill">Sudah dialokasikan</div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-xxl-3 col-sm-6">
         <div class="card h-100">
            <div class="card-body">
               <div class="avatar">
                  <div class="avatar-initial bg-label-info rounded-3">
                     <i class="ri-exchange-line ri-24px"></i>
                  </div>
               </div>
               <div class="card-info mt-5">
                  <h5 class="mb-1">{{ $stats['movements_today'] }} hari ini</h5>
                  <p>Pergerakan Stok</p>
                  <div class="badge bg-label-secondary rounded-pill">{{ $stats['movements_month'] }} bulan ini</div>
               </div>
            </div>
         </div>
      </div>

      <!-- Pergerakan stok terbaru -->
      <div class="col-lg-8">
         <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
               <div>
                  <h5 class="mb-1">Pergerakan Stok Terbaru</h5>
                  <p class="mb-0 card-subtitle">Semua pergerakan sah lintas pemilik</p>
               </div>
               <a href="{{ route('stock.index') }}" class="btn btn-sm btn-outline-primary">
                  Lihat Semua
               </a>
            </div>
            <div class="table-responsive">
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
            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
               <a href="{{ route('warehouse.index') }}" class="btn btn-sm btn-primary">
                  <i class="ri-inbox-archive-line me-1"></i>Buka Stok Gudang
               </a>
               <a href="{{ route('lots.index') }}" class="btn btn-sm btn-outline-secondary">
                  <i class="ri-archive-2-line me-1"></i>Stok Lot
               </a>
            </div>
         </div>
      </div>

      <!-- Sebaran komoditas + aktivitas -->
      <div class="col-lg-4">
         <div class="card mb-6">
            <div class="card-header">
               <h5 class="mb-1">Sebaran per Komoditas</h5>
               <p class="mb-0 card-subtitle">Stok tersedia saat ini</p>
            </div>
            <div class="card-body">
               @forelse ($byCommodity as $row)
                  <div class="d-flex justify-content-between align-items-center mb-3">
                     <div>
                        <h6 class="mb-0">{{ $row->label }}</h6>
                        <small class="text-muted">Dipesan: {{ number_format((float) $row->reserved, 2) }} kg</small>
                     </div>
                     <span class="badge bg-label-primary">{{ number_format((float) $row->total, 2) }} kg</span>
                  </div>
               @empty
                  <p class="text-muted mb-0">Belum ada stok tercatat.</p>
               @endforelse
            </div>
         </div>

         <div class="card">
            <div class="card-header">
               <h5 class="mb-1">Aktivitas Terakhir</h5>
               <p class="mb-0 card-subtitle">Riwayat tindakan di sistem</p>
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
                              {{ $activity->user->name ?? 'Sistem' }} ·
                              {{ $activity->created_at->diffForHumans() }}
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
