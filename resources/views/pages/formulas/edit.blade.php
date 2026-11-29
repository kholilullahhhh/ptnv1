@extends('layouts/layoutMaster')
@section('title', 'Edit Formula')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan / <a href="{{ route('formulas.index') }}">Formula</a> /</span> Edit</h4></div>
  <div class="card"><div class="card-body">
    <form action="{{ route('formulas.update', $formula->id) }}" method="POST">@csrf @method('PUT')
      <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Nama <span class="text-danger">*</span></label><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name',$formula->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6 mb-3"><label class="form-label">Komoditas <span class="text-danger">*</span></label><select class="form-select @error('commodity_id') is-invalid @enderror" name="commodity_id" required>@foreach($commodities as $c)<option value="{{ $c->id }}" {{ old('commodity_id',$formula->commodity_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>@error('commodity_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Biaya Olah/kg <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" class="form-control @error('processing_cost_per_kg') is-invalid @enderror" name="processing_cost_per_kg" value="{{ old('processing_cost_per_kg',$formula->processing_cost_per_kg) }}" required>@error('processing_cost_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Distribusi/kg <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" class="form-control @error('distribution_cost_per_kg') is-invalid @enderror" name="distribution_cost_per_kg" value="{{ old('distribution_cost_per_kg',$formula->distribution_cost_per_kg) }}" required>@error('distribution_cost_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Margin % <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" max="100" class="form-control @error('margin_percent') is-invalid @enderror" name="margin_percent" value="{{ old('margin_percent',$formula->margin_percent) }}" required>@error('margin_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Mata Uang Target <span class="text-danger">*</span></label><input type="text" class="form-control @error('target_currency') is-invalid @enderror" name="target_currency" value="{{ old('target_currency',$formula->target_currency) }}" required>@error('target_currency')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active',$formula->is_active)?'checked':'' }}><label class="form-check-label" for="is_active">Aktif</label></div></div>
      </div>
      <div class="mt-3"><button class="btn btn-primary me-2">Simpan</button><a href="{{ route('formulas.index') }}" class="btn btn-label-secondary">Batal</a></div>
    </form>
  </div></div>
</div>
@endsection
