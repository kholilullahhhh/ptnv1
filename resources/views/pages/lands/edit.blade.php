@extends('layouts/layoutMaster')

@section('title', 'Edit Lahan')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lands.index') }}">Lahan</a> /</span>
            Edit {{ $land->name }}
         </h4>
         <div class="d-flex gap-2">
            <a href="{{ route('lands.show', $land->id) }}" class="btn btn-sm btn-outline-info">
               <i class="ri-eye-line me-1"></i>Detail
            </a>
            <a href="{{ route('lands.index') }}" class="btn btn-sm btn-outline-secondary">
               <i class="ri-arrow-left-line me-1"></i>Kembali
            </a>
         </div>
      </div>

      @include($simple ? 'pages.lands._form-simple' : 'pages.lands._form')
   </div>
@endsection

@section('page-script')
   @if (!$simple)
      @vite(['resources/assets/js/land-map.js'])
   @endif
@endsection
