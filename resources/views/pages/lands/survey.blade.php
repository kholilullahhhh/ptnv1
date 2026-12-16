@extends('layouts/layoutMaster')

@section('title', 'Lengkapi & Verifikasi Lahan')

@section('content')
   @php
      $statusClasses = [
          'draft' => 'bg-label-warning',
          'submitted' => 'bg-label-warning',
          'verified' => 'bg-label-success',
          'rejected' => 'bg-label-danger',
          'revision' => 'bg-label-info',
      ];
      $cls = $statusClasses[$land->status] ?? 'bg-label-secondary';
   @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
         <div>
            <h4 class="fw-bold mb-1">
               <span class="text-muted fw-light">Lahan & Produksi /
                  <a href="{{ route('lands.index') }}">Lahan</a> /</span>
               Lengkapi & Verifikasi
            </h4>
            <div class="d-flex align-items-center flex-wrap gap-2">
               <span class="badge {{ $cls }}">{{ $land->status_label }}</span>
               <span class="badge bg-label-primary">{{ $land->land_code }}</span>
               <span class="text-muted small">Petani: {{ $land->farmer->name ?? '-' }}</span>
            </div>
         </div>
         <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('lands.show', $land->id) }}" class="btn btn-sm btn-outline-info">
               <i class="ri-eye-line me-1"></i>Detail
            </a>
            <a href="{{ route('lands.index') }}" class="btn btn-sm btn-outline-secondary">
               <i class="ri-arrow-left-line me-1"></i>Kembali
            </a>
         </div>
      </div>

      <div class="alert alert-primary">
         <div class="d-flex gap-2">
            <i class="ri-user-star-line ri-lg"></i>
            <div>
               <strong>Anda mengambil tugas survei lahan ini.</strong>
               <div class="small mb-0">
                  Lengkapi data yang belum diisi petani (luas, titik lokasi, foto, klon, tahun tanam, jumlah tanaman, ketinggian, batas lahan),
                  lalu catat hasil verifikasi di bagian bawah. Jika lahan sudah ditangani collector lain,
                  sistem akan menolak pengambilan tugas.
               </div>
            </div>
         </div>
      </div>

      @include('pages.lands._form', [
          'land' => $land,
          'varieties' => $varieties,
          'survey' => true,
          'formAction' => route('lands.survey.store', $land->id),
          'formMethod' => 'POST',
          'submitLabel' => 'Simpan & Verifikasi',
      ])
   </div>
@endsection

@section('page-script')
   @vite(['resources/assets/js/land-map.js'])
@endsection
