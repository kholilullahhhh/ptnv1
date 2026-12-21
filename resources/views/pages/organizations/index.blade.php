@extends('layouts/layoutMaster')

@section('title', 'Manajemen Organisasi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data /</span> Organisasi
         </h4>
         <a href="{{ route('organizations.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Tambah Organisasi
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Organisasi (Kelompok, Koperasi, Eksportir)</h5>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('organizations.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari nama, email, atau telepon organisasi..."
                     value="{{ request('search') }}" aria-label="Cari organisasi">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('organizations.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Nama Organisasi</th>
                     <th>Jenis</th>
                     <th>User Penghubung</th>
                     <th>Kontak</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($organizations as $organization)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           <span class="fw-bold">{{ $organization->name }}</span>
                           @if ($organization->legal_name)
                              <br><small class="text-muted">{{ $organization->legal_name }}</small>
                           @endif
                        </td>
                        <td>
                           @if ($organization->type === 'kelompok')
                              <span class="badge bg-label-warning">Kelompok</span>
                           @elseif ($organization->type === 'cooperative')
                              <span class="badge bg-label-success">Koperasi</span>
                           @elseif ($organization->type === 'prosesor')
                              <span class="badge bg-label-info">Prosesor</span>
                           @else
                              <span class="badge bg-label-primary">Eksportir</span>
                           @endif
                        </td>
                        <td>
                           {{ $organization->user->name ?? '-' }}
                           @if ($organization->user)
                              <br><small class="text-muted">{{ $organization->user->email }}</small>
                           @endif
                        </td>
                        <td>
                           {{ $organization->phone ?? '-' }}
                           @if ($organization->email)
                              <br><small class="text-muted">{{ $organization->email }}</small>
                           @endif
                        </td>
                        <td>
                           @if ($organization->status === 'active')
                              <span class="badge bg-success">Aktif</span>
                           @else
                              <span class="badge bg-secondary">Non-Aktif</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-2">
                              <a href="{{ route('organizations.show', $organization->id) }}"
                                 class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="Detail">
                                 <i class="ri-eye-line"></i>
                              </a>
                              <a href="{{ route('organizations.edit', $organization->id) }}"
                                 class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit">
                                 <i class="ri-pencil-line"></i>
                              </a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                 data-id="{{ $organization->id }}" data-name="{{ $organization->name }}">
                                 <i class="ri-delete-bin-line"></i>
                              </button>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="7" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-building-line ri-3x mb-2"></i>
                              <p>Belum ada organisasi terdaftar.</p>
                              <a href="{{ route('organizations.create') }}" class="btn btn-sm btn-primary mt-2">
                                 <i class="ri-add-line me-1"></i> Tambah Organisasi
                              </a>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $organizations->withQueryString()->links() }}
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
            let url = "{{ route('organizations.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Organisasi?',
               `Apakah Anda yakin ingin menghapus "${name}"? Data yang dihapus tidak dapat dikembalikan.`,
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
