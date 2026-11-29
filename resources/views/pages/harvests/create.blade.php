@extends('layouts/layoutMaster')

@section('title', 'Catat Panen')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('harvests.index') }}">Panen</a> /</span> Catat</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('harvests.store') }}" method="POST">
               @csrf
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="land_id">Lahan Terverifikasi <span class="text-danger">*</span></label>
                     <select class="form-select @error('land_id') is-invalid @enderror" id="land_id" name="land_id" required>
                        <option value="">Pilih Lahan</option>
                        @foreach ($lands as $land)
                           <option value="{{ $land->id }}" {{ old('land_id') == $land->id ? 'selected' : '' }}>{{ $land->name }} — {{ $land->farmer->name ?? '' }}</option>
                        @endforeach
                     </select>
                     @error('land_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Varietas <span class="text-danger">*</span></label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id" name="variety_id" required>
                        <option value="">Pilih Varietas</option>
                        @foreach ($varieties as $v)
                           <option value="{{ $v->id }}" {{ old('variety_id') == $v->id ? 'selected' : '' }}>{{ $v->name }} ({{ $v->commodity->name ?? '-' }})</option>
                        @endforeach
                     </select>
                     @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="harvest_date">Tanggal Panen <span class="text-danger">*</span></label>
                     <input type="date" class="form-control @error('harvest_date') is-invalid @enderror" id="harvest_date" name="harvest_date" value="{{ old('harvest_date', date('Y-m-d')) }}" required>
                     @error('harvest_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="season">Musim <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('season') is-invalid @enderror" id="season" name="season" value="{{ old('season', date('Y')) }}" placeholder="contoh: 2026-1" required>
                     @error('season')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="quantity_kg">Kuantitas (kg) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0.01" class="form-control @error('quantity_kg') is-invalid @enderror" id="quantity_kg" name="quantity_kg" value="{{ old('quantity_kg') }}" required>
                     @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="notes">Catatan</label>
                     <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                     @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="alert alert-info mb-0"><i class="ri-information-line me-1"></i>Panen akan otomatis membuat <strong>lot</strong> dengan kode unik. Stok lot berubah hanya melalui proses sah.</div>
               <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Simpan Panen</button>
                  <a href="{{ route('harvests.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
