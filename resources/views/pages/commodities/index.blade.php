@extends('layouts/layoutMaster')

@section('title', 'Komoditas Kopi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data /</span> Komoditas Kopi
         </h4>
         <div class="d-flex gap-2">
            <a href="{{ route('varieties.index') }}" class="btn btn-outline-secondary">
               <i class="ri-plant-line me-1"></i> Varietas
            </a>
            <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">
               <i class="ri-award-line me-1"></i> Grade
            </a>
            <a href="{{ route('commodities.create') }}" class="btn btn-primary">
               <i class="ri-add-line me-1"></i> Tambah Komoditas
            </a>
         </div>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Komoditas</h5>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('commodities.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari nama atau slug komoditas..."
                     value="{{ request('search') }}" aria-label="Cari komoditas">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('commodities.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Nama</th>
                     <th>Slug</th>
                     <th class="text-center">Varietas</th>
                     <th class="text-center">Grade</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($commodities as $commodity)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           <span class="fw-bold">{{ $commodity->name }}</span>
                           @if ($commodity->description)
                              <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($commodity->description, 80) }}</small>
                           @endif
                        </td>
                        <td><code>{{ $commodity->slug }}</code></td>
                        <td class="text-center">
                           <span class="badge bg-label-info rounded-pill">{{ $commodity->varieties->count() }}</span>
                        </td>
                        <td class="text-center">
                           <span class="badge bg-label-warning rounded-pill">{{ $commodity->grades->count() }}</span>
                        </td>
                        <td>
                           @if ($commodity->is_active)
                              <span class="badge bg-success">Aktif</span>
                           @else
                              <span class="badge bg-secondary">Non-Aktif</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-2">
                              <a href="{{ route('commodities.edit', $commodity->id) }}"
                                 class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                 <i class="ri-pencil-line"></i>
                              </a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                 data-id="{{ $commodity->id }}" data-name="{{ $commodity->name }}">
                                 <i class="ri-delete-bin-line"></i>
                              </button>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="7" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-seedling-line ri-3x mb-2"></i>
                              <p>Belum ada komoditas terdaftar.</p>
                              <a href="{{ route('commodities.create') }}" class="btn btn-sm btn-primary mt-2">
                                 <i class="ri-add-line me-1"></i> Tambah Komoditas
                              </a>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $commodities->links() }}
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
            let url = "{{ route('commodities.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Komoditas?',
               `Varietas dan grade pada "${name}" ikut terhapus. Lanjutkan?`,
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
