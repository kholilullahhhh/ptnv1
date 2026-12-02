@extends('layouts/layoutMaster')

@section('title', 'Kurs')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; $canWrite = in_array($role,['super-admin','admin']); @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan /</span> Kurs</h4>
         @if($canWrite)<a href="{{ route('rates.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Tambah Kurs</a>@endif
      </div>
      <div class="card">
         <div class="card-body">
            <form method="GET" action="{{ route('rates.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari mata uang, sumber, atau tanggal..."
                     value="{{ request('search') }}" aria-label="Cari kurs">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('rates.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Tanggal</th><th>Mata Uang</th><th>Rate (ke IDR/target)</th><th>Sumber</th>@if($canWrite)<th class="text-center">Aksi</th>@endif</tr></thead>
               <tbody>
                  @forelse($rates as $r)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->rate_date?->format('d M Y') }}</td>
                        <td>{{ $r->currency }}</td>
                        <td>{{ number_format((float)$r->rate, 2) }}</td>
                        <td>{{ $r->source }}</td>
                        @if($canWrite)
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1">
                              <a href="{{ route('rates.edit', $r->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a>
                              <form action="{{ route('rates.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kurs ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button></form>
                           </div>
                        </td>
                        @endif
                     </tr>
                  @empty
                     <tr><td colspan="{{ $canWrite?6:5 }}" class="text-center py-4 text-muted">Belum ada kurs.</td></tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $rates->withQueryString()->links() }}
         </div>
      </div>
   </div>
@endsection
