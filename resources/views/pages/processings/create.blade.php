@extends('layouts/layoutMaster')

@section('title', 'Proses Kopi Baru')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Pengolahan Kopi / <a href="{{ route('processings.index') }}">Proses Kopi</a> /</span> Proses Baru
         </h4>
      </div>

      <div class="row">
         <div class="col-md-9 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Pengolahan Kopi Robusta</h5>
                  <a href="{{ route('processings.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  <form action="{{ route('processings.store') }}" method="POST">
                     @csrf
                     <div class="row">
                        @if ($processors->isNotEmpty())
                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="processor_id">Prosesor</label>
                              <select class="form-select @error('processor_id') is-invalid @enderror" id="processor_id" name="processor_id">
                                 <option value="">Diri sendiri / prosesor aktif</option>
                                 @foreach ($processors as $processor)
                                    <option value="{{ $processor->id }}" @selected(old('processor_id') == $processor->id)>{{ $processor->name }}</option>
                                 @endforeach
                              </select>
                              @error('processor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                           </div>
                        @endif

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="source_lot_id">Lot Sumber (kelompok / pemasok) <span class="text-danger">*</span></label>
                           <select class="form-select @error('source_lot_id') is-invalid @enderror" id="source_lot_id" name="source_lot_id" required>
                              <option value="">Pilih Lot</option>
                              @foreach ($sourceLots as $lot)
                                 <option value="{{ $lot->id }}" data-remaining="{{ (float) $lot->remaining_kg }}" @selected(old('source_lot_id') == $lot->id)>
                                    {{ $lot->code }} - {{ $lot->owner->name ?? '-' }} - sisa {{ number_format((float) $lot->remaining_kg, 2) }} kg
                                 </option>
                              @endforeach
                           </select>
                           @error('source_lot_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                           @if ($sourceLots->isEmpty())
                              <div class="form-text text-warning">Belum ada lot tersedia untuk diproses.</div>
                           @endif
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="process_type">Jenis Proses <span class="text-danger">*</span></label>
                           <select class="form-select @error('process_type') is-invalid @enderror" id="process_type" name="process_type" required>
                              @foreach ($processTypes as $key => $label)
                                 <option value="{{ $key }}" @selected(old('process_type') === $key)>{{ $label }}</option>
                              @endforeach
                           </select>
                           @error('process_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="method">Metode Proses <span class="text-danger">*</span></label>
                           <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required>
                              @foreach ($methods as $method)
                                 <option value="{{ $method }}" @selected(old('method', 'washed') === $method)>{{ ucfirst($method) }}</option>
                              @endforeach
                           </select>
                           @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="input_kg">Input (kg) <span class="text-danger">*</span></label>
                           <input type="number" step="0.01" min="0.01" class="form-control @error('input_kg') is-invalid @enderror" id="input_kg" name="input_kg" value="{{ old('input_kg') }}" required>
                           @error('input_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="output_kg">Output (kg)</label>
                           <input type="number" step="0.01" min="0.01" class="form-control @error('output_kg') is-invalid @enderror" id="output_kg" name="output_kg" value="{{ old('output_kg') }}" placeholder="Default 85% dari input">
                           @error('output_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="location">Lokasi Penyimpanan Hasil</label>
                           <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', 'Gudang Prosesor') }}">
                           @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="started_at">Tanggal Mulai Proses</label>
                           <input type="date" class="form-control @error('started_at') is-invalid @enderror" id="started_at" name="started_at" value="{{ old('started_at', now()->toDateString()) }}">
                           @error('started_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 mb-3">
                           <label class="form-label" for="notes">Catatan</label>
                           <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                           @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                     </div>

                     <div class="mt-2">
                        <button type="submit" class="btn btn-primary me-2" @disabled($sourceLots->isEmpty())>
                           <i class="ri-save-line me-1"></i> Simpan & Jalankan Proses
                        </button>
                        <a href="{{ route('processings.index') }}" class="btn btn-label-secondary">Batal</a>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
