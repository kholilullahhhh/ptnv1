@extends('layouts/layoutMaster')

@section('title', 'Edit Kelompok Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data /
               <a href="{{ route('farmer-groups.index') }}">Kelompok Petani</a> /</span> Edit
         </h4>
      </div>

      <div class="row">
         <div class="col-md-10 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Edit Kelompok Petani</h5>
                  <a href="{{ route('farmer-groups.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  <div class="d-flex flex-wrap gap-2 mb-4">
                     <span class="badge bg-label-info">{{ $group->profiles()->count() }} anggota</span>
                     @if ($group->status === 'active')
                        <span class="badge bg-label-success">Aktif</span>
                     @else
                        <span class="badge bg-label-secondary">Nonaktif</span>
                     @endif
                  </div>
                  @include('pages.farmer-groups._form', ['group' => $group])
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
