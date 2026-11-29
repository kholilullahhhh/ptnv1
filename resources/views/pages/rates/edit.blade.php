@extends('layouts/layoutMaster')
@section('title', 'Edit Kurs')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan / <a href="{{ route('rates.index') }}">Kurs</a> /</span> Edit</h4></div>
  <div class="card"><div class="card-body">
    <form action="{{ route('rates.update', $rate->id) }}" method="POST">@csrf @method('PUT')
      <div class="row">
        <div class="col-md-3 mb-3"><label class="form-label">Mata Uang <span class="text-danger">*</span></label><input type="text" class="form-control @error('currency') is-invalid @enderror" name="currency" value="{{ old('currency',$rate->currency) }}" required>@error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Rate <span class="text-danger">*</span></label><input type="number" step="0.000001" min="0" class="form-control @error('rate') is-invalid @enderror" name="rate" value="{{ old('rate',$rate->rate) }}" required>@error('rate')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Tanggal <span class="text-danger">*</span></label><input type="date" class="form-control @error('rate_date') is-invalid @enderror" name="rate_date" value="{{ old('rate_date',$rate->rate_date?->format('Y-m-d')) }}" required>@error('rate_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Sumber <span class="text-danger">*</span></label><input type="text" class="form-control @error('source') is-invalid @enderror" name="source" value="{{ old('source',$rate->source) }}" required>@error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      </div>
      <div class="mt-3"><button class="btn btn-primary me-2">Simpan</button><a href="{{ route('rates.index') }}" class="btn btn-label-secondary">Batal</a></div>
    </form>
  </div></div>
</div>
@endsection
