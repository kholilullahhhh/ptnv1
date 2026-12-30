@php
    $p = $result['sections']['production'];
    $comp = $result['sections']['rendemen_comparison'];
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-seedling-line me-1"></i>Produksi Green Bean & Perbandingan Rendemen</h5>
        <span class="calc-badge forest">{{ calc_num($p['rendemen_percent'], 2) }}% · rasio {{ calc_num($p['rendemen_ratio'], 2) }}:1</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="calc-metric"><div class="label">Bahan Baku / kg GB</div><div class="value">{{ calc_rp($p['raw_material_per_kg_gb']) }}</div><div class="sub">{{ calc_num($p['rendemen_ratio'], 3) }} kg ceri × {{ calc_rp($p['ceri_price']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric"><div class="label">Biaya Proses / kg GB</div><div class="value">{{ calc_rp($p['processing_total_per_kg_gb']) }}</div><div class="sub">Variabel {{ calc_rp($p['variable_processing_per_kg_gb']) }} + overhead {{ calc_rp($p['overhead_per_kg_gb']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric accent"><div class="label">HPP / kg Green Bean</div><div class="value">{{ calc_rp($p['hpp_per_kg_gb']) }}</div><div class="sub">Dari 1 ton ceri ≈ {{ calc_num($p['output_from_1_ton_ceri_kg'], 2) }} kg GB</div></div></div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <div class="calc-card h-100 mb-0">
                    <div class="calc-card-header"><h5 class="fs-6 mb-0">Rincian Biaya Proses (Rasio {{ calc_num($p['rendemen_ratio'], 2) }}:1)</h5></div>
                    <div class="calc-card-body p-0 table-responsive">
                        <table class="calc-table">
                            <thead><tr><th>Komponen</th><th>Basis</th><th class="num">Per kg GB</th></tr></thead>
                            <tbody>
                                @foreach($p['items'] as $item)
                                    <tr><td>{{ $item['name'] }}</td><td><span class="calc-badge">{{ $item['basis'] }}</span></td><td class="num">{{ calc_rp($item['per_kg_gb'] ?? 0) }}</td></tr>
                                @endforeach
                                <tr><td>Overhead tetap teralokasi</td><td><span class="calc-badge">per_month ÷ kapasitas</span></td><td class="num">{{ calc_rp($p['overhead_per_kg_gb']) }}</td></tr>
                                <tr class="total-row"><td colspan="2">Total biaya proses</td><td class="num">{{ calc_rp($p['processing_total_per_kg_gb']) }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="calc-card h-100 mb-0">
                    <div class="calc-card-header"><h5 class="fs-6 mb-0">Rendemen 5:1 vs 5,5:1 (Konservatif)</h5></div>
                    <div class="calc-card-body p-0 table-responsive">
                        <table class="calc-table">
                            <thead><tr><th>Metrik</th><th class="num">Ideal {{ calc_num($comp['ideal']['rendemen_percent'], 2) }}%</th><th class="num">Konservatif {{ calc_num($comp['conservative']['rendemen_percent'], 2) }}%</th><th class="num">Selisih</th></tr></thead>
                            <tbody>
                                <tr><td>Rasio konversi</td><td class="num">{{ calc_num($comp['ideal']['rendemen_ratio'], 3) }}:1</td><td class="num">{{ calc_num($comp['conservative']['rendemen_ratio'], 3) }}:1</td><td class="num">{{ calc_num($comp['difference']['ratio_difference'], 3) }}</td></tr>
                                <tr><td>Bahan baku / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['raw_material_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['conservative']['raw_material_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['difference']['raw_material_per_kg_gb']) }}</td></tr>
                                <tr><td>Biaya proses / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['processing_total_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['conservative']['processing_total_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['difference']['processing_total_per_kg_gb']) }}</td></tr>
                                <tr class="total-row"><td>HPP / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['hpp_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['conservative']['hpp_per_kg_gb']) }}</td><td class="num">{{ calc_rp($comp['difference']['hpp_per_kg_gb']) }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="calc-note"><i class="ri-information-line me-1"></i>{{ $comp['notes'] }}</div>
    </div>
</div>
