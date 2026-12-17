<div class="card mt-4">
   <div class="card-header border-bottom">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
         <div>
            <h5 class="card-title mb-0"><i class="ri-shield-check-line me-1"></i> Hasil Survei & Verifikasi</h5>
            <small class="text-muted">Data lahan di atas disimpan bersamaan dengan hasil verifikasi ini.</small>
         </div>
         <span class="badge bg-label-primary">{{ $land->land_code }}</span>
      </div>
   </div>
   <div class="card-body">
      <div class="alert alert-info small">
         <i class="ri-information-line me-1"></i>
         Petani hanya mengisi nama lahan. Lengkapi luas, titik lokasi, foto, klon, tahun tanam,
         jumlah tanaman, ketinggian (mdpl), dan batas polygon di sini sebelum menyetujui lahan.
      </div>

      <input type="hidden" name="land_id" value="{{ $land->id }}">

      <div class="row">
         <div class="col-md-4 mb-3">
            <label class="form-label" for="action">Tindakan Verifikasi <span class="text-danger">*</span></label>
            <select class="form-select @error('action') is-invalid @enderror" id="action" name="action" required>
               <option value="">Pilih Tindakan</option>
               <option value="approve" {{ old('action') === 'approve' ? 'selected' : '' }}>Setujui (Terverifikasi)</option>
               <option value="request_revision" {{ old('action') === 'request_revision' ? 'selected' : '' }}>
                  Minta Revisi</option>
               <option value="reject" {{ old('action') === 'reject' ? 'selected' : '' }}>Tolak</option>
            </select>
            @error('action')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-4 mb-3">
            <label class="form-label" for="checked_area">Luas Dicek (ha) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0.01"
               class="form-control @error('checked_area') is-invalid @enderror" id="checked_area" name="checked_area"
               value="{{ old('checked_area', $land->calculated_area_hectare ?? $land->area_hectares) }}" required>
            @error('checked_area')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-4 mb-3">
            <label class="form-label" for="verified_area">Luas Terverifikasi (ha)</label>
            <input type="number" step="0.01" min="0"
               class="form-control @error('verified_area') is-invalid @enderror" id="verified_area" name="verified_area"
               value="{{ old('verified_area') }}">
            <div class="form-text">Kosongkan jika sama dengan luas yang dicek.</div>
            @error('verified_area')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-6 mb-3">
            <label class="form-label" for="coffee_type_observed">Jenis Kopi Diamati</label>
            <input type="text" class="form-control @error('coffee_type_observed') is-invalid @enderror"
               id="coffee_type_observed" name="coffee_type_observed"
               value="{{ old('coffee_type_observed', $land->variety->name ?? '') }}" maxlength="255">
            @error('coffee_type_observed')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-6 mb-3">
            <label class="form-label" for="plant_condition">Kondisi Tanaman</label>
            <input type="text" class="form-control @error('plant_condition') is-invalid @enderror" id="plant_condition"
               name="plant_condition" value="{{ old('plant_condition') }}" maxlength="255"
               placeholder="Contoh: sehat, sebagian terserang jamur">
            @error('plant_condition')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-12 mb-3">
            <label class="form-label" for="report">Laporan Survei <span class="text-danger">*</span></label>
            <textarea class="form-control @error('report') is-invalid @enderror" id="report" name="report" rows="3"
               required>{{ old('report') }}</textarea>
            @error('report')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-6 mb-3">
            <label class="form-label" for="condition_report">Kondisi Lapangan</label>
            <textarea class="form-control @error('condition_report') is-invalid @enderror" id="condition_report"
               name="condition_report" rows="2">{{ old('condition_report') }}</textarea>
            @error('condition_report')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-md-6 mb-3">
            <label class="form-label" for="notes">Catatan Verifikasi</label>
            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
            @error('notes')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="col-12 mb-0">
            <label class="form-label" for="verification_photos">Dokumentasi Survei</label>
            <input type="file" class="form-control @error('verification_photos.*') is-invalid @enderror"
               id="verification_photos" name="verification_photos[]" multiple accept="image/*">
            <div class="form-text">Foto bukti survei (mis. batas lahan aktual). Maks 2MB per foto.</div>
            @error('verification_photos.*')
               <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
         </div>
      </div>
   </div>
</div>
