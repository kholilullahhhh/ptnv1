@extends('layouts/layoutMaster')

@section('title', 'Tambah Grade')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a
                  href="{{ route('commodities.index') }}">Komoditas</a> / <a
                  href="{{ route('grades.index') }}">Grade</a> /</span> Tambah
         </h4>
      </div>

      <div class="row">
         <div class="col-md-8 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Tambah Grade</h5>
                  <a href="{{ route('grades.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  @if ($commodities->isEmpty())
                     <div class="alert alert-warning d-flex align-items-start" role="alert">
                        <i class="ri-alert-line me-2 ri-22px"></i>
                        <div>Belum ada komoditas. Tambahkan <a href="{{ route('commodities.create') }}">komoditas</a>
                           terlebih dahulu.</div>
                     </div>
                  @endif

                  <form action="{{ route('grades.store') }}" method="POST">
                     @csrf
                     <div class="row">
                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="commodity_id">Komoditas <span class="text-danger">*</span></label>
                           <select class="form-select @error('commodity_id') is-invalid @enderror" id="commodity_id"
                              name="commodity_id" required {{ $commodities->isEmpty() ? 'disabled' : '' }}>
                              <option value="">Pilih Komoditas</option>
                              @foreach ($commodities as $commodity)
                                 <option value="{{ $commodity->id }}"
                                    {{ old('commodity_id') == $commodity->id ? 'selected' : '' }}>
                                    {{ $commodity->name }}</option>
                              @endforeach
                           </select>
                           @error('commodity_id')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="code">Kode Grade <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('code') is-invalid @enderror" id="code"
                              name="code" value="{{ old('code') }}" maxlength="20" placeholder="Contoh: A, AB, PB"
                              required>
                           @error('code')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="name">Nama Grade <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                              name="name" value="{{ old('name') }}" placeholder="Contoh: Grade A" required>
                           @error('name')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label" for="min_score">Skor Minimum</label>
                           <input type="number" step="0.01" min="0" max="100"
                              class="form-control @error('min_score') is-invalid @enderror" id="min_score"
                              name="min_score" value="{{ old('min_score') }}">
                           @error('min_score')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label" for="max_score">Skor Maksimum</label>
                           <input type="number" step="0.01" min="0" max="100"
                              class="form-control @error('max_score') is-invalid @enderror" id="max_score"
                              name="max_score" value="{{ old('max_score') }}">
                           @error('max_score')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label" for="sort_order">Urutan Tampil</label>
                           <input type="number" min="0" class="form-control @error('sort_order') is-invalid @enderror"
                              id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}">
                           @error('sort_order')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <div class="form-check form-switch mt-2">
                              <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                 {{ old('is_active', 1) ? 'checked' : '' }}>
                              <label class="form-check-label" for="is_active">Aktif</label>
                           </div>
                        </div>
                     </div>

                     <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2" {{ $commodities->isEmpty() ? 'disabled' : '' }}>
                           Simpan Grade
                        </button>
                        <a href="{{ route('grades.index') }}" class="btn btn-label-secondary">Batal</a>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
