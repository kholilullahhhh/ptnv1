@php
    $pb = $result['sections']['profit_bep'];
    $statusMap = ['profit' => ['Laba', 'forest'], 'loss' => ['Rugi', 'danger'], 'break_even' => ['Impas', 'warn'], 'unavailable' => ['Tidak tersedia', 'warn']];
    [$statusLabel, $statusColor] = $statusMap[$pb['status']] ?? [$pb['status'], ''];
    $bepText = $pb['bep_units_kg'] !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : '—';
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-line-chart-line me-1"></i>Analisis profit &amp; titik impas (BEP)</h5>
        <span class="calc-badge {{ $statusColor }}">{{ $statusLabel }}</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Omzet bulanan</div><div class="value">{{ calc_rp($pb['revenue']) }}</div><div class="sub">{{ calc_num($pb['monthly_volume_kg'], 2) }} kg × {{ calc_rp($pb['selling_price_per_kg_gb']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Total biaya bulanan</div><div class="value">{{ calc_rp($pb['total_cost']) }}</div><div class="sub">Variabel {{ calc_rp($pb['variable_cost_total']) }} + tetap {{ calc_rp($pb['fixed_cost_total']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Laba bulanan</div><div class="value">{{ calc_rp($pb['profit_monthly']) }}</div><div class="sub">Tahunan {{ calc_rp($pb['profit_annual']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">BEP unit</div><div class="value">{{ $bepText }}</div><div class="sub">Omzet BEP {{ calc_rp($pb['bep_revenue']) }}</div></div></div>
        </div>

        <details class="calc-disclosure mb-0" @if($openDetails ?? false) open @endif>
            <summary>
                <span>
                    Rincian perhitungan BEP &amp; validasi model biaya
                    <span class="summary-sub">Komponen biaya tetap, biaya variabel, contribution margin, dan margin of safety.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="table-responsive">
                            <table class="calc-table calc-table-stack">
                                <thead><tr><th>Komponen</th><th class="num">Nilai</th></tr></thead>
                                <tbody>
                                    <tr><td data-label="Komponen">Harga jual per kg GB</td><td class="num" data-label="Nilai">{{ calc_rp($pb['selling_price_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Biaya variabel per kg GB</td><td class="num" data-label="Nilai">{{ calc_rp($pb['variable_cost_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Margin kontribusi per kg GB</td><td class="num" data-label="Nilai">{{ calc_rp($pb['contribution_margin_per_kg_gb']) }}</td></tr>
                                    <tr><td data-label="Komponen">Biaya tetap per bulan</td><td class="num" data-label="Nilai">{{ calc_rp($pb['fixed_cost_per_month']) }}</td></tr>
                                    <tr><td data-label="Komponen">Volume produksi bulanan</td><td class="num" data-label="Nilai">{{ calc_num($pb['monthly_volume_kg'], 2) }} kg</td></tr>
                                    <tr class="total-row"><td data-label="Komponen">BEP unit produksi</td><td class="num" data-label="Nilai">{{ $pb['bep_units_kg'] !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : 'Tidak dapat dihitung' }}</td></tr>
                                    <tr><td data-label="Komponen">BEP omzet</td><td class="num" data-label="Nilai">{{ calc_rp($pb['bep_revenue']) }}</td></tr>
                                    <tr><td data-label="Komponen">Margin of safety</td><td class="num" data-label="Nilai">{{ $pb['margin_of_safety_kg'] !== null ? calc_num($pb['margin_of_safety_kg'], 2) . ' kg (' . calc_num($pb['margin_of_safety_percent'], 1) . '%)' : '—' }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="fw-semibold mb-2">Validasi model biaya</div>
                        <div class="calc-kv"><span>Biaya tetap (fixed cost)</span><span>{{ calc_rp($pb['fixed_cost_per_month']) }}/bln</span></div>
                        <div class="calc-kv"><span>Biaya variabel per kg</span><span>{{ calc_rp($pb['variable_cost_per_kg_gb']) }}</span></div>
                        <div class="calc-kv"><span>Margin kontribusi per kg</span><span>{{ calc_rp($pb['contribution_margin_per_kg_gb']) }}</span></div>
                        <div class="calc-kv"><span>Laba per kg</span><span>{{ calc_rp($pb['profit_per_kg']) }}</span></div>
                        <div class="calc-note mt-3"><i class="ri-information-line me-1"></i>BEP dihitung hanya bila harga jual melebihi biaya variabel per kg. Jika margin kontribusi ≤ 0, sistem menampilkan peringatan dan tidak menghasilkan angka BEP.</div>
                    </div>
                </div>
            </div>
        </details>
    </div>
</div>
