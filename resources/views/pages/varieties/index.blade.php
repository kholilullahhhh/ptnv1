@extends('layouts/layoutMaster')

@section('title', 'Varietas Kopi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a
                  href="{{ route('commodities.index') }}">Komoditas</a> /</span> Varietas
         </h4>
         <a href="{{ route('varieties.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Tambah Varietas
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Varietas</h5>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('varieties.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari nama atau slug varietas..."
                     value="{{ request('search') }}" aria-label="Cari varietas">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('varieties.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Nama Varietas</th>
                     <th>Komoditas</th>
                     <th>Slug</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($varieties as $variety)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           <span class="fw-bold">{{ $variety->name }}</span>
                           @if ($variety->description)
                              <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($variety->description, 60) }}</small>
                           @endif
                        </td>
                        <td><span class="badge bg-label-info">{{ $variety->commodity->name ?? '-' }}</span></td>
                        <td><code>{{ $variety->slug }}</code></td>
                        <td>
                           @if ($variety->is_active)
                              <span class="badge bg-success">Aktif</span>
                           @else
                              <span class="badge bg-secondary">Non-Aktif</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-2">
                              <a href="{{ route('varieties.edit', $variety->id) }}" class="btn btn-sm btn-outline-primary"
                                 data-bs-toggle="tooltip" title="Edit">
                                 <i class="ri-pencil-line"></i>
                              </a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                 data-id="{{ $variety->id }}" data-name="{{ $variety->name }}">
                                 <i class="ri-delete-bin-line"></i>
                              </button>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="6" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-plant-line ri-3x mb-2"></i>
                              <p>Belum ada varietas terdaftar.</p>
                              <a href="{{ route('varieties.create') }}" class="btn btn-sm btn-primary mt-2">
                                 <i class="ri-add-line me-1"></i> Tambah Varietas
                              </a>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $varieties->links() }}
         </div>
      </div>
   </div>
@endsection

@section('page-script')
   <script>
      document.addEventListener('DOMContentLoaded', function() {
         $('.delete-record').on('click', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let url = "{{ route('varieties.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Varietas?',
               `Apakah Anda yakin ingin menghapus varietas "${name}"?`,
               'Ya, Hapus!',
               function() {
                  $.ajax({
                     url: url,
                     method: 'DELETE',
                     dataType: 'json',
                     headers: {
                        'Accept': 'application/json'
                     },
                     data: {
                        _token: '{{ csrf_token() }}'
                     },
                     success: function(response) {
                        window.AlertHandler.handle(response);
                        setTimeout(() => {
                           window.location.reload();
                        }, 1500);
                     },
                     error: function(xhr) {
                        window.AlertHandler.handle(xhr.responseJSON);
                     }
                  });
               }
            );
         });
      });
   </script>
@endsection
