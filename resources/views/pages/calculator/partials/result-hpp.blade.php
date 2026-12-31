@php
    $h = $result['sections']['hpp'];
    $p = $result['sections']['production'] ?? [];
    $total = max(1, (float) $h['selling_price_per_kg_gb']);
    $parts = [
        ['label' => 'Bahan baku', 'value' => $h['raw_material_per_kg_gb'], 'color' => 'var(--bs-primary)'],
        ['label' => 'Proses variabel', 'value' => $h['variable_processing_per_kg_gb'], 'color' => 'var(--bs-info)'],
        ['label' => 'Overhead tetap', 'value' => $h['overhead_per_kg_gb'], 'color' => 'var(--bs-warning)'],
        ['label' => 'Margin', 'value' => max(0, $h['margin_amount']), 'color' => 'var(--bs-success)'],
    ];
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-money-dollar-circle-line me-1"></i>Struktur HPP &amp; harga jual</h5>
        <span class="calc-badge forest">Margin {{ calc_num($h['actual_margin_percent'], 2) }}%</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="calc-metric"><div class="label">Bahan baku per kg GB</div><div class="value">{{ calc_rp($h['raw_material_per_kg_gb']) }}</div><div class="sub">{{ calc_num(1 / max($p['rendemen_ratio'] ?? 1, 0.0001), 1) }} kg ceri / kg GB</div></div></div>
            <div class="col-md-4"><div class="calc-metric"><div class="label">Biaya proses + overhead</div><div class="value">{{ calc_rp($h['processing_total_per_kg_gb']) }}</div><div class="sub">Variabel {{ calc_rp($h['variable_processing_per_kg_gb']) }} + overhead {{ calc_rp($h['overhead_per_kg_gb']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric accent"><div class="label">Harga jual per kg GB</div><div class="value">{{ calc_rp($h['selling_price_per_kg_gb']) }}</div><div class="sub">HPP {{ calc_rp($h['hpp_per_kg_gb']) }} + margin {{ calc_rp($h['margin_amount']) }}</div></div></div>
        </div>

        <details class="calc-disclosure mb-0" @if($openDetails ?? false) open @endif>
            <summary>
                <span>
                    Rincian struktur HPP &amp; komposisi harga
                    <span class="summary-sub">Lihat komponen pembentuk HPP dan porsi setiap komponen pada harga jual.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="table-responsive">
                            <table class="calc-table calc-table-stack">
                                <thead><tr><th>Komponen HPP</th><th class="num">Nilai</th></tr></thead>
                                <tbody>
                                    <tr><td data-label="Komponen">Bahan baku ceri × rasio rendemen</td><td class="num" data-label="Nilai">{{ calc_rp($h['raw_material_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Biaya proses variabel</td><td class="num" data-label="Nilai">{{ calc_rp($h['variable_processing_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Overhead tetap teralokasi</td><td class="num" data-label="Nilai">{{ calc_rp($h['overhead_per_kg_gb']) }}</td></tr>
                                    <tr class="total-row"><td data-label="Komponen">HPP per kg Green Bean</td><td class="num" data-label="Nilai">{{ calc_rp($h['hpp_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Target margin ({{ calc_num($h['target_margin_percent'], 2) }}%)</td><td class="num" data-label="Nilai">{{ calc_rp($h['margin_amount']) }}</td></tr>
                                    <tr class="total-row"><td data-label="Komponen">Harga jual per kg Green Bean</td><td class="num" data-label="Nilai">{{ calc_rp($h['selling_price_per_kg_gb']) }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="fw-semibold mb-2">Komposisi harga jual</div>
                        @foreach($parts as $part)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>{{ $part['label'] }}</span>
                                    <span class="fw-semibold">{{ calc_rp($part['value']) }} · {{ calc_num(($part['value'] / $total) * 100, 1) }}%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ max(0, min(100, ($part['value'] / $total) * 100)) }}%; background: {{ $part['color'] }};" aria-valuenow="{{ round(($part['value'] / $total) * 100) }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </details>
    </div>
</div>
