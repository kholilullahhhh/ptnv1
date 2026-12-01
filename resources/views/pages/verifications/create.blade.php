@extends('layouts/layoutMaster')

@section('title', 'Buat Verifikasi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi / <a
                  href="{{ route('verifications.index') }}">Verifikasi</a> /</span> Buat
         </h4>
         <a href="{{ route('verifications.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="ri-arrow-left-line me-1"></i>Kembali
         </a>
      </div>

      @if ($lands->isEmpty())
         <div class="alert alert-warning mb-0">
            <i class="ri-alert-line me-1"></i>
            Tidak ada lahan yang dapat diverifikasi saat ini. Pastikan collector memiliki penugasan aktif.
         </div>
      @else
         <div class="row g-4">
            <div class="col-xl-5">
               <div class="card h-100">
                  <div class="card-header border-bottom">
                     <h5 class="card-title mb-0"><i class="ri-shield-check-line me-1"></i> Form Hasil Survei</h5>
                  </div>
                  <div class="card-body">
                     <form action="{{ route('verifications.store') }}" method="POST" enctype="multipart/form-data"
                        id="verificationForm">
                        @csrf
                        <div class="row">
                           <div class="col-12 mb-3">
                              <label class="form-label" for="land_id">Lahan <span class="text-danger">*</span></label>
                              <select class="form-select @error('land_id') is-invalid @enderror" id="land_id"
                                 name="land_id" required>
                                 <option value="">Pilih Lahan</option>
                                 @foreach ($lands as $land)
                                    <option value="{{ $land->id }}"
                                       {{ (string) old('land_id', request('land_id')) === (string) $land->id ? 'selected' : '' }}>
                                       {{ $land->name }} — {{ $land->farmer->name ?? '-' }}
                                       ({{ number_format((float) $land->display_area_hectare, 2, ',', '.') }} ha)
                                    </option>
                                 @endforeach
                              </select>
                              @error('land_id')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12 mb-3">
                              <label class="form-label" for="action">Tindakan <span class="text-danger">*</span></label>
                              <select class="form-select @error('action') is-invalid @enderror" id="action"
                                 name="action" required>
                                 <option value="">Pilih Tindakan</option>
                                 <option value="approve" {{ old('action') == 'approve' ? 'selected' : '' }}>
                                    Setujui (Verified)</option>
                                 <option value="reject" {{ old('action') == 'reject' ? 'selected' : '' }}>Tolak
                                 </option>
                                 <option value="request_revision"
                                    {{ old('action') == 'request_revision' ? 'selected' : '' }}>Minta Revisi</option>
                              </select>
                              @error('action')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="checked_area">Luas Dicek (ha) <span
                                    class="text-danger">*</span></label>
                              <input type="number" step="0.01" min="0.01"
                                 class="form-control @error('checked_area') is-invalid @enderror" id="checked_area"
                                 name="checked_area" value="{{ old('checked_area') }}" required>
                              @error('checked_area')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>
                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="verified_area">Luas Terverifikasi (ha)</label>
                              <input type="number" step="0.01" min="0"
                                 class="form-control @error('verified_area') is-invalid @enderror" id="verified_area"
                                 name="verified_area" value="{{ old('verified_area') }}">
                              @error('verified_area')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="coffee_type_observed">Jenis Kopi Diamati</label>
                              <input type="text" class="form-control @error('coffee_type_observed') is-invalid @enderror"
                                 id="coffee_type_observed" name="coffee_type_observed"
                                 value="{{ old('coffee_type_observed') }}" maxlength="255">
                              @error('coffee_type_observed')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>
                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="plant_condition">Kondisi Tanaman</label>
                              <input type="text" class="form-control @error('plant_condition') is-invalid @enderror"
                                 id="plant_condition" name="plant_condition"
                                 value="{{ old('plant_condition') }}" maxlength="255">
                              @error('plant_condition')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12 mb-3">
                              <label class="form-label" for="report">Laporan Survei <span
                                    class="text-danger">*</span></label>
                              <textarea class="form-control @error('report') is-invalid @enderror" id="report"
                                 name="report" rows="3" required>{{ old('report') }}</textarea>
                              @error('report')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12 mb-3">
                              <label class="form-label" for="condition_report">Kondisi Lapangan</label>
                              <textarea class="form-control @error('condition_report') is-invalid @enderror"
                                 id="condition_report" name="condition_report" rows="2">{{ old('condition_report') }}</textarea>
                              @error('condition_report')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12 mb-3">
                              <label class="form-label" for="notes">Catatan Verifikasi</label>
                              <textarea class="form-control @error('notes') is-invalid @enderror" id="notes"
                                 name="notes" rows="2">{{ old('notes') }}</textarea>
                              @error('notes')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>

                           <div class="col-12 mb-3">
                              <label class="form-label" for="photos">Dokumentasi Lapangan</label>
                              <input type="file" class="form-control @error('photos.*') is-invalid @enderror"
                                 id="photos" name="photos[]" multiple accept="image/*">
                              <div class="form-text">Unggah foto kondisi lahan/batas lahan. Maks 2MB per foto.</div>
                              @error('photos.*')
                                 <div class="invalid-feedback d-block">{{ $message }}</div>
                              @enderror
                           </div>
                        </div>

                        <div class="d-flex gap-2">
                           <button type="submit" class="btn btn-primary">
                              <i class="ri-save-3-line me-1"></i>Simpan Verifikasi
                           </button>
                           <a href="{{ route('verifications.index') }}" class="btn btn-label-secondary">Batal</a>
                        </div>
                     </form>
                  </div>
               </div>
            </div>

            <div class="col-xl-7">
               <div class="card h-100">
                  <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                     <div>
                        <h5 class="card-title mb-0"><i class="ri-map-2-line me-1"></i> Peta Lahan Tugas Survei</h5>
                        <small class="text-muted">Klik polygon untuk memilih lahan yang akan diverifikasi.</small>
                     </div>
                     <div class="land-legend">
                        <span class="land-legend-item"><span class="land-legend-swatch"
                              style="color:#FFC107"></span>Pending</span>
                        <span class="land-legend-item"><span class="land-legend-swatch"
                              style="color:#28A745"></span>Verified</span>
                        <span class="land-legend-item"><span class="land-legend-swatch"
                              style="color:#DC3545"></span>Rejected</span>
                        <span class="land-legend-item"><span class="land-legend-swatch"
                              style="color:#FD7E14"></span>Revisi</span>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="land-map-wrapper mb-3">
                        <div id="verification-map" class="land-map"></div>
                     </div>
                     <div id="verification-land-info" class="border rounded p-3">
                        <div class="text-muted small">Pilih lahan pada peta atau dropdown untuk melihat detail.</div>
                     </div>
                     <div class="alert alert-info mt-3 mb-0 small">
                        <i class="ri-information-line me-1"></i>
                        Bandingkan batas polygon dengan kondisi lapangan. Collector hanya dapat mengakses lahan yang
                        ditugaskan kepadanya.
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <script type="application/json" id="verification-lands-data">@json($mapLands)</script>
      @endif
   </div>
@endsection

@section('page-script')
   @vite(['resources/assets/js/land-map.js'])
@endsection
