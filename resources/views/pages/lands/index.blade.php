@extends('layouts/layoutMaster')

@section('title', 'Lahan Petani')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Lahan & Produksi /</span> Lahan Petani
         </h4>
         @if (in_array($role, ['super-admin', 'admin', 'farmer']))
            <a href="{{ route('lands.create') }}" class="btn btn-primary">
               <i class="ri-add-line me-1"></i> Tambah Lahan
            </a>
         @endif
      </div>

      <div class="card">
         <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Daftar Lahan</h5>
         </div>
         <div class="table-responsive">
            <table class="table table-hover">
               <thead>
                  <tr>
                     <th>#</th>
                     <th>Nama Lahan</th>
                     <th>Petani</th>
                     <th>Varietas</th>
                     <th>Luas (ha)</th>
                     <th>Status</th>
                     <th class="text-center">Aksi</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($lands as $i => $land)
                     <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                           <span class="fw-bold">{{ $land->name }}</span>
                           @if ($land->address)
                              <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($land->address, 60) }}</small>
                           @endif
                        </td>
                        <td>{{ $land->farmer->name ?? '-' }}</td>
                        <td>{{ $land->variety->name ?? '-' }}</td>
                        <td>{{ number_format((float) $land->area_hectares, 2) }}</td>
                        <td>
                           @php
                              $statusMap = [
                                  'draft' => ['bg-label-secondary', 'Draft'],
                                  'submitted' => ['bg-label-warning', 'Diajukan'],
                                  'verified' => ['bg-label-success', 'Terverifikasi'],
                                  'rejected' => ['bg-label-danger', 'Ditolak'],
                                  'revision' => ['bg-label-info', 'Revisi'],
                              ];
                              [$cls, $label] = $statusMap[$land->status] ?? ['bg-label-secondary', $land->status];
                           @endphp
                           <span class="badge {{ $cls }}">{{ $label }}</span>
                        </td>
                        <td class="text-center">
                           <div class="d-flex justify-content-center gap-1 flex-wrap">
                              <a href="{{ route('lands.show', $land->id) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                 <i class="ri-eye-line"></i>
                              </a>
                              @if (in_array($role, ['super-admin', 'admin']) || ($role === 'farmer' && $land->farmer_id === auth()->id()))
                                 @if (in_array($land->status, ['draft', 'rejected', 'revision']))
                                    <form action="{{ route('lands.submit', $land->id) }}" method="POST" class="d-inline">
                                       @csrf
                                       <button type="submit" class="btn btn-sm btn-outline-success" title="Ajukan Verifikasi"
                                          onclick="return confirm('Ajukan lahan ini untuk verifikasi?')">
                                          <i class="ri-send-plane-line"></i>
                                       </button>
                                    </form>
                                 @endif
                                 @if ($land->status !== 'verified')
                                    <a href="{{ route('lands.edit', $land->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                       <i class="ri-pencil-line"></i>
                                    </a>
                                 @endif
                                 <button type="button" class="btn btn-sm btn-outline-danger delete-record"
                                    data-id="{{ $land->id }}" data-name="{{ $land->name }}" title="Hapus">
                                    <i class="ri-delete-bin-line"></i>
                                 </button>
                              @endif
                           </div>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="7" class="text-center py-5">
                           <div class="text-muted">
                              <i class="ri-map-pin-2-line ri-3x mb-2"></i>
                              <p>Belum ada data lahan.</p>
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
            let url = "{{ route('lands.destroy', ':id') }}".replace(':id', id);

            window.AlertHandler.confirm(
               'Hapus Lahan?',
               `Hapus lahan "${name}"? Data yang dihapus tidak dapat dikembalikan.`,
               'Ya, Hapus!',
               function() {
                  $.ajax({
                     url: url,
                     method: 'DELETE',
                     dataType: 'json',
                     headers: { 'Accept': 'application/json' },
                     data: { _token: '{{ csrf_token() }}' },
                     success: function(response) {
                        window.AlertHandler.handle(response);
                        setTimeout(() => window.location.reload(), 1200);
                     },
                     error: function(xhr) { window.AlertHandler.handle(xhr.responseJSON); }
                  });
               }
            );
         });
      });
   </script>
@endsection
