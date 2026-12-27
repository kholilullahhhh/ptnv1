@extends('layouts/layoutMaster')

@section('title', 'Detail Kelompok Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / Kelompok Petani /</span> {{ $group->name }}
         </h4>
         <div class="d-flex gap-2 flex-wrap">
            @if (auth()->user()->hasPermission('farmer-groups.index', 'update'))
               <a href="{{ route('farmer-groups.edit', $group->id) }}" class="btn btn-primary">
                  <i class="ri-pencil-line me-1"></i> Edit Kelompok
               </a>
            @endif
            <a href="{{ route('farmer-groups.index') }}" class="btn btn-outline-secondary">
               <i class="ri-arrow-left-line me-1"></i> Kembali
            </a>
         </div>
      </div>

      <div class="card mb-4">
         <div class="card-body">
            <div class="row g-4">
               <div class="col-md-4">
                  <div class="d-flex align-items-center gap-3">
                     <div class="avatar avatar-lg">
                        <span class="avatar-initial rounded bg-label-primary">
                           <i class="ri-group-line ri-28px"></i>
                        </span>
                     </div>
                     <div>
                        <h5 class="mb-1">{{ $group->name }}</h5>
                        <div>
                           @if ($group->status === 'active')
                              <span class="badge bg-label-success">Aktif</span>
                           @else
                              <span class="badge bg-label-secondary">Nonaktif</span>
                           @endif
                           <span class="badge bg-label-info">{{ $group->profiles_count }} anggota</span>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-8">
                  <dl class="row mb-0">
                     <dt class="col-sm-4">Ketua Kelompok</dt>
                     <dd class="col-sm-8">
                        @if ($group->leader)
                           <span class="fw-medium">{{ $group->leader->name }}</span>
                           <br><small class="text-muted">{{ $group->leader->email }}</small>
                        @else
                           <span class="badge bg-label-danger">Belum ada ketua</span>
                        @endif
                     </dd>
                     <dt class="col-sm-4">Lokasi</dt>
                     <dd class="col-sm-8">{{ $group->locationLabel() }}</dd>
                     @if ($group->address)
                        <dt class="col-sm-4">Alamat</dt>
                        <dd class="col-sm-8">{{ $group->address }}</dd>
                     @endif
                     @if ($group->phone)
                        <dt class="col-sm-4">Telepon</dt>
                        <dd class="col-sm-8">{{ $group->phone }}</dd>
                     @endif
                     @if ($group->founded_at)
                        <dt class="col-sm-4">Berdiri</dt>
                        <dd class="col-sm-8">{{ $group->founded_at->format('d M Y') }}</dd>
                     @endif
                     @if ($group->notes)
                        <dt class="col-sm-4">Catatan</dt>
                        <dd class="col-sm-8">{{ $group->notes }}</dd>
                     @endif
                  </dl>
               </div>
            </div>
         </div>
      </div>

      <div class="card">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0"><i class="ri-team-line me-1"></i> Anggota Kelompok</h5>
            <span class="badge bg-label-secondary">{{ $members->count() }} petani</span>
         </div>
         <div class="card-body">
            <div class="table-responsive">
               <table class="table table-hover align-middle">
                  <thead>
                     <tr>
                        <th style="width: 50px">#</th>
                        <th>Nama Petani</th>
                        <th>NIK</th>
                        <th>Telepon</th>
                        <th>Bergabung</th>
                        <th class="text-center">Kelengkapan</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse($members as $member)
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                           <td>
                              <span class="fw-medium">{{ $member->user->name ?? '-' }}</span>
                              @if ($group->leader_user_id === $member->user_id)
                                 <span class="badge bg-label-warning ms-1">Ketua</span>
                              @endif
                              @if ($member->user?->email)
                                 <br><small class="text-muted">{{ $member->user->email }}</small>
                              @endif
                           </td>
                           <td><code>{{ $member->nik_display ?? '-' }}</code></td>
                           <td>{{ $member->phone ?? '-' }}</td>
                           <td>{{ $member->joined_at?->format('d M Y') ?? '-' }}</td>
                           <td class="text-center">
                              @if ($member->is_complete)
                                 <span class="badge bg-label-success">Lengkap</span>
                              @else
                                 <span class="badge bg-label-warning">Belum lengkap</span>
                              @endif
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="6" class="text-center py-5">
                              <div class="text-muted">
                                 <i class="ri-team-line ri-3x mb-2"></i>
                                 <p class="mb-0">Belum ada anggota pada kelompok ini.</p>
                              </div>
                           </td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
@endsection
