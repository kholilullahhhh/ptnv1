@extends('layouts/layoutMaster')

@section('title', 'Data Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data /</span> Data Petani
         </h4>
         <a href="{{ route('farmers.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Tambah Profil Petani
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Profil Petani</h5>
         </div>
         <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Petani</th>
                     <th>NIK</th>
                     <th>Telepon</th>
                     <th>Kelengkapan</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($farmers as $index => $farmer)
                     <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                           <span class="fw-bold">{{ $farmer->user->name ?? '-' }}</span>
                           <br><small class="text-muted">{{ $farmer->user->email ?? '-' }}</small>
                        </td>
                        <td><code>{{ $farmer->nik }}</code></td>
                        <td>{{ $farmer->phone ?? '-' }}</td>
                        <td>
                           @if ($farmer->is_complete)
                              <span class="badge bg-label-success">Lengkap</span>
                           @else
                              <span class="badge bg-label-warning">Belum Lengkap</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-2">
                              <a href="{{ route('farmers.edit', $farmer->id) }}" class="btn btn-sm btn-outline-primary"
                                 data-bs-toggle="tooltip" title="Edit">
                                 <i class="ri-pencil-line"></i>
                              </a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                 data-id="{{ $farmer->id }}" data-name="{{ $farmer->user->name ?? $farmer->nik }}">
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
                              <p>Belum ada profil petani terdaftar.</p>
                              <small>Pastikan user dengan role <strong>farmer</strong> sudah dibuat melalui
                                 <a href="{{ route('user.create') }}">Manajemen User</a>, lalu tambahkan profilnya
                                 di sini.</small>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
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
            let url = "{{ route('farmers.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Profil Petani?',
               `Apakah Anda yakin ingin menghapus profil "${name}"? Akun user tidak ikut terhapus.`,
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
