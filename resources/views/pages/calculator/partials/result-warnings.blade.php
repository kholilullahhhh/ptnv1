@if(!empty($result['warnings'] ?? []))
    <div class="alert alert-warning border-0 mb-3" role="alert">
        <div class="fw-semibold mb-1"><i class="ri-alert-line me-1"></i>Perlu diperhatikan</div>
        <ul class="mb-0 ps-3">
            @foreach($result['warnings'] as $warning)
                <li>{{ $warning }}</li>
            @endforeach
        </ul>
    </div>
@endif
