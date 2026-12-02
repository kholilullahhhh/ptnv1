@extends('layouts/layoutMaster')

@section('title', 'Grade Kopi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a
                  href="{{ route('commodities.index') }}">Komoditas</a> /</span> Grade
         </h4>
         <a href="{{ route('grades.create') }}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Tambah Grade
         </a>
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Grade</h5>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('grades.index') }}" class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control" placeholder="Cari kode atau nama grade..."
                     value="{{ request('search') }}" aria-label="Cari grade">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i> Reset</a>
               @endif
            </form>
            <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th style="width: 50px">#</th>
                     <th>Kode</th>
                     <th>Nama</th>
                     <th>Komoditas</th>
                     <th class="text-center">Rentang Skor</th>
                     <th class="text-center">Urutan</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($grades as $grade)
                     <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code class="fw-bold">{{ $grade->code }}</code></td>
                        <td>{{ $grade->name }}</td>
                        <td><span class="badge bg-label-info">{{ $grade->commodity->name ?? '-' }}</span></td>
                        <td class="text-center">
                           @if ($grade->min_score !== null && $grade->max_score !== null)
                              {{ $grade->min_score }} – {{ $grade->max_score }}
                           @else
                              <span class="text-muted">-</span>
                           @endif
                        </td>
                        <td class="text-center">{{ $grade->sort_order }}</td>
                        <td>
                           @if ($grade->is_active)
                              <span class="badge bg-success">Aktif</span>
                           @else
                              <span class="badge bg-secondary">Non-Aktif</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-2">
                              <a href="{{ route('grades.edit', $grade->id) }}" class="btn btn-sm btn-outline-primary"
                                 data-bs-toggle="tooltip" title="Edit">
                                 <i class="ri-pencil-line"></i>
                              </a>
                              <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                 data-id="{{ $grade->id }}" data-name="{{ $grade->code }}">
                                 <i class="ri-delete-bin-line"></i>
                              </button>
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="8" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-award-line ri-3x mb-2"></i>
                              <p>Belum ada grade terdaftar.</p>
                              <a href="{{ route('grades.create') }}" class="btn btn-sm btn-primary mt-2">
                                 <i class="ri-add-line me-1"></i> Tambah Grade
                              </a>
                           </div>
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
            {{ $grades->links() }}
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
            let url = "{{ route('grades.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Grade?',
               `Apakah Anda yakin ingin menghapus grade "${name}"?`,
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
