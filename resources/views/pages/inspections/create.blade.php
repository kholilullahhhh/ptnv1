@extends('layouts/layoutMaster')

@section('title', 'Catat Inspeksi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('inspections.index') }}">Inspeksi</a> /</span> Catat</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('inspections.store') }}" method="POST">
               @csrf
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="lot_id">Lot <span class="text-danger">*</span></label>
                     <select class="form-select @error('lot_id') is-invalid @enderror" id="lot_id" name="lot_id" required>
                        <option value="">Pilih Lot</option>
                        @foreach ($lots as $lot)
                           <option value="{{ $lot->id }}" {{ old('lot_id') == $lot->id ? 'selected' : '' }}>{{ $lot->code }} — {{ $lot->owner->name ?? '-' }} ({{ $lot->commodity->name ?? '-' }})</option>
                        @endforeach
                     </select>
                     @error('lot_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="total_score">Skor Total <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0" max="100" class="form-control @error('total_score') is-invalid @enderror" id="total_score" name="total_score" value="{{ old('total_score') }}" required>
                     @error('total_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="moisture_content">Moisture (%)</label>
                     <input type="number" step="0.01" min="0" max="100" class="form-control @error('moisture_content') is-invalid @enderror" id="moisture_content" name="moisture_content" value="{{ old('moisture_content') }}">
                     @error('moisture_content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="defect_count">Defect Count</label>
                     <input type="number" min="0" class="form-control @error('defect_count') is-invalid @enderror" id="defect_count" name="defect_count" value="{{ old('defect_count', 0) }}">
                     @error('defect_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-9 mb-3">
                     <label class="form-label" for="cup_notes">Cup Notes</label>
                     <input type="text" class="form-control @error('cup_notes') is-invalid @enderror" id="cup_notes" name="cup_notes" value="{{ old('cup_notes') }}">
                     @error('cup_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="notes">Catatan</label>
                     <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                     @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="alert alert-info mb-0"><i class="ri-information-line me-1"></i>Admin/collector final: grade lot diperbarui otomatis dari rentang skor komoditas. Farmer/pengaju lain: status pending sampai difinalkan.</div>
               <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Simpan Inspeksi</button>
                  <a href="{{ route('inspections.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
