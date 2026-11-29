@extends('layouts/layoutMaster')
@section('title', 'Buat Penawaran')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('offers.index') }}">Penawaran</a> /</span> Buat</h4></div>
  <div class="card"><div class="card-body">
    <form action="{{ route('offers.store') }}" method="POST">@csrf
      <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Arah <span class="text-danger">*</span></label><select name="direction" class="form-select @error('direction') is-invalid @enderror" required><option value="purchase" {{ old('direction')=='purchase'?'selected':'' }}>Purchase (saya beli)</option><option value="sale" {{ old('direction')=='sale'?'selected':'' }}>Sale (saya jual)</option></select>@error('direction')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Penerima <span class="text-danger">*</span></label><select name="receiver_id" class="form-select @error('receiver_id') is-invalid @enderror" required><option value="">Pilih User</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('receiver_id')==$u->id?'selected':'' }}>{{ $u->name }} ({{ $u->role->name ?? '-' }})</option>@endforeach</select>@error('receiver_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-4 mb-3"><label class="form-label">Lot <span class="text-danger">*</span></label><select name="lot_id" class="form-select @error('lot_id') is-invalid @enderror" required><option value="">Pilih Lot</option>@foreach($lots as $lot)<option value="{{ $lot->id }}" {{ old('lot_id')==$lot->id?'selected':'' }}>{{ $lot->code }} — {{ $lot->owner->name ?? '-' }} — sisa {{ number_format((float)$lot->remaining_kg,2) }}kg</option>@endforeach</select>@error('lot_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Qty (kg) <span class="text-danger">*</span></label><input type="number" step="0.01" min="0.01" name="quantity_kg" value="{{ old('quantity_kg') }}" class="form-control @error('quantity_kg') is-invalid @enderror" required>@error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Harga/kg <span class="text-danger">*</span></label><input type="number" step="0.01" min="0" name="unit_price" value="{{ old('unit_price') }}" class="form-control @error('unit_price') is-invalid @enderror" required>@error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Mata Uang</label><input type="text" name="currency" value="{{ old('currency','IDR') }}" class="form-control @error('currency') is-invalid @enderror">@error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-3 mb-3"><label class="form-label">Berlaku Sampai</label><input type="date" name="valid_until" value="{{ old('valid_until') }}" class="form-control @error('valid_until') is-invalid @enderror">@error('valid_until')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-12 mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2">{{ old('notes') }}</textarea>@error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      </div>
      <div class="mt-3"><button class="btn btn-primary me-2">Kirim Penawaran</button><a href="{{ route('offers.index') }}" class="btn btn-label-secondary">Batal</a></div>
    </form>
  </div></div>
</div>
@endsection
