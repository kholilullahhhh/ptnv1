@extends('layouts/layoutMaster')

@section('title', 'Verifikasi Lahan')

@section('content')
   @php $role = auth()->user()->role->slug ?? ''; @endphp
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-center mb-4">
         <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Lahan & Produksi /</span> Verifikasi Lahan</h4>
         @if (in_array($role, ['super-admin','admin','collector']))
            <a href="{{ route('verifications.create') }}" class="btn btn-primary"><i class="ri-shield-check-line me-1"></i> Buat Verifikasi</a>
         @endif
      </div>
      <div class="card">
         <div class="table-responsive">
            <table class="table table-hover">
               <thead><tr><th>#</th><th>Lahan</th><th>Petani</th><th>Collector</th><th>Tindakan</th><th>Tanggal</th><th>Catatan</th></tr></thead>
               <tbody>
                  @forelse($verifications as $i => $v)
                     @php
                        $map = ['approve'=>['bg-label-success','Disetujui'],'reject'=>['bg-label-danger','Ditolak'],'request_revision'=>['bg-label-warning','Revisi']];
                        [$cls,$lbl] = $map[$v->action] ?? ['bg-label-secondary',$v->action];
                     @endphp
                     <tr>
                        <td>{{ $i+1 }}</td>
                        <td>
                           <a href="{{ route('lands.show', $v->land_id) }}" class="fw-semibold">
                              {{ $v->land->name ?? '-' }}
                           </a>
                        </td>
                        <td>{{ $v->land->farmer->name ?? '-' }}</td>
                        <td>{{ $v->collector->name ?? '-' }}</td>
                        <td><span class="badge {{ $cls }}">{{ $lbl }}</span></td>
                        <td>{{ $v->verified_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($v->notes, 60) ?? '-' }}</td>
                     </tr>
                  @empty
                     <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada histori verifikasi.</td></tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
@endsection
