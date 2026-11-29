@extends('layouts/layoutMaster')
@section('title','Edit Kontrak')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('contracts.index') }}">Kontrak</a> /</span> Edit</h4></div>
  <div class="card"><div class="card-body"><form action="{{ route('contracts.update',$contract->id) }}" method="POST">@csrf @method('PUT')
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Pembeli</label><select name="buyer_id" class="form-select" required>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('buyer_id',$contract->buyer_id)==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select></div>
      <div class="col-md-6 mb-3"><label class="form-label">Penjual</label><select name="seller_id" class="form-select" required>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('seller_id',$contract->seller_id)==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select></div>
      <div class="col-md-4 mb-3"><label class="form-label">Komoditas</label><select name="commodity_id" class="form-select" required>@foreach($commodities as $c)<option value="{{ $c->id }}" {{ old('commodity_id',$contract->commodity_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
      <div class="col-md-4 mb-3"><label class="form-label">Grade</label><select name="grade_id" class="form-select"><option value="">-</option>@foreach($grades as $g)<option value="{{ $g->id }}" {{ old('grade_id',$contract->grade_id)==$g->id?'selected':'' }}>{{ $g->code }}</option>@endforeach</select></div>
      <div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['draft','active','partially_fulfilled','fulfilled','cancelled','expired'] as $s)<option value="{{ $s }}" {{ old('status',$contract->status)==$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
      <div class="col-md-3 mb-3"><label class="form-label">Qty (kg)</label><input type="number" step="0.01" min="0.01" name="quantity_kg" value="{{ old('quantity_kg',$contract->quantity_kg) }}" class="form-control" required></div>
      <div class="col-md-3 mb-3"><label class="form-label">Harga/kg</label><input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price',$contract->unit_price) }}" class="form-control" required></div>
      <div class="col-md-3 mb-3"><label class="form-label">Mata Uang</label><input type="text" name="currency" value="{{ old('currency',$contract->currency) }}" class="form-control"></div>
      <div class="col-md-3 mb-3"><label class="form-label">Mulai</label><input type="date" name="start_date" value="{{ old('start_date',$contract->start_date?->format('Y-m-d')) }}" class="form-control"></div>
      <div class="col-md-3 mb-3"><label class="form-label">Selesai</label><input type="date" name="end_date" value="{{ old('end_date',$contract->end_date?->format('Y-m-d')) }}" class="form-control"></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary me-2">Simpan</button><a href="{{ route('contracts.index') }}" class="btn btn-label-secondary">Batal</a></div>
  </form></div></div>
</div>
@endsection
