@php
   $isEdit = isset($land);
   $owner = $land->farmer ?? auth()->user();
@endphp

<form id="farmerLandForm" action="{{ $isEdit ? route('lands.update', $land->id) : route('lands.store') }}"
   method="POST">
   @csrf
   @if ($isEdit)
      @method('PUT')
   @endif

   @if (!$isEdit)
      <input type="hidden" name="farmer_id" value="{{ $owner->id }}">
   @endif

   <div class="row g-4">
      <div class="col-lg-8">
         <div class="card">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-file-list-3-line me-1"></i> Data Lahan Saya</h5>
               <small class="text-muted">Cukup isi nama lahan. Collector akan melengkapi sisanya dan memverifikasi.</small>
            </div>
            <div class="card-body">
               <div class="alert alert-success small">
                  <i class="ri-information-line me-1"></i>
                  Cukup isi <strong>nama lahan</strong>. Perkiraan luas, titik lokasi, dan foto akan
                  dilengkapi collector saat verifikasi lapangan.
               </div>

               <div class="row">
                  <div class="col-12 mb-3">
                     <label class="form-label">Petani</label>
                     <input type="text" class="form-control" value="{{ $owner->name ?? '-' }}" readonly>
                  </div>

                  <div class="col-12 mb-0">
                     <label class="form-label" for="name">Nama Lahan <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name', $land->name ?? '') }}" maxlength="255" required
                        placeholder="Contoh: Kebun belakang rumah">
                     <div class="form-text">Nama yang mudah Anda kenali sendiri.</div>
                     @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div class="col-lg-4">
         <div class="card h-100">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-user-star-line me-1"></i> Apa Selanjutnya?</h5>
            </div>
            <div class="card-body">
               <ol class="ps-3 mb-3 small">
                  <li class="mb-2">Simpan data lahan ini.</li>
                  <li class="mb-2">Lahan otomatis masuk daftar tugas collector.</li>
                  <li class="mb-2">Collector datang/menghubungi untuk mengukur luas & batas, mengambil titik lokasi dan foto, lalu melengkapi data lainnya.</li>
                  <li>Setelah diverifikasi, lahan berstatus <strong>Terverifikasi</strong>.</li>
               </ol>
               <div class="alert alert-warning small mb-0">
                  <i class="ri-alert-line me-1"></i>
                  Data yang sudah dikirim tidak dapat diubah saat collector sedang memeriksa. Tunggu hingga
                  verifikasi selesai atau collector meminta revisi.
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="d-flex justify-content-end flex-wrap gap-2 mt-4">
      <a href="{{ route('lands.index') }}" class="btn btn-label-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">
         <i class="ri-send-plane-line me-1"></i> Simpan & Ajukan Verifikasi
      </button>
   </div>
</form>
