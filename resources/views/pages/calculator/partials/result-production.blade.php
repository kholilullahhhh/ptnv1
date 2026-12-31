@php
    $p = $result['sections']['production'];
    $comp = $result['sections']['rendemen_comparison'];
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-seedling-line me-1"></i>Hasil green bean &amp; perbandingan rendemen</h5>
        <span class="calc-badge forest">{{ calc_num($p['rendemen_percent'], 2) }}% · rasio {{ calc_num($p['rendemen_ratio'], 2) }}:1</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="calc-metric"><div class="label">Bahan baku per kg GB</div><div class="value">{{ calc_rp($p['raw_material_per_kg_gb']) }}</div><div class="sub">{{ calc_num($p['rendemen_ratio'], 3) }} kg ceri × {{ calc_rp($p['ceri_price']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric"><div class="label">Biaya pengolahan per kg GB</div><div class="value">{{ calc_rp($p['processing_total_per_kg_gb']) }}</div><div class="sub">Variabel {{ calc_rp($p['variable_processing_per_kg_gb']) }} + biaya tetap {{ calc_rp($p['overhead_per_kg_gb']) }}</div></div></div>
            <div class="col-md-4"><div class="calc-metric accent"><div class="label">HPP per kg green bean</div><div class="value">{{ calc_rp($p['hpp_per_kg_gb']) }}</div><div class="sub">Dari 1 ton ceri ≈ {{ calc_num($p['output_from_1_ton_ceri_kg'], 2) }} kg GB</div></div></div>
        </div>

        <details class="calc-disclosure" @if($openDetails ?? false) open @endif>
            <summary>
                <span>
                    Rincian komponen biaya pengolahan
                    <span class="summary-sub">Biaya pascapanen dan pembagian biaya tetap per kg green bean.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Komponen</th><th>Dasar hitung</th><th class="num">Per kg GB</th></tr></thead>
                        <tbody>
                            @foreach($p['items'] as $item)
                                <tr>
                                    <td data-label="Komponen">{{ $item['name'] }}</td>
                                    <td data-label="Dasar hitung"><span class="calc-badge">{{ $item['basis'] }}</span></td>
                                    <td class="num" data-label="Per kg GB">{{ calc_rp($item['per_kg_gb'] ?? 0) }}</td>
                                </tr>
                            @endforeach
                            <tr><td data-label="Komponen">Biaya tetap bulanan teralokasi</td><td data-label="Dasar hitung"><span class="calc-badge">per bulan ÷ kapasitas</span></td><td class="num" data-label="Per kg GB">{{ calc_rp($p['overhead_per_kg_gb']) }}</td></tr>
                            <tr class="total-row"><td colspan="2" data-label="">Total biaya pengolahan</td><td class="num" data-label="Per kg GB">{{ calc_rp($p['processing_total_per_kg_gb']) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </details>

        <div class="mt-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <div class="fw-semibold"><i class="ri-scales-3-line me-1"></i>Hasil green bean ideal vs konservatif</div>
                <span class="calc-note">Rumus sama, asumsi rendemen berbeda</span>
            </div>
            <div class="table-responsive">
                <table class="calc-table calc-table-stack">
                    <thead><tr><th>Komponen</th><th class="num">Ideal {{ calc_num($comp['ideal']['rendemen_percent'], 2) }}%</th><th class="num">Konservatif {{ calc_num($comp['conservative']['rendemen_percent'], 2) }}%</th><th class="num">Selisih</th></tr></thead>
                    <tbody>
                        <tr><td data-label="Komponen">Rasio konversi ceri ke green bean</td><td class="num" data-label="Ideal">{{ calc_num($comp['ideal']['rendemen_ratio'], 3) }}:1</td><td class="num" data-label="Konservatif">{{ calc_num($comp['conservative']['rendemen_ratio'], 3) }}:1</td><td class="num" data-label="Selisih">{{ calc_num($comp['difference']['ratio_difference'], 3) }}</td></tr>
                        <tr><td data-label="Komponen">Bahan baku per kg GB</td><td class="num" data-label="Ideal">{{ calc_rp($comp['ideal']['raw_material_per_kg_gb']) }}</td><td class="num" data-label="Konservatif">{{ calc_rp($comp['conservative']['raw_material_per_kg_gb']) }}</td><td class="num" data-label="Selisih">{{ calc_rp($comp['difference']['raw_material_per_kg_gb']) }}</td></tr>
                        <tr><td data-label="Komponen">Biaya pengolahan per kg GB</td><td class="num" data-label="Ideal">{{ calc_rp($comp['ideal']['processing_total_per_kg_gb']) }}</td><td class="num" data-label="Konservatif">{{ calc_rp($comp['conservative']['processing_total_per_kg_gb']) }}</td><td class="num" data-label="Selisih">{{ calc_rp($comp['difference']['processing_total_per_kg_gb']) }}</td></tr>
                        <tr class="total-row"><td data-label="Komponen">HPP per kg GB</td><td class="num" data-label="Ideal">{{ calc_rp($comp['ideal']['hpp_per_kg_gb']) }}</td><td class="num" data-label="Konservatif">{{ calc_rp($comp['conservative']['hpp_per_kg_gb']) }}</td><td class="num" data-label="Selisih">{{ calc_rp($comp['difference']['hpp_per_kg_gb']) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="calc-note mt-2"><i class="ri-information-line me-1"></i>{{ $comp['notes'] }}</div>
    </div>
</div>
