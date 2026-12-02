@extends('layouts/layoutMaster')

@section('title', 'Penugasan Collector')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi /</span> Penugasan Collector</h4>
         @if (in_array($role, ['super-admin','admin']))
            <a href="{{ route('assignments.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i> Buat Penugasan</a>
         @endif
      </div>
      <div class="card">
         <div class="card-body">
            <form method="GET" action="{{ route('assignments.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari lahan, collector, atau status..."
                     value="{{ request('search') }}" aria-label="Cari penugasan">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Lahan</th><th>Petani</th><th>Collector</th><th>Status</th><th>Ditugaskan</th><th class="text-center">Aksi</th></tr></thead>
               <tbody>
                  @forelse($assignments as $a)
                     @php
                        $map = ['assigned'=>['bg-label-warning','Ditugaskan'],'in_progress'=>['bg-label-info','Berjalan'],'completed'=>['bg-label-success','Selesai'],'cancelled'=>['bg-label-secondary','Dibatalkan']];
                        [$cls,$lbl] = $map[$a->status] ?? ['bg-label-secondary',$a->status];
                     @endphp
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           {{ $a->land->name ?? '-' }}
                           @if ($a->land?->land_code)
                              <div class="small text-muted">{{ $a->land->land_code }}</div>
                           @endif
                        </td>
                        <td>{{ $a->land->farmer->name ?? '-' }}</td>
                        <td>{{ $a->collector->name ?? '-' }}</td>
                        <td><span class="badge {{ $cls }}">{{ $lbl }}</span></td>
                        <td>{{ $a->assigned_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1">
                              <a href="{{ route('lands.show', $a->land_id) }}" class="btn btn-sm btn-outline-info"
                                 title="Lihat Peta Lahan">
                                 <i class="ri-map-2-line"></i>
                              </a>
                              @if ($role === 'collector' && $a->collector_id === auth()->id() && $a->status === 'assigned')
                                 <form action="{{ route('assignments.start', $a->id) }}" method="POST" class="d-inline">@csrf
                                    <button class="btn btn-sm btn-outline-primary" title="Mulai"><i class="ri-play-line"></i></button>
                                 </form>
                              @endif
                              @if (in_array($role, ['super-admin','admin']) && in_array($a->status, ['assigned','in_progress']))
                                 <form action="{{ route('assignments.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan penugasan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Batalkan"><i class="ri-close-line"></i></button>
                                 </form>
                              @endif
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada penugasan.</td></tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $assignments->withQueryString()->links() }}
         </div>
      </div>
   </div>
@endsection
