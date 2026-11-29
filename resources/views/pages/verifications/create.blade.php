@extends('layouts/layoutMaster')

@section('title', 'Buat Verifikasi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('verifications.index') }}">Verifikasi</a> /</span> Buat</h4>
      </div>
      <div class="card">
         <div class="card-body">
            @if ($lands->isEmpty())
               <div class="alert alert-warning mb-0">Tidak ada lahan yang dapat diverifikasi saat ini.</div>
            @else
               <form action="{{ route('verifications.store') }}" method="POST">
                  @csrf
                  <div class="row">
                     <div class="col-md-6 mb-3">
                        <label class="form-label" for="land_id">Lahan <span class="text-danger">*</span></label>
                        <select class="form-select @error('land_id') is-invalid @enderror" id="land_id" name="land_id" required>
                           <option value="">Pilih Lahan</option>
                           @foreach ($lands as $land)
                              <option value="{{ $land->id }}" {{ old('land_id') == $land->id ? 'selected' : '' }}>{{ $land->name }} — {{ $land->farmer->name ?? '-' }}</option>
                           @endforeach
                        </select>
                        @error('land_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-6 mb-3">
                        <label class="form-label" for="action">Tindakan <span class="text-danger">*</span></label>
                        <select class="form-select @error('action') is-invalid @enderror" id="action" name="action" required>
                           <option value="">Pilih Tindakan</option>
                           <option value="approve" {{ old('action') == 'approve' ? 'selected' : '' }}>Setujui (Verified)</option>
                           <option value="reject" {{ old('action') == 'reject' ? 'selected' : '' }}>Tolak</option>
                           <option value="request_revision" {{ old('action') == 'request_revision' ? 'selected' : '' }}>Minta Revisi</option>
                        </select>
                        @error('action')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-4 mb-3">
                        <label class="form-label" for="checked_area">Luas Dicek (ha) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" class="form-control @error('checked_area') is-invalid @enderror" id="checked_area" name="checked_area" value="{{ old('checked_area') }}" required>
                        @error('checked_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-4 mb-3">
                        <label class="form-label" for="verified_area">Luas Terverifikasi (ha)</label>
                        <input type="number" step="0.01" min="0" class="form-control @error('verified_area') is-invalid @enderror" id="verified_area" name="verified_area" value="{{ old('verified_area') }}">
                        @error('verified_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-4 mb-3">
                        <label class="form-label" for="plant_condition">Kondisi Tanaman</label>
                        <input type="text" class="form-control @error('plant_condition') is-invalid @enderror" id="plant_condition" name="plant_condition" value="{{ old('plant_condition') }}">
                        @error('plant_condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-12 mb-3">
                        <label class="form-label" for="report">Laporan Survei <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('report') is-invalid @enderror" id="report" name="report" rows="3" required>{{ old('report') }}</textarea>
                        @error('report')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                     <div class="col-md-12 mb-3">
                        <label class="form-label" for="notes">Catatan Verifikasi</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                  </div>
                  <div class="mt-3">
                     <button type="submit" class="btn btn-primary me-2">Simpan Verifikasi</button>
                     <a href="{{ route('verifications.index') }}" class="btn btn-label-secondary">Batal</a>
                  </div>
               </form>
            @endif
         </div>
      </div>
   </div>
@endsection
