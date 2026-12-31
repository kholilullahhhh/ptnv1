@php $c = $result['sections']['cultivation']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-plant-line me-1"></i>Rincian biaya kebun &amp; panen per kg ceri</h5>
        <span class="calc-badge forest">{{ calc_num($c['production_ceri_kg'], 2) }} kg ceri/siklus</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Perkiraan panen ceri</div><div class="value">{{ calc_num($c['production_ceri_kg'], 2) }} kg</div><div class="sub">{{ calc_num($c['production_ceri_kg_per_ha'], 2) }} kg/ha · {{ calc_num($c['area_ha'], 2) }} ha</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Biaya pra-panen / kg ceri</div><div class="value">{{ calc_rp($c['pre_harvest_per_kg_ceri']) }}</div><div class="sub">Total {{ calc_rp($c['pre_harvest_total']) }}/siklus</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Biaya panen / kg ceri</div><div class="value">{{ calc_rp($c['harvest_per_kg_ceri']) }}</div><div class="sub">Premi {{ calc_num($c['premium_percent'], 2) }}% = {{ calc_rp($c['premium_per_kg_ceri']) }}/kg</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Total biaya per kg ceri</div><div class="value">{{ calc_rp($c['total_cost_per_kg_ceri']) }}</div><div class="sub">Total {{ calc_rp($c['total_cost_per_ha']) }}/ha</div></div></div>
        </div>
        <details class="calc-disclosure mb-0" @if($openDetails ?? false) open @endif>
            <summary>
                <span>
                    Rincian biaya per kegiatan
                    <span class="summary-sub">Lihat komponen biaya budidaya dan panen serta nilai per kg ceri.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Kegiatan</th><th>Dasar hitung</th><th class="num">Kuantitas</th><th class="num">Biaya satuan</th><th class="num">Per kg ceri</th><th class="num">Total</th></tr></thead>
                        <tbody>
                            @foreach($c['items'] as $item)
                                <tr>
                                    <td data-label="Kegiatan">
                                        <div>
                                            <div class="fw-semibold">{{ $item['name'] }}</div>
                                            <div class="calc-note">{{ $item['code'] }}</div>
                                        </div>
                                    </td>
                                    <td data-label="Dasar hitung"><span class="calc-badge">{{ $item['basis'] }}</span></td>
                                    <td class="num" data-label="Kuantitas">{{ calc_num($item['quantity'], 2) }} {{ $item['unit'] }}</td>
                                    <td class="num" data-label="Biaya satuan">{{ calc_rp($item['amount_per_unit']) }}</td>
                                    <td class="num" data-label="Per kg ceri">{{ calc_rp($item['per_kg_ceri'] ?? 0, 2) }}</td>
                                    <td class="num" data-label="Total">{{ calc_rp($item['total_amount']) }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td colspan="4" data-label="">Total biaya budidaya + panen</td>
                                <td class="num" data-label="Per kg ceri">{{ calc_rp($c['total_cost_per_kg_ceri'], 2) }}</td>
                                <td class="num" data-label="Total">{{ calc_rp($c['total_cost_per_ha']) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </details>
    </div>
</div>
