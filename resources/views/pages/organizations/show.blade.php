@extends('layouts/layoutMaster')

@section('title', 'Detail Organisasi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a
                  href="{{ route('organizations.index') }}">Organisasi</a> /</span> Detail
         </h4>
         <div class="d-flex gap-2">
            <a href="{{ route('organizations.edit', $organization->id) }}" class="btn btn-outline-primary">
               <i class="ri-pencil-line me-1"></i> Edit
            </a>
            <a href="{{ route('organizations.index') }}" class="btn btn-label-secondary">
               <i class="ri-arrow-left-line me-1"></i> Kembali
            </a>
         </div>
      </div>

      <div class="row">
         <div class="col-md-8">
            <div class="card mb-6">
               <div class="card-header">
                  <h5 class="mb-0">Informasi Organisasi</h5>
               </div>
               <div class="card-body">
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Nama</div>
                     <div class="col-sm-8 fw-bold">{{ $organization->name }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Nama Legal</div>
                     <div class="col-sm-8">{{ $organization->legal_name ?? '-' }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Jenis</div>
                     <div class="col-sm-8">
                        @if ($organization->type === 'kelompok')
                           <span class="badge bg-label-warning">Kelompok</span>
                        @elseif ($organization->type === 'cooperative')
                           <span class="badge bg-label-success">Koperasi</span>
                        @elseif ($organization->type === 'prosesor')
                           <span class="badge bg-label-info">Prosesor</span>
                        @else
                           <span class="badge bg-label-primary">Eksportir</span>
                        @endif
                     </div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">NPWP</div>
                     <div class="col-sm-8">{{ $organization->npwp ?? '-' }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Email</div>
                     <div class="col-sm-8">{{ $organization->email ?? '-' }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Telepon</div>
                     <div class="col-sm-8">{{ $organization->phone ?? '-' }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Alamat</div>
                     <div class="col-sm-8">{{ $organization->address ?? '-' }}</div>
                  </div>
                  <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Status</div>
                     <div class="col-sm-8">
                        @if ($organization->status === 'active')
                           <span class="badge bg-success">Aktif</span>
                        @else
                           <span class="badge bg-secondary">Non-Aktif</span>
                        @endif
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-sm-4 text-muted">Terdaftar</div>
                     <div class="col-sm-8">{{ $organization->created_at->format('d M Y H:i') }}</div>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-md-4">
            <div class="card">
               <div class="card-header">
                  <h5 class="mb-0">User Penghubung</h5>
               </div>
               <div class="card-body">
                  @if ($organization->user)
                     <div class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-lg me-3">
                           <span class="avatar-initial rounded-circle bg-label-primary">
                              <i class="ri-user-line ri-22px"></i>
                           </span>
                        </div>
                        <div>
                           <h6 class="mb-0">{{ $organization->user->name }}</h6>
                           <small class="text-muted">{{ $organization->user->email }}</small>
                        </div>
                     </div>
                     <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Role</span>
                        <span class="badge bg-label-primary">{{ $organization->user->role->name ?? '-' }}</span>
                     </div>
                     <div class="d-flex justify-content-between">
                        <span class="text-muted">Bergabung</span>
                        <small>{{ $organization->user->created_at->format('d M Y') }}</small>
                     </div>
                  @else
                     <p class="text-muted mb-0">Tidak ada user terhubung.</p>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
