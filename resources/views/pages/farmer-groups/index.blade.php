@extends('layouts/layoutMaster')

@section('title', 'Kelompok Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data /</span> Kelompok Petani
         </h4>
         <a href="{{ route('farmer-groups.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Tambah Kelompok
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Kelompok Petani</h5>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('farmer-groups.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control"
                     placeholder="Cari nama kelompok, desa, atau ketua..." value="{{ request('search') }}"
                     aria-label="Cari kelompok petani">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('farmer-groups.index') }}" class="btn btn-outline-secondary">
                     <i class="ri-refresh-line me-1"></i> Reset
                  </a>
               @endif
            </form>

            <div class="table-responsive">
               <table class="table table-hover">
                  <thead>
                     <tr>
                        <th style="width: 50px">#</th>
                        <th>Kelompok</th>
                        <th>Ketua Kelompok</th>
                        <th>Lokasi</th>
                        <th class="text-center">Anggota</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse($groups as $group)
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                           <td>
                              <a href="{{ route('farmer-groups.show', $group->id) }}" class="fw-bold">{{ $group->name }}</a>
                              @if ($group->founded_at)
                                 <br><small class="text-muted">Berdiri {{ $group->founded_at->format('d M Y') }}</small>
                              @endif
                           </td>
                           <td>
                              @if ($group->leader)
                                 <span class="fw-medium">{{ $group->leader->name }}</span>
                                 <br><small class="text-muted">{{ $group->leader->email }}</small>
                              @else
                                 <span class="badge bg-label-danger">Belum ada ketua</span>
                              @endif
                           </td>
                           <td>{{ $group->locationLabel() }}</td>
                           <td class="text-center">
                              <span class="badge bg-label-info">{{ $group->profiles_count }} petani</span>
                           </td>
                           <td class="text-center">
                              @if ($group->status === 'active')
                                 <span class="badge bg-label-success">Aktif</span>
                              @else
                                 <span class="badge bg-label-secondary">Nonaktif</span>
                              @endif
                           </td>
                           <td class="text-center">
                              <div class="d-flex justify-content-center gap-2">
                                 <a href="{{ route('farmer-groups.show', $group->id) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Lihat Anggota"><i class="ri-eye-line"></i></a>
                                 <a href="{{ route('farmer-groups.edit', $group->id) }}"
                                    class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                    <i class="ri-pencil-line"></i>
                                 </a>
                                 <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                    data-id="{{ $group->id }}" data-name="{{ $group->name }}">
                                    <i class="ri-delete-bin-line"></i>
                                 </button>
                              </div>
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="7" class="text-center py-5">
                              <div class="text-muted">
                                 <i class="ri-group-line ri-3x mb-2"></i>
                                 <p>Belum ada kelompok petani terdaftar.</p>
                                 <small>Tambahkan kelompok terlebih dahulu agar setiap petani dapat memiliki
                                    kelompok dan ketua.</small>
                              </div>
                           </td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
            {{ $groups->withQueryString()->links() }}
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
            let url = "{{ route('farmer-groups.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Kelompok Petani?',
               `Apakah Anda yakin ingin menghapus kelompok "${name}"?`,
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
