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
         <div class="card-body">
            <form method="GET" action="{{ route('farmers.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari nama, email, atau NIK petani..."
                     value="{{ request('search') }}" aria-label="Cari petani">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               <select name="farmer_group_id" class="form-select" style="max-width: 240px;"
                  aria-label="Filter kelompok">
                  <option value="">Semua kelompok</option>
                  @foreach (($groups ?? collect()) as $group)
                     <option value="{{ $group->id }}" {{ (int) request('farmer_group_id') === (int) $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                     </option>
                  @endforeach
               </select>
               @if (request('search') || request('farmer_group_id'))
                  <a href="{{ route('farmers.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Petani</th>
                     <th>Kelompok</th>
                     <th>NIK</th>
                     <th>Telepon</th>
                     <th>Kelengkapan</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($farmers as $farmer)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                           <span class="fw-bold">{{ $farmer->user->name ?? '-' }}</span>
                           <br><small class="text-muted">{{ $farmer->user->email ?? '-' }}</small>
                        </td>
                        <td>
                           @if ($farmer->group)
                              <span class="fw-medium">{{ $farmer->group->name }}</span>
                              @if ((int) $farmer->group->leader_user_id === (int) $farmer->user_id)
                                 <span class="badge bg-label-primary ms-1">Ketua</span>
                              @endif
                              @if ($farmer->group->status !== 'active')
                                 <span class="badge bg-label-secondary ms-1">Nonaktif</span>
                              @endif
                              <br><small class="text-muted">Ketua: {{ $farmer->group->leader->name ?? '-' }}</small>
                           @else
                              <span class="badge bg-label-danger">Tanpa kelompok</span>
                           @endif
                        </td>
                        <td><code>{{ $farmer->nik_display ?? '-' }}</code></td>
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
                                 data-id="{{ $farmer->id }}" data-name="{{ $farmer->user->name ?? $farmer->nik_display }}">
                                 <i class="ri-delete-bin-line"></i>
                              </button>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="7" class="text-center py-5">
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
            {{ $farmers->withQueryString()->links() }}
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
