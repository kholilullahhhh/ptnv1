@extends('layouts/layoutMaster')
@section('title', 'Kalkulasi Harga Indikatif')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan /</span> Kalkulasi Indikatif</h4>
    <a href="{{ route('prices.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Harga Global</a>
  </div>
  <div class="alert alert-warning"><i class="ri-alert-line me-1"></i><strong>Indikatif saja.</strong> Hasil kalkulasi disimpan sebagai histori dan <strong>tidak menjadi harga transaksi</strong>.</div>

  <div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Hitung Harga Indikatif</h5></div>
    <div class="card-body">
      <form action="{{ route('calculations.store') }}" method="POST">@csrf
        <div class="row">
          <div class="col-md-4 mb-3">
            <label class="form-label">Formula <span class="text-danger">*</span></label>
            <select class="form-select @error('formula_id') is-invalid @enderror" name="formula_id" required>
              <option value="">Pilih Formula</option>
              @foreach($formulas as $f)
                <option value="{{ $f->id }}" {{ old('formula_id')==$f->id?'selected':'' }}>{{ $f->name }} ({{ $f->commodity->name ?? '-' }}, {{ $f->target_currency }})</option>
              @endforeach
            </select>
            @error('formula_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Harga Acuan Global <span class="text-danger">*</span></label>
            <select class="form-select @error('global_price_id') is-invalid @enderror" name="global_price_id" required>
              <option value="">Pilih Harga Acuan</option>
              @foreach($prices as $p)
                <option value="{{ $p->id }}" {{ old('global_price_id')==$p->id?'selected':'' }}>
                  {{ $p->effective_date?->format('Y-m-d') }} · {{ $p->commodity->name ?? '-' }} · {{ $p->source }} · {{ number_format((float)$p->price,2) }} {{ $p->currency }}/{{ $p->unit }}
                </option>
              @endforeach
            </select>
            @error('global_price_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-2 mb-3">
            <label class="form-label">Kuantitas (kg) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0.01" class="form-control @error('quantity_kg') is-invalid @enderror" name="quantity_kg" value="{{ old('quantity_kg',1) }}" required>
            @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-2 mb-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100"><i class="ri-calculator-line me-1"></i>Hitung</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h5 class="mb-0">Histori Kalkulasi</h5></div>
    <div class="card-body">
      <form method="GET" action="{{ route('calculations.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari formula, sumber harga, mata uang, atau pembuat..."
            value="{{ request('search') }}" aria-label="Cari kalkulasi">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('calculations.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive">
      <table class="table table-hover">
        <thead><tr><th>#</th><th>Tanggal</th><th>Formula</th><th>Harga Acuan</th><th>Kurs</th><th>Qty</th><th>Indikatif/kg</th><th>Total Indikatif</th><th>Oleh</th></tr></thead>
        <tbody>
          @forelse($calculations as $c)
            @php $total = $c->inputs['indicative_total'] ?? ((float)$c->indicative_price * (float)$c->quantity_kg); @endphp
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $c->calculated_at?->format('d M Y H:i') }}</td>
              <td>{{ $c->formula->name ?? '-' }}</td>
              <td>{{ $c->globalPrice->source ?? '-' }} {{ number_format((float)($c->globalPrice->price ?? 0),2) }} {{ $c->globalPrice->currency ?? '' }}/{{ $c->globalPrice->unit ?? '' }}</td>
              <td>{{ $c->exchangeRate->currency ?? '-' }} {{ number_format((float)($c->exchangeRate->rate ?? 0),2) }}</td>
              <td>{{ number_format((float)$c->quantity_kg,2) }}</td>
              <td>{{ number_format((float)$c->indicative_price,2) }} {{ $c->currency }}</td>
              <td>{{ number_format((float)$total,2) }} {{ $c->currency }}</td>
              <td>{{ $c->creator->name ?? '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada kalkulasi.</td></tr>
          @endforelse
        </tbody>
      </table>
      </div>
      {{ $calculations->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
