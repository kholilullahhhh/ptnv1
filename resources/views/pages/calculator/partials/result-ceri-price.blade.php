@php $p = $result['sections']['ceri_price']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-price-tag-3-line me-1"></i>Harga ceri berdasarkan kualitas</h5>
        <span class="calc-badge">Pembulatan Rp{{ calc_num($p['rounding_step'], 0) }}</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Ceri asalan</div><div class="value">{{ calc_rp($p['asalan_price']) }}</div><div class="sub">Harga sebelum pembulatan: {{ calc_rp($p['asalan_raw'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Ceri merah</div><div class="value">{{ calc_rp($p['ceri_merah_price']) }}</div><div class="sub">Pengali ×{{ calc_num($p['ceri_merah_multiplier'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Ceri reject</div><div class="value">{{ calc_rp($p['ceri_reject_price']) }}</div><div class="sub">Pengali ×{{ calc_num($p['ceri_reject_multiplier'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Keuntungan petani / kg ceri</div><div class="value">{{ calc_rp($p['farmer_profit_per_kg']) }}</div><div class="sub">{{ calc_num($p['farmer_margin_percent'], 1) }}% dari biaya kebun</div></div></div>
        </div>
        <details class="calc-disclosure mb-0" @if($openDetails ?? false) open @endif>
            <summary>
                <span>
                    Rincian harga per tipe ceri
                    <span class="summary-sub">Bandingkan harga sebelum dan sesudah pembulatan untuk setiap kualitas ceri.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Tipe ceri</th><th class="num">Harga sebelum pembulatan</th><th class="num">Pengali</th><th class="num">Harga berlaku</th></tr></thead>
                        <tbody>
                            <tr><td data-label="Tipe ceri">Ceri merah</td><td class="num" data-label="Sebelum pembulatan">{{ calc_rp($p['ceri_merah_raw'], 2) }}</td><td class="num" data-label="Pengali">×{{ calc_num($p['ceri_merah_multiplier'], 2) }}</td><td class="num fw-bold" data-label="Harga berlaku">{{ calc_rp($p['ceri_merah_price']) }}</td></tr>
                            <tr><td data-label="Tipe ceri">Asalan</td><td class="num" data-label="Sebelum pembulatan">{{ calc_rp($p['asalan_raw'], 2) }}</td><td class="num" data-label="Pengali">—</td><td class="num fw-bold" data-label="Harga berlaku">{{ calc_rp($p['asalan_price']) }}</td></tr>
                            <tr><td data-label="Tipe ceri">Reject</td><td class="num" data-label="Sebelum pembulatan">{{ calc_rp($p['ceri_reject_raw'], 2) }}</td><td class="num" data-label="Pengali">×{{ calc_num($p['ceri_reject_multiplier'], 2) }}</td><td class="num fw-bold" data-label="Harga berlaku">{{ calc_rp($p['ceri_reject_price']) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </details>
    </div>
</div>
