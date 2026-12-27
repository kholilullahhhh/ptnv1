@extends('layouts/layoutMaster')

@section('title', 'Detail Proses Kopi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Pengolahan Kopi / <a href="{{ route('processings.index') }}">Proses Kopi</a> /</span> {{ $processing->code }}
         </h4>
         <a href="{{ route('processings.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Kembali</a>
      </div>

      @if (session('success'))
         <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if (session('error'))
         <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <div class="row g-4">
         <div class="col-lg-6">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Informasi Proses</h5></div>
               <div class="card-body">
                  <dl class="row mb-0">
                     <dt class="col-sm-5">Kode</dt><dd class="col-sm-7 fw-bold">{{ $processing->code }}</dd>
                     <dt class="col-sm-5">Prosesor</dt><dd class="col-sm-7">{{ $processing->processor->name ?? '-' }}</dd>
                     <dt class="col-sm-5">Jenis Proses</dt><dd class="col-sm-7"><span class="badge bg-label-primary">{{ $processing->process_type_label }}</span></dd>
                     <dt class="col-sm-5">Metode</dt><dd class="col-sm-7">{{ ucfirst($processing->method) }}</dd>
                     <dt class="col-sm-5">Lot Sumber</dt><dd class="col-sm-7">{{ $processing->sourceLot->code ?? '-' }}</dd>
                     <dt class="col-sm-5">Lot Hasil Olahan</dt><dd class="col-sm-7">{{ $processing->outputLot->code ?? '-' }}</dd>
                     <dt class="col-sm-5">Input</dt><dd class="col-sm-7">{{ number_format((float) $processing->input_kg, 2) }} kg</dd>
                     <dt class="col-sm-5">Output</dt><dd class="col-sm-7">{{ number_format((float) $processing->output_kg, 2) }} kg</dd>
                     <dt class="col-sm-5">Yield</dt><dd class="col-sm-7">{{ $processing->yield_percent !== null ? number_format((float) $processing->yield_percent, 2) . '%' : '-' }}</dd>
                     <dt class="col-sm-5">Lokasi</dt><dd class="col-sm-7">{{ $processing->location ?? '-' }}</dd>
                     <dt class="col-sm-5">Status</dt><dd class="col-sm-7"><span class="badge bg-label-info">{{ $processing->status_label }}</span></dd>
                     @if ($processing->handed_over_at)
                        <dt class="col-sm-5">Diserahkan ke Koperasi</dt><dd class="col-sm-7">{{ $processing->cooperative->name ?? '-' }} ({{ $processing->handed_over_at->format('d M Y H:i') }})</dd>
                     @endif
                  </dl>
               </div>
            </div>
         </div>

         <div class="col-lg-6">
            <div class="card h-100">
               <div class="card-header"><h5 class="mb-0">Quality Control (QC)</h5></div>
               <div class="card-body">
                  @if ($processing->qc_completed_at)
                     <dl class="row mb-4">
                        <dt class="col-sm-5">Skor QC</dt><dd class="col-sm-7 fw-bold">{{ number_format((float) $processing->qc_score, 2) }}</dd>
                        <dt class="col-sm-5">Grade</dt><dd class="col-sm-7">{{ $processing->qcGrade->code ?? '-' }} {{ $processing->qcGrade->name ?? '' }}</dd>
                        <dt class="col-sm-5">Waktu QC</dt><dd class="col-sm-7">{{ $processing->qc_completed_at->format('d M Y H:i') }}</dd>
                        <dt class="col-sm-5">Catatan</dt><dd class="col-sm-7">{{ $processing->qc_notes ?? '-' }}</dd>
                     </dl>
                  @else
                     <p class="text-muted">Hasil olahan belum menjalani QC.</p>
                  @endif

                  @if ($processing->status === 'processed' || $processing->status === 'qc_failed')
                     <form action="{{ route('processings.qc', $processing->id) }}" method="POST" class="border-top pt-4">
                        @csrf
                        <div class="row">
                           <div class="col-md-6 mb-3">
                              <label class="form-label" for="qc_score">Skor QC <span class="text-danger">*</span></label>
                              <input type="number" step="0.01" min="0" max="100" class="form-control @error('qc_score') is-invalid @enderror" id="qc_score" name="qc_score" value="{{ old('qc_score') }}" required>
                              @error('qc_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                           </div>
                           <div class="col-md-3 mb-3">
                              <label class="form-label" for="moisture_content">Kadar Air (%)</label>
                              <input type="number" step="0.01" class="form-control" id="moisture_content" name="moisture_content" value="{{ old('moisture_content') }}">
                           </div>
                           <div class="col-md-3 mb-3">
                              <label class="form-label" for="defect_count">Defect</label>
                              <input type="number" min="0" class="form-control" id="defect_count" name="defect_count" value="{{ old('defect_count', 0) }}">
                           </div>
                           <div class="col-12 mb-3">
                              <label class="form-label" for="cup_notes">Cup Notes</label>
                              <input type="text" class="form-control" id="cup_notes" name="cup_notes" value="{{ old('cup_notes') }}">
                           </div>
                           <div class="col-12 mb-3">
                              <label class="form-label" for="qc_notes">Catatan QC</label>
                              <textarea class="form-control" id="qc_notes" name="qc_notes" rows="2">{{ old('qc_notes') }}</textarea>
                           </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="ri-shield-check-line me-1"></i> Simpan Hasil QC</button>
                     </form>
                  @endif
               </div>
            </div>
         </div>

         @if ($processing->status === 'qc_passed' && auth()->user()->role->slug !== 'cooperative')
            <div class="col-12">
               <div class="card">
                  <div class="card-header"><h5 class="mb-0">Serah Terima ke Gudang Koperasi</h5></div>
                  <div class="card-body">
                     <form action="{{ route('processings.handover', $processing->id) }}" method="POST">
                        @csrf
                        <div class="row align-items-end">
                           @if ($cooperatives->isNotEmpty())
                              <div class="col-md-5 mb-3">
                                 <label class="form-label" for="cooperative_id">Koperasi Penerima</label>
                                 <select class="form-select" id="cooperative_id" name="cooperative_id">
                                    <option value="">Koperasi pertama yang tersedia</option>
                                    @foreach ($cooperatives as $cooperative)
                                       <option value="{{ $cooperative->id }}">{{ $cooperative->name }}</option>
                                    @endforeach
                                 </select>
                              </div>
                           @endif
                           <div class="col-md-5 mb-3">
                              <label class="form-label" for="location">Lokasi Gudang Koperasi</label>
                              <input type="text" class="form-control" id="location" name="location" placeholder="Default: Gudang Koperasi">
                           </div>
                           <div class="col-md-2 mb-3">
                              <button type="submit" class="btn btn-success w-100"><i class="ri-truck-line me-1"></i> Serahkan</button>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         @endif

         @if ($processing->intake)
            <div class="col-12">
               <div class="card">
                  <div class="card-header"><h5 class="mb-0">Penerimaan Gudang Koperasi</h5></div>
                  <div class="card-body">
                     <dl class="row mb-0">
                        <dt class="col-sm-4">Kode Penerimaan</dt><dd class="col-sm-8">{{ $processing->intake->code }}</dd>
                        <dt class="col-sm-4">Koperasi</dt><dd class="col-sm-8">{{ $processing->cooperative->name ?? '-' }}</dd>
                        <dt class="col-sm-4">Lokasi</dt><dd class="col-sm-8">{{ $processing->intake->location ?? '-' }}</dd>
                        <dt class="col-sm-4">Kuantitas</dt><dd class="col-sm-8">{{ number_format((float) $processing->intake->quantity_kg, 2) }} kg</dd>
                        <dt class="col-sm-4">Diterima</dt><dd class="col-sm-8">{{ $processing->intake->received_at?->format('d M Y H:i') ?? '-' }}</dd>
                     </dl>
                  </div>
               </div>
            </div>
         @endif
      </div>
   </div>
@endsection
