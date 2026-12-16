@php
   $isEdit = isset($land);
   $availableFarmers = $farmers ?? collect();
   $owner = $land->farmer ?? ($availableFarmers->first() ?? auth()->user());
   $ownerId = old('farmer_id', $land->farmer_id ?? ($availableFarmers->first()->id ?? auth()->id()));
   $boundaryValue = old('boundary_geojson', $land->boundary_geojson ?? null);
   $areaValue = old('area_hectares', $land->area_hectares ?? '');
   $latitudeValue = old('latitude', $land->latitude ?? '');
   $longitudeValue = old('longitude', $land->longitude ?? '');
   $hasBoundary = ! empty($boundaryValue);
   $formAction = $formAction ?? ($isEdit ? route('lands.update', $land->id) : route('lands.store'));
   $formMethod = $formMethod ?? ($isEdit ? 'PUT' : 'POST');
   $submitLabel = $submitLabel ?? 'Preview & Simpan';
@endphp

<script type="application/json" id="land-boundary-data">@json($boundaryValue)</script>

<form id="landForm" action="{{ $formAction }}" method="POST"
   enctype="multipart/form-data">
   @csrf
   @if ($formMethod === 'PUT')
      @method('PUT')
   @endif

   <input type="hidden" name="latitude" id="latitude" value="{{ $latitudeValue }}">
   <input type="hidden" name="longitude" id="longitude" value="{{ $longitudeValue }}">
   <input type="hidden" name="boundary_geojson" id="boundary_geojson"
      value="{{ is_array($boundaryValue) ? json_encode($boundaryValue) : $boundaryValue }}">

   <div class="row g-4">
      <div class="col-xl-5">
         <div class="card h-100">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-file-list-3-line me-1"></i> Informasi Lahan</h5>
            </div>
            <div class="card-body">
               <div class="row">
                  @if ($isEdit)
                     <div class="col-12 mb-3">
                        <label class="form-label">Pemilik Lahan</label>
                        <input type="text" class="form-control" value="{{ $owner->name ?? '-' }}" readonly>
                        <div class="form-text">Kepemilikan lahan tidak dapat dipindahkan.</div>
                     </div>
                  @elseif (isset($farmers) && $farmers->count() > 1)
                     <div class="col-12 mb-3">
                        <label class="form-label" for="farmer_id">Petani <span class="text-danger">*</span></label>
                        <select class="form-select @error('farmer_id') is-invalid @enderror" id="farmer_id"
                           name="farmer_id" required>
                           <option value="">Pilih Petani</option>
                           @foreach ($farmers as $farmer)
                              <option value="{{ $farmer->id }}"
                                 {{ (string) old('farmer_id') === (string) $farmer->id ? 'selected' : '' }}>
                                 {{ $farmer->name }} ({{ $farmer->email }})
                              </option>
                           @endforeach
                        </select>
                        @error('farmer_id')
                           <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>
                  @else
                     <input type="hidden" name="farmer_id" id="farmer_id" value="{{ $ownerId }}">
                     <div class="col-12 mb-3">
                        <label class="form-label">Petani</label>
                        <input type="text" class="form-control" value="{{ $owner->name ?? auth()->user()->name }}"
                           readonly>
                        <span class="d-none" id="owner-label">{{ $owner->name ?? auth()->user()->name }}</span>
                     </div>
                  @endif

                  @if (isset($farmers) && $farmers->count() > 1)
                     <span class="d-none" id="owner-label">{{ $owner->name ?? '-' }}</span>
                  @endif

                  <div class="col-12 mb-3">
                     <label class="form-label" for="name">Nama Lahan <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name', $land->name ?? '') }}" maxlength="255" required>
                     @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-12 mb-3">
                     <label class="form-label" for="address">Alamat / Lokasi</label>
                     <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                        rows="2" maxlength="2000">{{ old('address', $land->address ?? '') }}</textarea>
                     @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Jenis Kopi</label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id"
                        name="variety_id">
                        <option value="">Pilih Klon</option>
                        @foreach ($varieties as $variety)
                           <option value="{{ $variety->id }}"
                              {{ (string) old('variety_id', $land->variety_id ?? '') === (string) $variety->id ? 'selected' : '' }}>
                              {{ $variety->name }} ({{ $variety->commodity->name ?? '-' }})
                           </option>
                        @endforeach
                     </select>
                     @error('variety_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="planting_year">Tahun Tanam</label>
                     <input type="number" min="1900" max="{{ date('Y') }}"
                        class="form-control @error('planting_year') is-invalid @enderror" id="planting_year"
                        name="planting_year" value="{{ old('planting_year', $land->planting_year ?? '') }}">
                     @error('planting_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="plant_count">Jumlah Tanaman</label>
                     <input type="number" min="0" step="1"
                        class="form-control @error('plant_count') is-invalid @enderror" id="plant_count"
                        name="plant_count" value="{{ old('plant_count', $land->plant_count ?? '') }}">
                     <div class="form-text">Opsional, isi jika data jumlah tanaman tersedia.</div>
                     @error('plant_count')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="altitude_mdpl">Ketinggian (mdpl)</label>
                     <input type="number" min="0" max="5000" step="1"
                        class="form-control @error('altitude_mdpl') is-invalid @enderror" id="altitude_mdpl"
                        name="altitude_mdpl" value="{{ old('altitude_mdpl', $land->altitude_mdpl ?? '') }}"
                        placeholder="Contoh: 850">
                     <div class="form-text">Ketinggian lahan di atas permukaan laut (meter). Diisi collector saat survei bila belum ada.</div>
                     @error('altitude_mdpl')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="area_hectares">Luas (ha) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0"
                        class="form-control @error('area_hectares') is-invalid @enderror" id="area_hectares"
                        name="area_hectares" value="{{ $areaValue }}" data-initial-area="{{ $areaValue }}" required>
                     <div class="form-text" id="area-helper">
                        @if ($hasBoundary)
                           Luas dihitung otomatis dari polygon batas lahan.
                        @else
                           Isi luas perkiraan, atau gambar batas lahan agar luas dihitung otomatis.
                        @endif
                     </div>
                     @error('area_hectares')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-12 mb-3">
                     <label class="form-label" for="description">Deskripsi</label>
                     <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="2" maxlength="5000">{{ old('description', $land->description ?? '') }}</textarea>
                     @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>

                  <div class="col-12 mb-3">
                     <label class="form-label" for="photos">Foto Lahan</label>
                     <input type="file" class="form-control @error('photos.*') is-invalid @enderror" id="photos"
                        name="photos[]" multiple accept="image/*">
                     <div class="form-text">Bisa pilih beberapa foto. Maks 2MB per foto.</div>
                     @error('photos.*')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                     @enderror
                  </div>

                  @if ($isEdit && ! empty($land->photos))
                     <div class="col-12">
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

      <div class="col-xl-7">
         <div class="card h-100">
            <div class="card-header border-bottom">
               <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                  <h5 class="card-title mb-0"><i class="ri-map-2-line me-1"></i> Peta Batas Lahan</h5>
                  <span class="badge bg-label-primary"><i class="ri-openstreetmap-line me-1"></i>OpenStreetMap</span>
               </div>
            </div>
            <div class="card-body">
               <div class="land-map-toolbar mb-3">
                  <div class="land-search">
                     <div class="input-group">
                        <input type="text" class="form-control" id="land-search-input"
                           placeholder="Cari desa, kecamatan, atau alamat…" autocomplete="off">
                        <button class="btn btn-outline-primary" type="button" id="land-search-button"
                           title="Cari lokasi">
                           <i class="ri-search-line"></i>
                        </button>
                     </div>
                     <div class="land-search-results d-none" id="land-search-results"></div>
                  </div>
                  <button type="button" class="btn btn-outline-info" id="land-gps-button">
                     <i class="ri-crosshair-2-line me-1"></i> Lokasi Saya
                  </button>
               </div>

               <div class="land-map-toolbar mb-2">
                  <button type="button" class="btn btn-sm btn-outline-primary" data-land-action="draw">
                     <i class="ri-pencil-ruler-2-line me-1"></i> Gambar Polygon
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" data-land-action="edit">
                     <i class="ri-edit-box-line me-1"></i> Edit
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-danger" data-land-action="delete">
                     <i class="ri-delete-bin-6-line me-1"></i> Hapus Polygon
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-warning" data-land-action="reset">
                     <i class="ri-restart-line me-1"></i> Reset
                  </button>
                  <button type="button" class="btn btn-sm btn-primary" data-land-action="save">
                     <i class="ri-save-3-line me-1"></i> Simpan Batas
                  </button>
               </div>

               <div class="land-map-wrapper">
                  <div id="land-editor-map" class="land-map"></div>
                  <div id="land-map-empty" class="land-map-empty {{ $hasBoundary ? 'd-none' : '' }}">
                     <i class="ri-map-pin-add-line ri-2x d-block mb-1"></i>
                     Gambar polygon batas lahan pada peta, gunakan pencarian atau lokasi GPS.
                  </div>
               </div>

               <div class="land-map-stats mt-3">
                  <div class="land-stat">
                     <span class="land-stat-label">Luas m²</span>
                     <span class="land-stat-value" id="land-area-sqm">—</span>
                  </div>
                  <div class="land-stat">
                     <span class="land-stat-label">Luas hektare</span>
                     <span class="land-stat-value" id="land-area-ha">—</span>
                  </div>
                  <div class="land-stat">
                     <span class="land-stat-label">Titik batas</span>
                     <span class="land-stat-value" id="land-point-count">0</span>
                  </div>
                  <div class="land-stat">
                     <span class="land-stat-label">Pusat lahan</span>
                     <span class="land-stat-value" id="land-centroid">—</span>
                  </div>
               </div>

               <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                  <div class="small text-muted">
                     <span class="me-2">Status geometri:</span>
                     <span class="badge bg-label-secondary" id="land-geometry-status">Belum digambar</span>
                  </div>
                  <div class="land-legend">
                     <span class="land-legend-item"><span class="land-legend-swatch" style="color:#FFC107"></span>Pending</span>
                     <span class="land-legend-item"><span class="land-legend-swatch" style="color:#28A745"></span>Verified</span>
                     <span class="land-legend-item"><span class="land-legend-swatch" style="color:#DC3545"></span>Rejected</span>
                     <span class="land-legend-item"><span class="land-legend-swatch" style="color:#FD7E14"></span>Revisi</span>
                  </div>
               </div>

               <div class="accordion mt-3" id="landCoordinateAccordion">
                  <div class="accordion-item">
                     <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                           data-bs-target="#landCoordinateCollapse">
                           <i class="ri-list-check-2 me-1"></i> Koordinat batas (lon, lat)
                        </button>
                     </h2>
                     <div id="landCoordinateCollapse" class="accordion-collapse collapse"
                        data-bs-parent="#landCoordinateAccordion">
                        <div class="accordion-body">
                           <ol class="land-coordinate-list" id="land-coordinates"></ol>
                           <div class="form-text mb-0">Urutan koordinat mengikuti standar GeoJSON: longitude,
                              latitude.</div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="alert alert-info mt-3 mb-0 small">
                  <i class="ri-information-line me-1"></i>
                  Gunakan tombol <strong>Gambar Polygon</strong> lalu klik titik-titik batas lahan. Klik titik awal
                  untuk menutup polygon. Luas dihitung otomatis secara geodesik, bukan berdasarkan luas layar.
               </div>
            </div>
         </div>
      </div>
   </div>

   @if (!empty($survey))
      @include('pages.lands._verification-fields', ['land' => $land])
   @endif

   <div class="d-flex justify-content-end flex-wrap gap-2 mt-4">
      <a href="{{ route('lands.index') }}" class="btn btn-label-secondary">Batal</a>
      <button type="button" class="btn btn-primary" id="land-preview-button">
         <i class="ri-eye-line me-1"></i> {{ $submitLabel }}
      </button>
   </div>

   <div class="modal fade" id="landPreviewModal" tabindex="-1" aria-labelledby="landPreviewModalLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="landPreviewModalLabel"><i class="ri-eye-line me-1"></i> Preview Lahan
               </h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
               <div class="row g-4">
                  <div class="col-md-6">
                     <dl class="row mb-0">
                        <dt class="col-5">Nama lahan</dt>
                        <dd class="col-7" id="preview-name">—</dd>
                        <dt class="col-5">Pemilik</dt>
                        <dd class="col-7" id="preview-owner">—</dd>
                        <dt class="col-5">Jenis kopi</dt>
                        <dd class="col-7" id="preview-variety">—</dd>
                        <dt class="col-5">Luas m²</dt>
                        <dd class="col-7" id="preview-area-sqm">—</dd>
                        <dt class="col-5">Luas hektare</dt>
                        <dd class="col-7" id="preview-area-ha">—</dd>
                        <dt class="col-5">Titik batas</dt>
                        <dd class="col-7" id="preview-points">0</dd>
                        <dt class="col-5">Pusat lahan</dt>
                        <dd class="col-7" id="preview-centroid">—</dd>
                        <dt class="col-5">Validasi</dt>
                        <dd class="col-7"><span class="badge bg-label-warning" id="preview-status">Belum valid</span>
                        </dd>
                     </dl>
                  </div>
                  <div class="col-md-6">
                     <div id="land-preview-map" class="land-map land-map-preview"></div>
                     <div class="form-text">Preview polygon yang akan disimpan. Status awal lahan adalah
                        <strong>Pending</strong>.</div>
                  </div>
               </div>
               <div class="alert alert-warning mt-3 mb-0 small">
                  <i class="ri-alert-line me-1"></i>
                  Periksa kembali batas lahan. Luas final akan dihitung ulang oleh server dari koordinat GeoJSON
                  yang tersimpan.
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Periksa Lagi</button>
               <button type="submit" class="btn btn-primary">
                  <i class="ri-save-3-line me-1"></i> {{ $submitLabel }}
               </button>
            </div>
         </div>
      </div>
   </div>
</form>
