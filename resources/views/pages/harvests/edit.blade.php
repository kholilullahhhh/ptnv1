@extends('layouts/layoutMaster')

@section('title', 'Edit Panen')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('harvests.index') }}">Panen</a> /</span> Edit</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('harvests.update', $harvest->id) }}" method="POST">
               @csrf @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="land_id">Lahan <span class="text-danger">*</span></label>
                     <select class="form-select @error('land_id') is-invalid @enderror" id="land_id" name="land_id" required>
                        @foreach ($lands as $land)
                           <option value="{{ $land->id }}" {{ old('land_id', $harvest->land_id) == $land->id ? 'selected' : '' }}>{{ $land->name }}</option>
                        @endforeach
                     </select>
                     @error('land_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Varietas <span class="text-danger">*</span></label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id" name="variety_id" required>
                        @foreach ($varieties as $v)
                           <option value="{{ $v->id }}" {{ old('variety_id', $harvest->variety_id) == $v->id ? 'selected' : '' }}>{{ $v->name }} ({{ $v->commodity->name ?? '-' }})</option>
                        @endforeach
                     </select>
                     @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="harvest_date">Tanggal Panen <span class="text-danger">*</span></label>
                     <input type="date" class="form-control @error('harvest_date') is-invalid @enderror" id="harvest_date" name="harvest_date" value="{{ old('harvest_date', $harvest->harvest_date?->format('Y-m-d')) }}" required>
                     @error('harvest_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="season">Musim <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('season') is-invalid @enderror" id="season" name="season" value="{{ old('season', $harvest->season) }}" required>
                     @error('season')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label">Kuantitas (kg)</label>
                     <input type="text" class="form-control" value="{{ number_format((float)$harvest->quantity_kg, 2) }}" disabled>
                     <div class="form-text">Kuantitas tidak dapat diubah setelah lot dibuat.</div>
                  </div>
                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="notes">Catatan</label>
                     <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $harvest->notes) }}</textarea>
                     @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                  <a href="{{ route('harvests.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
