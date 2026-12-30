@php $h = $result['sections']['hpp']; $p = $result['sections']['production']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-money-dollar-circle-line me-1"></i>Struktur HPP & Penetapan Harga Jual</h5>
        <span class="calc-badge forest">Margin {{ calc_num($h['actual_margin_percent'], 2) }}%</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="calc-metric"><div class="label">Bahan Baku</div><div class="value">{{ calc_rp($h['raw_material_per_kg_gb']) }}</div><div class="sub">{{ calc_num(1 / max($p['rendemen_ratio'], 0.0001), 1) }} kg ceri / kg GB</div></div></div>
            <div class="col-md-4"><div class="calc-metric"><div class="label">Biaya Proses + Overhead</div><div class="value">{{ calc_rp($h['processing_total_per_kg_gb']) }}</div><div class="sub">Variabel {{ calc_rp($h['variable_processing_per_kg_gb']) }} + overhead {{ calc_rp($h['overhead_per_kg_gb']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric accent"><div class="label">Harga Jual / kg GB</div><div class="value">{{ calc_rp($h['selling_price_per_kg_gb']) }}</div><div class="sub">HPP {{ calc_rp($h['hpp_per_kg_gb']) }} + margin {{ calc_rp($h['margin_amount']) }}</div></div></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="table-responsive">
                    <table class="calc-table">
                        <thead><tr><th>Komponen HPP</th><th class="num">Nilai</th></tr></thead>
                        <tbody>
                            <tr><td>Bahan baku ceri × rasio rendemen</td><td class="num">{{ calc_rp($h['raw_material_per_kg_gb']) }}</td></tr>
                            <tr><td>Biaya proses variabel</td><td class="num">{{ calc_rp($h['variable_processing_per_kg_gb']) }}</td></tr>
                            <tr><td>Overhead tetap teralokasi</td><td class="num">{{ calc_rp($h['overhead_per_kg_gb']) }}</td></tr>
                            <tr class="total-row"><td>HPP per kg Green Bean</td><td class="num">{{ calc_rp($h['hpp_per_kg_gb']) }}</td></tr>
                            <tr><td>Target margin ({{ calc_num($h['target_margin_percent'], 2) }}%)</td><td class="num">{{ calc_rp($h['margin_amount']) }}</td></tr>
                            <tr class="total-row"><td>Harga Jual per kg Green Bean</td><td class="num">{{ calc_rp($h['selling_price_per_kg_gb']) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-7">
                @php
                    $total = max(1, (float) $h['selling_price_per_kg_gb']);
                    $parts = [
                        ['label' => 'Bahan Baku', 'value' => $h['raw_material_per_kg_gb'], 'color' => '#696cff'],
                        ['label' => 'Proses Variabel', 'value' => $h['variable_processing_per_kg_gb'], 'color' => '#03c3ec'],
                        ['label' => 'Overhead Tetap', 'value' => $h['overhead_per_kg_gb'], 'color' => '#ffab00'],
                        ['label' => 'Margin', 'value' => max(0, $h['margin_amount']), 'color' => '#71dd37'],
                    ];
                @endphp
                <div class="fw-semibold mb-2">Komposisi Harga Jual</div>
                @foreach($parts as $part)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ $part['label'] }}</span>
                            <span class="fw-semibold">{{ calc_rp($part['value']) }} · {{ calc_num(($part['value'] / $total) * 100, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px; background: rgba(67, 89, 113, 0.1);">
                            <div class="progress-bar" role="progressbar" style="width: {{ max(0, min(100, ($part['value'] / $total) * 100)) }}%; background: {{ $part['color'] }};" aria-valuenow="{{ round(($part['value'] / $total) * 100) }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
