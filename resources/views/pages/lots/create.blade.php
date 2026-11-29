@extends('layouts/layoutMaster')

@section('title', 'Tambah Lot')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lots.index') }}">Lot</a> /</span> Tambah</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('lots.store') }}" method="POST">
               @csrf
               <div class="row">
                  @if ($owners->count() > 1)
                     <div class="col-md-6 mb-3">
                        <label class="form-label" for="owner_id">Pemilik</label>
                        <select class="form-select @error('owner_id') is-invalid @enderror" id="owner_id" name="owner_id">
                           @foreach ($owners as $owner)
                              <option value="{{ $owner->id }}" {{ old('owner_id', auth()->id()) == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                           @endforeach
                        </select>
                        @error('owner_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                     </div>
                  @endif
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="commodity_id">Komoditas <span class="text-danger">*</span></label>
                     <select class="form-select @error('commodity_id') is-invalid @enderror" id="commodity_id" name="commodity_id" required>
                        <option value="">Pilih Komoditas</option>
                        @foreach ($commodities as $c)
                           <option value="{{ $c->id }}" {{ old('commodity_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                     </select>
                     @error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Varietas <span class="text-danger">*</span></label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id" name="variety_id" required>
                        <option value="">Pilih Varietas</option>
                        @foreach ($varieties as $v)
                           <option value="{{ $v->id }}" {{ old('variety_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                        @endforeach
                     </select>
                     @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="grade_id">Grade</label>
                     <select class="form-select @error('grade_id') is-invalid @enderror" id="grade_id" name="grade_id">
                        <option value="">Belum dinilai</option>
                        @foreach ($grades as $g)
                           <option value="{{ $g->id }}" {{ old('grade_id') == $g->id ? 'selected' : '' }}>{{ $g->code }} - {{ $g->name }}</option>
                        @endforeach
                     </select>
                     @error('grade_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="quantity_kg">Kuantitas (kg) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" min="0.01" class="form-control @error('quantity_kg') is-invalid @enderror" id="quantity_kg" name="quantity_kg" value="{{ old('quantity_kg') }}" required>
                     @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="processing_method">Metode Pengolahan <span class="text-danger">*</span></label>
                     <select class="form-select @error('processing_method') is-invalid @enderror" id="processing_method" name="processing_method" required>
                        @foreach (['natural'=>'Natural','washed'=>'Washed','honey'=>'Honey','wet-hulled'=>'Wet-hulled'] as $val=>$label)
                           <option value="{{ $val }}" {{ old('processing_method','washed') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                     </select>
                     @error('processing_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="location">Lokasi</label>
                     <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}">
                     @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="mt-3">
                  <button type="submit" class="btn btn-primary me-2">Simpan Lot</button>
                  <a href="{{ route('lots.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
