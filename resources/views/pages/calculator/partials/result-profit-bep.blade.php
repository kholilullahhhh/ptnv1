@php $pb = $result['sections']['profit_bep']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-line-chart-line me-1"></i>Analisis Profit & Break Even Point</h5>
        @php
            $statusMap = ['profit' => ['Laba', 'forest'], 'loss' => ['Rugi', 'danger'], 'break_even' => ['Impas', 'warn'], 'unavailable' => ['Tidak tersedia', 'warn']];
            [$statusLabel, $statusColor] = $statusMap[$pb['status']] ?? [$pb['status'], ''];
        @endphp
        <span class="calc-badge {{ $statusColor }}">{{ $statusLabel }}</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Omzet Bulanan</div><div class="value">{{ calc_rp($pb['revenue']) }}</div><div class="sub">{{ calc_num($pb['monthly_volume_kg'], 2) }} kg × {{ calc_rp($pb['selling_price_per_kg_gb']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Total Biaya Bulanan</div><div class="value">{{ calc_rp($pb['total_cost']) }}</div><div class="sub">Variabel {{ calc_rp($pb['variable_cost_total']) }} + tetap {{ calc_rp($pb['fixed_cost_total']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Laba Bulanan</div><div class="value">{{ calc_rp($pb['profit_monthly']) }}</div><div class="sub">Tahunan {{ calc_rp($pb['profit_annual']) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">BEP Unit</div><div class="value">{{ $pb['bep_units_kg'] !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : '—' }}</div><div class="sub">Omzet BEP {{ calc_rp($pb['bep_revenue']) }}</div></div></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="table-responsive">
                    <table class="calc-table">
                        <thead><tr><th>Komponen</th><th class="num">Nilai</th></tr></thead>
                        <tbody>
                            <tr><td>Harga jual per kg GB</td><td class="num">{{ calc_rp($pb['selling_price_per_kg_gb']) }}</td></tr>
                            <tr><td>Biaya variabel per kg GB</td><td class="num">{{ calc_rp($pb['variable_cost_per_kg_gb']) }}</td></tr>
                            <tr><td>Contribution margin per kg GB</td><td class="num">{{ calc_rp($pb['contribution_margin_per_kg_gb']) }}</td></tr>
                            <tr><td>Biaya tetap per bulan</td><td class="num">{{ calc_rp($pb['fixed_cost_per_month']) }}</td></tr>
                            <tr><td>Volume produksi bulanan</td><td class="num">{{ calc_num($pb['monthly_volume_kg'], 2) }} kg</td></tr>
                            <tr class="total-row"><td>BEP unit produksi</td><td class="num">{{ $pb['bep_units_kg'] !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : 'Tidak dapat dihitung' }}</td></tr>
                            <tr><td>BEP omzet</td><td class="num">{{ calc_rp($pb['bep_revenue']) }}</td></tr>
                            <tr><td>Margin of safety</td><td class="num">{{ $pb['margin_of_safety_kg'] !== null ? calc_num($pb['margin_of_safety_kg'], 2) . ' kg (' . calc_num($pb['margin_of_safety_percent'], 1) . '%)' : '—' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="calc-card mb-0" style="background: var(--calc-bg);">
                    <div class="calc-card-body">
                        <div class="fw-semibold mb-2">Validasi Model Biaya</div>
                        <div class="calc-kv"><span>Biaya tetap (fixed cost)</span><span>{{ calc_rp($pb['fixed_cost_per_month']) }}/bln</span></div>
                        <div class="calc-kv"><span>Biaya variabel / kg</span><span>{{ calc_rp($pb['variable_cost_per_kg_gb']) }}</span></div>
                        <div class="calc-kv"><span>Contribution margin / kg</span><span>{{ calc_rp($pb['contribution_margin_per_kg_gb']) }}</span></div>
                        <div class="calc-kv"><span>Laba / kg</span><span>{{ calc_rp($pb['profit_per_kg']) }}</span></div>
                        <div class="calc-note mt-3">BEP dihitung hanya bila harga jual melebihi biaya variabel per kg. Jika contribution margin ≤ 0, sistem menampilkan peringatan dan tidak menghasilkan angka BEP.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
