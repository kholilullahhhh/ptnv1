@extends('layouts/layoutMaster')

@section('title', 'Edit Lahan')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lands.index') }}">Lahan</a> /</span> Edit
         </h4>
      </div>

      <div class="card">
         <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Lahan: {{ $land->name }}</h5>
            <a href="{{ route('lands.index') }}" class="btn btn-sm btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Kembali</a>
         </div>
         <div class="card-body">
            <form action="{{ route('lands.update', $land->id) }}" method="POST" enctype="multipart/form-data">
               @csrf
               @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="name">Nama Lahan <span class="text-danger">*</span></label>
                     <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $land->name) }}" required>
                     @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Varietas Kopi</label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id" name="variety_id">
                        <option value="">Pilih Varietas</option>
                        @foreach ($varieties as $variety)
                           <option value="{{ $variety->id }}" {{ old('variety_id', $land->variety_id) == $variety->id ? 'selected' : '' }}>
                              {{ $variety->name }} ({{ $variety->commodity->name ?? '-' }})
                           </option>
                        @endforeach
                     </select>
                     @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="address">Alamat</label>
                     <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $land->address) }}</textarea>
                     @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="latitude">Latitude</label>
                     <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $land->latitude) }}">
                     @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="longitude">Longitude</label>
                     <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $land->longitude) }}">
                     @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="area_hectares">Luas (ha) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0.01" class="form-control @error('area_hectares') is-invalid @enderror" id="area_hectares" name="area_hectares" value="{{ old('area_hectares', $land->area_hectares) }}" required>
                     @error('area_hectares')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-3 mb-3">
                     <label class="form-label" for="planting_year">Tahun Tanam</label>
                     <input type="number" min="1900" max="{{ date('Y') }}" class="form-control @error('planting_year') is-invalid @enderror" id="planting_year" name="planting_year" value="{{ old('planting_year', $land->planting_year) }}">
                     @error('planting_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-12 mb-3">
                     <label class="form-label" for="photos">Tambah Foto Lahan</label>
                     <input type="file" class="form-control @error('photos.*') is-invalid @enderror" id="photos" name="photos[]" multiple accept="image/*">
                     <div class="form-text">Foto baru akan ditambahkan ke foto yang sudah ada.</div>
                     @error('photos.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                  </div>
                  @if (!empty($land->photos))
                     <div class="col-md-12 mb-3">
                        <label class="form-label">Foto Saat Ini</label>
                        <div class="d-flex flex-wrap gap-2">
                           @foreach ($land->photos as $photo)
                              <img src="{{ asset('storage/' . $photo) }}" alt="Foto lahan" class="rounded" style="height:80px; width:auto; object-fit:cover;">
                           @endforeach
                        </div>
                     </div>
                  @endif
               </div>
               <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                  <a href="{{ route('lands.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
