@extends('layouts/layoutMaster')

@section('title', 'Inspeksi Kualitas')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi /</span> Inspeksi Kualitas</h4>
         <a href="{{ route('inspections.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i> Catat Inspeksi</a>
      </div>
      <div class="card">
         <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Lot</th><th>Pemilik</th><th>Skor</th><th>Grade</th><th>Status</th><th>Inspector</th><th>Tanggal</th><th class="text-center">Aksi</th></tr></thead>
               <tbody>
                  @forelse($inspections as $i => $insp)
                     @php $smap=['pending'=>['bg-label-warning','Pending'],'passed'=>['bg-label-success','Lulus'],'failed'=>['bg-label-danger','Gagal']]; [$cls,$lbl]=$smap[$insp->status]??['bg-label-secondary',$insp->status]; @endphp
                     <tr>
                        <td>{{ $i+1 }}</td>
                        <td><a href="{{ route('lots.show', $insp->lot_id) }}">{{ $insp->lot->code ?? '-' }}</a></td>
                        <td>{{ $insp->lot->owner->name ?? '-' }}</td>
                        <td>{{ $insp->total_score }}</td>
                        <td>{{ $insp->grade->code ?? '-' }}</td>
                        <td><span class="badge {{ $cls }}">{{ $lbl }}</span></td>
                        <td>{{ $insp->inspector->name ?? '-' }}</td>
                        <td>{{ $insp->inspected_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="text-center">
                           @if ($insp->status === 'pending' && in_array($role, ['super-admin','admin']))
                              <form action="{{ route('inspections.finalize', $insp->id) }}" method="POST" class="d-inline">
                                 @csrf
                                 <button class="btn btn-sm btn-outline-success" onclick="return confirm('Finalkan inspeksi ini?')">Finalkan</button>
                              </form>
                           @endif
                        </td>
                     </tr>
                  @empty
                     <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada inspeksi.</td></tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
@endsection
