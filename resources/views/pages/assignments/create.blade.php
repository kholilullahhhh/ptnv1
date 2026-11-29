@extends('layouts/layoutMaster')

@section('title', 'Buat Penugasan')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('assignments.index') }}">Penugasan</a> /</span> Buat</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('assignments.store') }}" method="POST">
               @csrf
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="land_id">Lahan (Submitted) <span class="text-danger">*</span></label>
                     <select class="form-select @error('land_id') is-invalid @enderror" id="land_id" name="land_id" required>
                        <option value="">Pilih Lahan</option>
                        @foreach ($lands as $land)
                           <option value="{{ $land->id }}" {{ old('land_id') == $land->id ? 'selected' : '' }}>
                              {{ $land->name }} — {{ $land->farmer->name ?? '-' }}
                           </option>
                        @endforeach
                     </select>
                     @error('land_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="collector_id">Collector <span class="text-danger">*</span></label>
                     <select class="form-select @error('collector_id') is-invalid @enderror" id="collector_id" name="collector_id" required>
                        <option value="">Pilih Collector</option>
                        @foreach ($collectors as $collector)
                           <option value="{{ $collector->id }}" {{ old('collector_id') == $collector->id ? 'selected' : '' }}>{{ $collector->name }} ({{ $collector->email }})</option>
                        @endforeach
                     </select>
                     @error('collector_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="mt-3">
                  <button type="submit" class="btn btn-primary me-2">Simpan Penugasan</button>
                  <a href="{{ route('assignments.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
