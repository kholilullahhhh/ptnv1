@php $c = $result['sections']['cultivation']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-plant-line me-1"></i>Rincian Biaya Budidaya & Panen per kg Ceri</h5>
        <span class="calc-badge forest">{{ calc_num($c['production_ceri_kg'], 2) }} kg ceri/tahun</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Produksi Ceri</div><div class="value">{{ calc_num($c['production_ceri_kg'], 2) }} kg</div><div class="sub">{{ calc_num($c['production_ceri_kg_per_ha'], 2) }} kg/ha · {{ calc_num($c['area_ha'], 2) }} ha</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Pra-Panen / kg Ceri</div><div class="value">{{ calc_rp($c['pre_harvest_per_kg_ceri']) }}</div><div class="sub">Total {{ calc_rp($c['pre_harvest_total']) }}/siklus</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Panen / kg Ceri</div><div class="value">{{ calc_rp($c['harvest_per_kg_ceri']) }}</div><div class="sub">Premi {{ calc_num($c['premium_percent'], 2) }}% = {{ calc_rp($c['premium_per_kg_ceri']) }}/kg</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Total Biaya / kg Ceri</div><div class="value">{{ calc_rp($c['total_cost_per_kg_ceri']) }}</div><div class="sub">Total {{ calc_rp($c['total_cost_per_ha']) }}/ha</div></div></div>
        </div>
        <div class="table-responsive">
            <table class="calc-table">
                <thead><tr><th>Aktivitas</th><th>Basis</th><th class="num">Kuantitas</th><th class="num">Satuan Biaya</th><th class="num">Per kg Ceri</th><th class="num">Total</th></tr></thead>
                <tbody>
                    @foreach($c['items'] as $item)
                        <tr>
                            <td><div class="fw-semibold">{{ $item['name'] }}</div><div class="calc-note">{{ $item['code'] }}</div></td>
                            <td><span class="calc-badge">{{ $item['basis'] }}</span></td>
                            <td class="num">{{ calc_num($item['quantity'], 2) }} {{ $item['unit'] }}</td>
                            <td class="num">{{ calc_rp($item['amount_per_unit']) }}</td>
                            <td class="num">{{ calc_rp($item['per_kg_ceri'] ?? 0, 2) }}</td>
                            <td class="num">{{ calc_rp($item['total_amount']) }}</td>
                        </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="4">Total biaya budidaya + panen</td>
                        <td class="num">{{ calc_rp($c['total_cost_per_kg_ceri'], 2) }}</td>
                        <td class="num">{{ calc_rp($c['total_cost_per_ha']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
