@extends('layouts/layoutMaster')

@section('title', 'Proses Kopi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
         <div>
            <h4 class="fw-bold mb-1"><span class="text-muted fw-light">Pengolahan Kopi /</span> Proses Kopi</h4>
            <p class="text-muted mb-0">Fine Robusta dan Robusta 6.1: pengolahan, QC, penyimpanan hasil olahan, hingga serah terima ke gudang Koperasi.</p>
         </div>
         <a href="{{ route('processings.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Proses Baru
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0"><i class="ri-flask-line me-1"></i> Daftar Proses</h5>
            <form method="GET" action="{{ route('processings.index') }}" class="d-flex gap-2">
               <input type="search" name="search" class="form-control form-control-sm" placeholder="Cari kode / lot / prosesor" value="{{ request('search') }}">
               <button class="btn btn-sm btn-primary" type="submit">Cari</button>
            </form>
         </div>
         <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
               <thead>
                  <tr>
                     <th>Kode</th>
                     <th>Prosesor</th>
                     <th>Jenis Proses</th>
                     <th>Lot Sumber</th>
                     <th>Lot Hasil</th>
                     <th class="text-end">Input (kg)</th>
                     <th class="text-end">Output (kg)</th>
                     <th>QC</th>
                     <th>Status</th>
                     <th></th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($processings as $processing)
                     <tr>
                        <td class="fw-bold">{{ $processing->code }}</td>
                        <td>{{ $processing->processor->name ?? '-' }}</td>
                        <td>
                           <span class="badge bg-label-primary">{{ $processing->process_type_label }}</span>
                           <div class="small text-muted">{{ ucfirst($processing->method) }}</div>
                        </td>
                        <td>{{ $processing->sourceLot->code ?? '-' }}</td>
                        <td>{{ $processing->outputLot->code ?? '-' }}</td>
                        <td class="text-end">{{ number_format((float) $processing->input_kg, 2) }}</td>
                        <td class="text-end">{{ number_format((float) $processing->output_kg, 2) }}</td>
                        <td>
                           @if ($processing->qc_score !== null)
                              <span class="fw-medium">{{ number_format((float) $processing->qc_score, 2) }}</span>
                              <div class="small text-muted">{{ $processing->qcGrade->code ?? '-' }}</div>
                           @else
                              <span class="text-muted">Belum QC</span>
                           @endif
                        </td>
                        <td>
                           <span class="badge {{ $processing->status === 'in_warehouse' ? 'bg-label-success' : ($processing->status === 'qc_passed' ? 'bg-label-info' : ($processing->status === 'qc_failed' ? 'bg-label-danger' : 'bg-label-warning')) }}">
                              {{ $processing->status_label }}
                           </span>
                        </td>
                        <td class="text-end">
                           <a href="{{ route('processings.show', $processing->id) }}" class="btn btn-sm btn-outline-primary">
                              <i class="ri-eye-line"></i>
                           </a>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Belum ada proses kopi tercatat.</td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
         <div class="card-footer">
            {{ $processings->withQueryString()->links() }}
         </div>
      </div>
   </div>
@endsection
