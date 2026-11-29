@extends('layouts/layoutMaster')

@section('title', 'Notifikasi')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Dashboard /</span> Notifikasi</h4>
    <form action="{{ route('notifications.readAll') }}" method="POST">@csrf
      <button class="btn btn-label-primary" type="submit"><i class="ri-mail-open-line me-1"></i>Tandai semua dibaca</button>
    </form>
  </div>
  <div class="card">
    <div class="list-group list-group-flush">
      @forelse($notifications as $n)
        @php $data = $n->data ?? []; @endphp
        <div class="list-group-item d-flex justify-content-between align-items-start {{ $n->read_at ? '' : 'bg-label-secondary' }}">
          <div class="me-3">
            <div class="fw-medium">{{ $data['title'] ?? class_basename($n->type) }}</div>
            <div class="text-muted small">{{ $data['message'] ?? '-' }}</div>
            <div class="text-muted small">{{ $n->created_at?->diffForHumans() }}</div>
          </div>
          @if(!$n->read_at)
            <form action="{{ route('notifications.read', $n->id) }}" method="POST">@csrf
              <button class="btn btn-sm btn-outline-primary">Baca</button>
            </form>
          @else
            <span class="badge bg-label-secondary">Dibaca</span>
          @endif
        </div>
      @empty
        <div class="p-4 text-center text-muted">Belum ada notifikasi.</div>
      @endforelse
    </div>
    @if($notifications->hasPages())
      <div class="card-footer">{{ $notifications->links() }}</div>
    @endif
  </div>
</div>
@endsection
