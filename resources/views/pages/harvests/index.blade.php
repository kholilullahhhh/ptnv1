@extends('layouts/layoutMaster')

@section('title', 'Panen & Lot')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi /</span> Panen</h4>
         @if (in_array($role, ['super-admin','admin','farmer']))
            <a href="{{ route('harvests.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i> Catat Panen</a>
         @endif
      </div>
      <div class="card">
         <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Tanggal</th><th>Petani</th><th>Lahan</th><th>Varietas</th><th>Qty (kg)</th><th>Lot</th><th class="text-center">Aksi</th></tr></thead>
               <tbody>
                  @forelse($harvests as $i => $h)
                     <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $h->harvest_date?->format('d M Y') }}</td>
                        <td>{{ $h->farmer->name ?? '-' }}</td>
                        <td>{{ $h->land->name ?? '-' }}</td>
                        <td>{{ $h->variety->name ?? '-' }}</td>
                        <td>{{ number_format((float)$h->quantity_kg, 2) }}</td>
                        <td>
                           @foreach($h->lots as $lot)
                              <a href="{{ route('lots.show', $lot->id) }}" class="badge bg-label-primary">{{ $lot->code }}</a>
                           @endforeach
                        </td>
                        <td class="text-center">
                           @if (in_array($role, ['super-admin','admin']) || $h->farmer_id === auth()->id())
                              <div class="d-flex justify-content-center gap-1">
                                 <a href="{{ route('harvests.edit', $h->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a>
                                 <form action="{{ route('harvests.destroy', $h->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus panen ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-line"></i></button>
                                 </form>
                              </div>
                           @endif
                        </td>
                     </tr>
                  @empty
                     <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data panen.</td></tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
@endsection
