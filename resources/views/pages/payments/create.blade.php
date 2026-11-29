@extends('layouts/layoutMaster')
@section('title','Catat Pembayaran')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="mb-4"><h4 class="fw-bold mb-0"><span class="text-muted fw-light">Perdagangan / <a href="{{ route('payments.index') }}">Pembayaran</a> /</span> Catat</h4></div>
  <div class="card"><div class="card-body"><form action="{{ route('payments.store') }}" method="POST">@csrf
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Penerima (Payee) <span class="text-danger">*</span></label><select name="payee_id" class="form-select @error('payee_id') is-invalid @enderror" required><option value="">Pilih</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('payee_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select>@error('payee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-3 mb-3"><label class="form-label">Kontrak</label><select name="contract_id" class="form-select"><option value="">-</option>@foreach($contracts as $c)<option value="{{ $c->id }}" {{ old('contract_id')==$c->id?'selected':'' }}>{{ $c->code }}</option>@endforeach</select></div>
      <div class="col-md-3 mb-3"><label class="form-label">Transaksi</label><select name="transaction_id" class="form-select"><option value="">-</option>@foreach($transactions as $t)<option value="{{ $t->id }}" {{ old('transaction_id')==$t->id?'selected':'' }}>{{ $t->code }}</option>@endforeach</select></div>
      <div class="col-md-3 mb-3"><label class="form-label">Jumlah <span class="text-danger">*</span></label><input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required>@error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <div class="col-md-3 mb-3"><label class="form-label">Mata Uang</label><input type="text" name="currency" value="{{ old('currency','IDR') }}" class="form-control"></div>
      <div class="col-md-3 mb-3"><label class="form-label">Metode <span class="text-danger">*</span></label><select name="method" class="form-select" required>@foreach(['transfer','cash','other'] as $m)<option value="{{ $m }}" {{ old('method')==$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></div>
      <div class="col-md-3 mb-3"><label class="form-label">Tanggal Bayar</label><input type="datetime-local" name="paid_at" value="{{ old('paid_at') }}" class="form-control"></div>
      <div class="col-md-6 mb-3"><label class="form-label">Referensi</label><input type="text" name="reference" value="{{ old('reference') }}" class="form-control"></div>
      <div class="col-md-6 mb-3"><label class="form-label">Catatan</label><input type="text" name="notes" value="{{ old('notes') }}" class="form-control"></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary me-2">Simpan</button><a href="{{ route('payments.index') }}" class="btn btn-label-secondary">Batal</a></div>
  </form></div></div>
</div>
@endsection
