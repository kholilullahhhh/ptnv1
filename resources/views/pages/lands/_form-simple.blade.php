@php
   $isEdit = isset($land);
   $owner = $land->farmer ?? auth()->user();
   $latitudeValue = old('latitude', $land->latitude ?? '');
   $longitudeValue = old('longitude', $land->longitude ?? '');
   $areaValue = old('area_hectares', $land->area_hectares ?? '');
@endphp

<form id="farmerLandForm" action="{{ $isEdit ? route('lands.update', $land->id) : route('lands.store') }}"
   method="POST" enctype="multipart/form-data">
   @csrf
   @if ($isEdit)
      @method('PUT')
   @endif

   @if (!$isEdit)
      <input type="hidden" name="farmer_id" value="{{ $owner->id }}">
   @endif
   <input type="hidden" name="latitude" id="latitude" value="{{ $latitudeValue }}">
   <input type="hidden" name="longitude" id="longitude" value="{{ $longitudeValue }}">

   <div class="row g-4">
      <div class="col-lg-8">
         <div class="card">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-file-list-3-line me-1"></i> Data Lahan Saya</h5>
               <small class="text-muted">Cukup isi tiga hal. Collector akan melengkapi dan memverifikasi.</small>
            </div>
            <div class="card-body">
               <div class="alert alert-success small">
                  <i class="ri-information-line me-1"></i>
                  Anda tidak perlu menggambar batas lahan, memilih varietas, atau menghitung jumlah tanaman.
                  Cukup isi <strong>nama lahan</strong>, <strong>perkiraan luas</strong>, dan <strong>titik lokasi</strong>.
               </div>

               <div class="row">
                  <div class="col-12 mb-3">
                     <label class="form-label">Petani</label>
                     <input type="text" class="form-control" value="{{ $owner->name ?? '-' }}" readonly>
                  </div>

                  <div class="col-12 mb-3">
                     <label class="form-label" for="name">Nama Lahan <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name', $land->name ?? '') }}" maxlength="255" required
                        placeholder="Contoh: Kebun belakang rumah">
                     <div class="form-text">Nama yang mudah Anda kenali sendiri.</div>
                     @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="area_hectares">Perkiraan Luas (ha) <span
                           class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0.01"
                        class="form-control @error('area_hectares') is-invalid @enderror" id="area_hectares"
                        name="area_hectares" value="{{ $areaValue }}" required placeholder="Contoh: 0.5">
                     <div class="form-text">Tidak perlu tepat — collector akan mengukur ulang.</div>
                     @error('area_hectares')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label">Titik Lokasi</label>
                     <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary flex-grow-1" id="farmer-gps-button">
                           <i class="ri-crosshair-2-line me-1"></i> Lokasi Saya
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="farmer-gps-clear"
                           title="Hapus titik lokasi">
                           <i class="ri-close-line"></i>
                        </button>
                     </div>
                     <div class="form-text mb-0" id="farmer-gps-status">Belum ada titik lokasi (opsional).</div>
                     <a href="#" class="small d-none" id="farmer-gps-link" target="_blank" rel="noopener">
                        Lihat titik di peta
                     </a>
                  </div>

                  <div class="col-12 mb-0">
                     <label class="form-label" for="photos">Foto Lahan (opsional)</label>
                     <input type="file" class="form-control @error('photos.*') is-invalid @enderror" id="photos"
                        name="photos[]" multiple accept="image/*">
                     <div class="form-text">Bisa pilih beberapa foto. Maks 2MB per foto.</div>
                     @error('photos.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                     @enderror
                  </div>

                  @if ($isEdit && !empty($land->photos))
                     <div class="col-12 mt-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <div class="d-flex flex-wrap gap-2">
                           @foreach ($land->photos as $photo)
                              <a href="{{ asset('storage/' . $photo) }}" target="_blank" rel="noopener">
                                 <img src="{{ asset('storage/' . $photo) }}" alt="Foto lahan" class="rounded"
                                    style="height:72px;width:auto;object-fit:cover;">
                              </a>
                           @endforeach
                        </div>
                     </div>
                  @endif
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
                  <li class="mb-2">Collector datang/menghubungi untuk mengukur batas dan melengkapi data.</li>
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

<script>
   document.addEventListener('DOMContentLoaded', function() {
      const latInput = document.getElementById('latitude');
      const lngInput = document.getElementById('longitude');
      const button = document.getElementById('farmer-gps-button');
      const clearButton = document.getElementById('farmer-gps-clear');
      const status = document.getElementById('farmer-gps-status');
      const link = document.getElementById('farmer-gps-link');

      function render() {
         const lat = parseFloat(latInput?.value || 'NaN');
         const lng = parseFloat(lngInput?.value || 'NaN');
         const hasPoint = !Number.isNaN(lat) && !Number.isNaN(lng);

         if (!status) {
            return;
         }

         if (hasPoint) {
            status.textContent = 'Titik tersimpan: ' + lat.toFixed(6) + ', ' + lng.toFixed(6);
            if (link) {
               link.href = 'https://www.openstreetmap.org/?mlat=' + lat + '&mlon=' + lng + '#map=18/' + lat + '/' + lng;
               link.classList.remove('d-none');
            }
         } else {
            status.textContent = 'Belum ada titik lokasi (opsional).';
            link?.classList.add('d-none');
         }
      }

      button?.addEventListener('click', function() {
         if (!navigator.geolocation) {
            status.textContent = 'Perangkat ini tidak mendukung GPS. Titik lokasi dilewati.';
            return;
         }

         button.disabled = true;
         button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari…';

         navigator.geolocation.getCurrentPosition(
            function(position) {
               latInput.value = position.coords.latitude.toFixed(7);
               lngInput.value = position.coords.longitude.toFixed(7);
               render();
               button.disabled = false;
               button.innerHTML = '<i class="ri-crosshair-2-line me-1"></i> Perbarui Lokasi';
            },
            function() {
               status.textContent = 'Lokasi tidak dapat diambil. Anda tetap bisa menyimpan tanpa titik lokasi.';
               button.disabled = false;
               button.innerHTML = '<i class="ri-crosshair-2-line me-1"></i> Lokasi Saya';
            },
            { enableHighAccuracy: true, timeout: 15000 }
         );
      });

      clearButton?.addEventListener('click', function() {
         latInput.value = '';
         lngInput.value = '';
         render();
      });

      render();
   });
</script>
