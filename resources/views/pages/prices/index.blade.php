@extends('layouts/layoutMaster')

@section('title', 'Harga Acuan Global')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; $canWrite = in_array($role,['super-admin','admin']); @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan /</span> Harga Global</h4>
         <div class="d-flex gap-2">
            <a href="{{ route('calculations.index') }}" class="btn btn-outline-primary"><i class="ri-calculator-line me-1"></i>Kalkulasi Indikatif</a>
            @if($canWrite)<a href="{{ route('prices.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Tambah Harga</a>@endif
         </div>
      </div>
      <div class="alert alert-warning"><i class="ri-alert-line me-1"></i><strong>Indikatif.</strong> Harga acuan global bukan harga transaksi. Gunakan kalkulasi untuk referensi negosiasi.</div>
      <div class="card">
         <div class="card-body">
            <form method="GET" action="{{ route('prices.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari komoditas, sumber, mata uang, atau status..."
                     value="{{ request('search') }}" aria-label="Cari harga acuan">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('prices.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Tanggal</th><th>Komoditas</th><th>Sumber</th><th>Harga</th><th>Mata Uang</th><th>Unit</th><th>Status</th>@if($canWrite)<th class="text-center">Aksi</th>@endif</tr></thead>
               <tbody>
                  @forelse($prices as $p)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->effective_date?->format('d M Y') }}</td>
                        <td>{{ $p->commodity->name ?? '-' }} {{ $p->variety ? '· '.$p->variety->name : '' }}</td>
                        <td>{{ $p->source }}</td>
                        <td>{{ number_format((float)$p->price, 2) }}</td>
                        <td>{{ $p->currency }}</td>
                        <td>{{ $p->unit }}</td>
                        <td><span class="badge {{ $p->status === 'active' ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $p->status }}</span></td>
                        @if($canWrite)
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1">
                              <a href="{{ route('prices.edit', $p->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record" data-id="{{ $p->id }}" data-name="{{ $p->source }}"><i class="ri-delete-bin-line"></i></button>
                           </div>
                        </td>
                        @endif
                     </tr>
                  @empty
                     <tr><td colspan="{{ $canWrite ? 9 : 8 }}" class="text-center py-4 text-muted">Belum ada harga acuan.</td></tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $prices->withQueryString()->links() }}
         </div>
      </div>
   </div>
@endsection

@if($canWrite)
@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function() {
  $('.delete-record').on('click', function() {
    let id=$(this).data('id'), name=$(this).data('name');
    let url="{{ route('prices.destroy', ':id') }}".replace(':id', id);
    window.AlertHandler.confirm('Hapus Harga?', `Hapus harga acuan "${name}"?`, 'Ya, Hapus!', function() {
      $.ajax({url, method:'DELETE', dataType:'json', headers:{'Accept':'application/json'}, data:{_token:'{{ csrf_token() }}'},
        success:function(r){ window.AlertHandler.handle(r); setTimeout(()=>location.reload(),1200); },
        error:function(x){ window.AlertHandler.handle(x.responseJSON); }
      });
    });
  });
});
</script>
@endsection
@endif
