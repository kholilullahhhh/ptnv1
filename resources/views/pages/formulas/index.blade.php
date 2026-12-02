@extends('layouts/layoutMaster')
@section('title', 'Formula Harga')
@section('content')
@php $role=auth()->user()->role->slug??''; $canWrite=in_array($role,['super-admin','admin']); @endphp
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Harga Acuan /</span> Formula Harga</h4>
    @if($canWrite)<a href="{{ route('formulas.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Tambah Formula</a>@endif
  </div>
  <div class="card">
    <div class="card-body">
      <form method="GET" action="{{ route('formulas.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
        <div class="input-group" style="max-width: 420px;">
          <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
          <input type="search" name="search" class="form-control" placeholder="Cari nama, komoditas, varietas, atau grade..."
            value="{{ request('search') }}" aria-label="Cari formula">
        </div>
        <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
        @if (request('search'))
          <a href="{{ route('formulas.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
        @endif
      </form>
      <div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>#</th><th>Nama</th><th>Komoditas</th><th>Biaya Olah/kg</th><th>Distribusi/kg</th><th>Margin %</th><th>Target</th><th>Aktif</th>@if($canWrite)<th class="text-center">Aksi</th>@endif</tr></thead>
    <tbody>
      @forelse($formulas as $f)
      <tr>
        <td>{{ $loop->iteration }}</td><td>{{ $f->name }}</td><td>{{ $f->commodity->name ?? '-' }}</td>
        <td>{{ number_format((float)$f->processing_cost_per_kg,2) }}</td>
        <td>{{ number_format((float)$f->distribution_cost_per_kg,2) }}</td>
        <td>{{ number_format((float)$f->margin_percent,2) }}%</td>
        <td>{{ $f->target_currency }}</td>
        <td><span class="badge {{ $f->is_active?'bg-label-success':'bg-label-secondary' }}">{{ $f->is_active?'Ya':'Tidak' }}</span></td>
        @if($canWrite)
        <td class="text-center"><div class="d-flex justify-content-center gap-1">
          <a href="{{ route('formulas.edit',$f->id) }}" class="btn btn-sm btn-outline-primary"><i class="ri-pencil-line"></i></a>
          <button type="button" class="btn btn-sm btn-outline-danger delete-record" data-id="{{ $f->id }}" data-name="{{ $f->name }}"><i class="ri-delete-bin-line"></i></button>
        </div></td>
        @endif
      </tr>
      @empty<tr><td colspan="{{ $canWrite?9:8 }}" class="text-center py-4 text-muted">Belum ada formula.</td></tr>@endforelse
    </tbody>
  </table></div>
      {{ $formulas->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
@if($canWrite)
@section('page-script')
<script>
document.addEventListener('DOMContentLoaded',function(){
  $('.delete-record').on('click',function(){
    let id=$(this).data('id'),name=$(this).data('name');
    let url="{{ route('formulas.destroy',':id') }}".replace(':id',id);
    window.AlertHandler.confirm('Hapus Formula?',`Hapus "${name}"?`,'Ya, Hapus!',function(){
      $.ajax({url,method:'DELETE',dataType:'json',headers:{'Accept':'application/json'},data:{_token:'{{ csrf_token() }}'},
        success:function(r){window.AlertHandler.handle(r);setTimeout(()=>location.reload(),1200);},
        error:function(x){window.AlertHandler.handle(x.responseJSON);}
      });
    });
  });
});
</script>
@endsection
@endif
