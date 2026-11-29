@extends('layouts/layoutMaster')

@section('title', 'Edit Lot')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi / <a href="{{ route('lots.index') }}">Lot</a> /</span> Edit {{ $lot->code }}</h4>
      </div>
      <div class="card">
         <div class="card-body">
            <form action="{{ route('lots.update', $lot->id) }}" method="POST">
               @csrf @method('PUT')
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="commodity_id">Komoditas <span class="text-danger">*</span></label>
                     <select class="form-select @error('commodity_id') is-invalid @enderror" id="commodity_id" name="commodity_id" required>
                        @foreach ($commodities as $c)
                           <option value="{{ $c->id }}" {{ old('commodity_id', $lot->commodity_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                     </select>
                     @error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="variety_id">Varietas <span class="text-danger">*</span></label>
                     <select class="form-select @error('variety_id') is-invalid @enderror" id="variety_id" name="variety_id" required>
                        @foreach ($varieties as $v)
                           <option value="{{ $v->id }}" {{ old('variety_id', $lot->variety_id) == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                        @endforeach
                     </select>
                     @error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="grade_id">Grade</label>
                     <select class="form-select @error('grade_id') is-invalid @enderror" id="grade_id" name="grade_id">
                        <option value="">Belum dinilai</option>
                        @foreach ($grades as $g)
                           <option value="{{ $g->id }}" {{ old('grade_id', $lot->grade_id) == $g->id ? 'selected' : '' }}>{{ $g->code }} - {{ $g->name }}</option>
                        @endforeach
                     </select>
                     @error('grade_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="processing_method">Metode Pengolahan <span class="text-danger">*</span></label>
                     <select class="form-select @error('processing_method') is-invalid @enderror" id="processing_method" name="processing_method" required>
                        @foreach (['natural'=>'Natural','washed'=>'Washed','honey'=>'Honey','wet-hulled'=>'Wet-hulled'] as $val=>$label)
                           <option value="{{ $val }}" {{ old('processing_method', $lot->processing_method) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                     </select>
                     @error('processing_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-4 mb-3">
                     <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                     <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        @foreach (['available'=>'Tersedia','reserved'=>'Dipesan','sold'=>'Terjual','shipped'=>'Dikirim','consumed'=>'Habis'] as $val=>$label)
                           <option value="{{ $val }}" {{ old('status', $lot->status) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                     </select>
                     @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Kuantitas (kg)</label>
                     <input type="text" class="form-control" value="{{ number_format((float)$lot->quantity_kg,2) }} (sisa {{ number_format((float)$lot->remaining_kg,2) }})" disabled>
                     <div class="form-text">Kuantitas berubah hanya melalui proses stok sah.</div>
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label" for="location">Lokasi</label>
                     <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $lot->location) }}">
                     @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                  </div>
               </div>
               <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Simpan Perubahan</button>
                  <a href="{{ route('lots.index') }}" class="btn btn-label-secondary">Batal</a>
               </div>
            </form>
         </div>
      </div>
   </div>
@endsection
