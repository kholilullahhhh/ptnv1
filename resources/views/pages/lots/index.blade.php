@extends('layouts/layoutMaster')

@section('title', 'Stok Lot')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi /</span> Stok Lot</h4>
         @if (in_array($role, ['super-admin','admin','kelompok','cooperative']))
            <a href="{{ route('lots.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i> Tambah Lot</a>
         @endif
      </div>
      <div class="card">
         <div class="card-body">
            <form method="GET" action="{{ route('lots.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari kode lot, pemilik, komoditas, atau varietas..."
                     value="{{ request('search') }}" aria-label="Cari lot">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('lots.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>Kode</th><th>Pemilik</th><th>Komoditas</th><th>Varietas</th><th>Grade</th><th>Qty (kg)</th><th>Sisa (kg)</th><th>Status</th><th class="text-center">Aksi</th></tr></thead>
               <tbody>
                  @forelse($lots as $lot)
                     @php
                        $smap = ['available'=>['bg-label-success','Tersedia'],'reserved'=>['bg-label-warning','Dipesan'],'sold'=>['bg-label-primary','Terjual'],'shipped'=>['bg-label-info','Dikirim'],'consumed'=>['bg-label-secondary','Habis']];
                        [$cls,$lbl] = $smap[$lot->status] ?? ['bg-label-secondary',$lot->status];
                     @endphp
                     <tr>
                        <td><a href="{{ route('lots.show', $lot->id) }}" class="fw-bold">{{ $lot->code }}</a></td>
                        <td>{{ $lot->owner->name ?? '-' }}</td>
                        <td>{{ $lot->commodity->name ?? '-' }}</td>
                        <td>{{ $lot->variety->name ?? '-' }}</td>
                        <td>{{ $lot->grade->code ?? '-' }}</td>
                        <td>{{ number_format((float)$lot->quantity_kg, 2) }}</td>
                        <td>{{ number_format((float)$lot->remaining_kg, 2) }}</td>
                        <td><span class="badge {{ $cls }}">{{ $lbl }}</span></td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1">
                              <a href="{{ route('lots.show', $lot->id) }}" class="btn btn-sm btn-outline-info"><i class="ri-eye-line"></i></a>
                              @if (in_array($role, ['super-admin','admin','kelompok','cooperative']) && (in_array($role,['super-admin','admin']) || $lot->owner_id === auth()->id()))
                                 <a href="{{ route('lots.edit', $lot->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a>
                                 <button type="button" class="btn btn-sm btn-outline-danger delete-record" data-id="{{ $lot->id }}" data-name="{{ $lot->code }}"><i class="ri-delete-bin-line"></i></button>
                              @endif
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada lot.</td></tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $lots->withQueryString()->links() }}
         </div>
      </div>
   </div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
  $('.delete-record').on('click', function() {
    let id = $(this).data('id'), name = $(this).data('name');
    let url = "{{ route('lots.destroy', ':id') }}".replace(':id', id);
    window.AlertHandler.confirm('Hapus Lot?', `Hapus lot "${name}"?`, 'Ya, Hapus!', function() {
      $.ajax({ url, method:'DELETE', dataType:'json', headers:{'Accept':'application/json'}, data:{_token:'{{ csrf_token() }}'},
        success: function(r){ window.AlertHandler.handle(r); setTimeout(()=>location.reload(),1200); },
        error: function(x){ window.AlertHandler.handle(x.responseJSON); }
      });
    });
  });
});
</script>
@endsection
