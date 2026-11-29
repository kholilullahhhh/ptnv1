@extends('layouts/layoutMaster')

@section('title', 'Tambah Harga Acuan')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan / <a href="{{ route('prices.index') }}">Harga Global</a> /</span> Tambah</h4></div>
      <div class="card"><div class="card-body">
         <form action="{{ route('prices.store') }}" method="POST">@csrf
            <div class="row">
               <div class="col-md-4 mb-3"><label class="form-label">Komoditas <span class="text-danger">*</span></label>
                  <select class="form-select @error('commodity_id') is-invalid @enderror" name="commodity_id" required>
                     <option value="">Pilih</option>@foreach($commodities as $c)<option value="{{ $c->id }}" {{ old('commodity_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach
                  </select>@error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-4 mb-3"><label class="form-label">Varietas</label>
                  <select class="form-select @error('variety_id') is-invalid @enderror" name="variety_id">
                     <option value="">Semua</option>@foreach($varieties as $v)<option value="{{ $v->id }}" {{ old('variety_id')==$v->id?'selected':'' }}>{{ $v->name }}</option>@endforeach
                  </select>@error('variety_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-4 mb-3"><label class="form-label">Sumber <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('source') is-invalid @enderror" name="source" value="{{ old('source') }}" placeholder="ICO / manual / api" required>@error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-3 mb-3"><label class="form-label">Harga <span class="text-danger">*</span></label>
                  <input type="number" step="0.000001" min="0" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" required>@error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-3 mb-3"><label class="form-label">Mata Uang <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('currency') is-invalid @enderror" name="currency" value="{{ old('currency','USD') }}" required>@error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-3 mb-3"><label class="form-label">Unit <span class="text-danger">*</span></label>
                  <select class="form-select @error('unit') is-invalid @enderror" name="unit" required><option value="kg" {{ old('unit','kg')=='kg'?'selected':'' }}>kg</option><option value="lb" {{ old('unit')=='lb'?'selected':'' }}>lb</option></select>@error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-3 mb-3"><label class="form-label">Tanggal Berlaku <span class="text-danger">*</span></label>
                  <input type="date" class="form-control @error('effective_date') is-invalid @enderror" name="effective_date" value="{{ old('effective_date', date('Y-m-d')) }}" required>@error('effective_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-3 mb-3"><label class="form-label">Status <span class="text-danger">*</span></label>
                  <select class="form-select @error('status') is-invalid @enderror" name="status" required><option value="active" {{ old('status','active')=='active'?'selected':'' }}>Active</option><option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option></select>@error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
               <div class="col-md-9 mb-3"><label class="form-label">Catatan</label>
                  <input type="text" class="form-control @error('notes') is-invalid @enderror" name="notes" value="{{ old('notes') }}">@error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
               </div>
            </div>
            <div class="mt-3"><button type="submit" class="btn btn-primary me-2">Simpan</button><a href="{{ route('prices.index') }}" class="btn btn-label-secondary">Batal</a></div>
         </form>
      </div></div>
   </div>
@endsection
