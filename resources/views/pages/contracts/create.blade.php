@extends('layouts/layoutMaster')
@section('title','Buat Kontrak')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('contracts.index') }}">Kontrak</a> /</span> Buat</h4></div>
  <div class="card"><div class="card-body"><form action="{{ route('contracts.store') }}" method="POST">@csrf
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Pembeli <span class="text-danger">*</span></label><select name="buyer_id" class="form-select @error('buyer_id') is-invalid @enderror" required><option value="">Pilih</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('buyer_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select>@error('buyer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-6 mb-3"><label class="form-label">Penjual <span class="text-danger">*</span></label><select name="seller_id" class="form-select @error('seller_id') is-invalid @enderror" required><option value="">Pilih</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('seller_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select>@error('seller_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-4 mb-3"><label class="form-label">Komoditas <span class="text-danger">*</span></label><select name="commodity_id" class="form-select @error('commodity_id') is-invalid @enderror" required>@foreach($commodities as $c)<option value="{{ $c->id }}" {{ old('commodity_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>@error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-4 mb-3"><label class="form-label">Grade</label><select name="grade_id" class="form-select @error('grade_id') is-invalid @enderror"><option value="">-</option>@foreach($grades as $g)<option value="{{ $g->id }}" {{ old('grade_id')==$g->id?'selected':'' }}>{{ $g->code }}</option>@endforeach</select>@error('grade_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','active','partially_fulfilled','fulfilled','cancelled','expired'] as $s)<option value="{{ $s }}" {{ old('status','draft')==$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
      <div class="col-md-3 mb-3"><label class="form-label">Qty (kg) <span class="text-danger">*</span></label><input type="number" step="0.01" min="0.01" name="quantity_kg" value="{{ old('quantity_kg') }}" class="form-control @error('quantity_kg') is-invalid @enderror" required>@error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-3 mb-3"><label class="form-label">Harga/kg <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" required>@error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-3 mb-3"><label class="form-label">Mata Uang</label><input type="text" name="currency" value="{{ old('currency','USD') }}" class="form-control"></div>
      <div class="col-md-3 mb-3"><label class="form-label">Mulai</label><input type="date" name="start_date" value="{{ old('start_date') }}" class="form-control"></div>
      <div class="col-md-3 mb-3"><label class="form-label">Selesai</label><input type="date" name="end_date" value="{{ old('end_date') }}" class="form-control @error('end_date') is-invalid @enderror">@error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    </div>
    <div class="mt-3"><button class="btn btn-primary me-2">Simpan</button><a href="{{ route('contracts.index') }}" class="btn btn-label-secondary">Batal</a></div>
  </form></div></div>
</div>
@endsection
