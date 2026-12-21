@php
  $lot = $product->lot ?? null;
  $processing = $product->processing ?? null;
  $sourceLot = $processing?->sourceLot ?? null;
  $originLand = $lot?->originLand ?? $sourceLot?->originLand ?? null;
  $farmer = $originLand?->farmer ?? $sourceLot?->owner ?? $lot?->owner ?? null;
  $farmerProfile = $farmer?->farmerProfile ?? null;
  $group = $farmerProfile?->group ?? null;
  $intake = $product->cooperativeIntake ?? null;
  $cooperative = $intake?->cooperative ?? $processing?->cooperative;
  $warehouseLocation = $intake?->location ?? $processing?->location;
  $hasChain = $lot || $processing || $intake;

  $steps = [
      [
          'icon' => 'ri-map-pin-line',
          'label' => 'Lahan',
          'value' => $originLand?->name ?? ($originLand?->land_code ?? '-'),
          'meta' => $originLand?->address,
      ],
      [
          'icon' => 'ri-user-line',
          'label' => 'Petani',
          'value' => $farmer?->name ?? '-',
          'meta' => $originLand?->altitude_label,
      ],
      [
          'icon' => 'ri-team-line',
          'label' => 'Kelompok',
          'value' => $group?->name ?? '-',
          'meta' => $group?->district,
      ],
      [
          'icon' => 'ri-flask-line',
          'label' => 'Prosesor',
          'value' => $processing?->processor?->name ?? '-',
          'meta' => $processing ? $processing->process_type_label . ' · ' . ucfirst((string) $processing->method) : null,
      ],
      [
          'icon' => 'ri-store-3-line',
          'label' => 'Gudang Koperasi',
          'value' => $cooperative?->name ?? ($warehouseLocation ?? '-'),
          'meta' => trim(($intake?->received_at?->format('d M Y') ?? '') . ($warehouseLocation ? ' · ' . $warehouseLocation : '')) ?: null,
      ],
  ];
@endphp

@if ($hasChain)
  <div class="lp-product-trace mb-5">
    <h2 class="h5 mb-3">
      <i class="ri-git-merge-line me-1" aria-hidden="true"></i> Rantai Pasok Produk
    </h2>
    <p class="text-muted mb-4">
      Stok produk ini telah melewati rantai <strong>Lahan → Petani → Kelompok → Prosesor → Gudang Koperasi</strong>.
      @if ($lot)
        Lot hasil olahan: <strong>{{ $lot->code }}</strong>.
      @endif
    </p>
    <div class="row g-3">
      @foreach ($steps as $step)
        <div class="col-sm-6 col-lg">
          <div class="border rounded-3 p-3 h-100 bg-light">
            <div class="d-flex align-items-center mb-2">
              <span class="avatar avatar-xs me-2">
                <span class="avatar-initial rounded-circle bg-label-primary">
                  <i class="{{ $step['icon'] }}"></i>
                </span>
              </span>
              <small class="text-muted text-uppercase fw-semibold">{{ $step['label'] }}</small>
            </div>
            <div class="fw-medium">{{ $step['value'] }}</div>
            @if ($step['meta'])
              <small class="text-muted d-block">{{ $step['meta'] }}</small>
            @endif
          </div>
        </div>
      @endforeach
    </div>
    @if ($processing)
      <div class="mt-3 small text-muted">
        Kode proses: <strong>{{ $processing->code }}</strong>
        @if ($processing->qc_score !== null)
          · Skor QC: <strong>{{ number_format((float) $processing->qc_score, 2) }}</strong>
          ({{ $processing->qcGrade->code ?? '-' }})
        @endif
        @if ($intake)
          · Penerimaan gudang: <strong>{{ $intake->code }}</strong>
        @endif
      </div>
    @endif
  </div>
@endif
