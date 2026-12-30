@php $p = $result['sections']['ceri_price']; @endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-price-tag-3-line me-1"></i>Harga Pembelian Berdasarkan Tipe Ceri</h5>
        <span class="calc-badge">Pembulatan Rp{{ calc_num($p['rounding_step'], 0) }}</span>
    </div>
    <div class="calc-card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Ceri Asalan</div><div class="value">{{ calc_rp($p['asalan_price']) }}</div><div class="sub">Mentah: {{ calc_rp($p['asalan_raw'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Ceri Merah</div><div class="value">{{ calc_rp($p['ceri_merah_price']) }}</div><div class="sub">Multiplier ×{{ calc_num($p['ceri_merah_multiplier'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Ceri Reject</div><div class="value">{{ calc_rp($p['ceri_reject_price']) }}</div><div class="sub">Multiplier ×{{ calc_num($p['ceri_reject_multiplier'], 2) }}</div></div></div>
            <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Margin Petani / kg Ceri</div><div class="value">{{ calc_rp($p['farmer_profit_per_kg']) }}</div><div class="sub">{{ calc_num($p['farmer_margin_percent'], 1) }}% dari biaya budidaya</div></div></div>
        </div>
        <div class="table-responsive">
            <table class="calc-table">
                <thead><tr><th>Tipe Ceri</th><th class="num">Harga Mentah</th><th class="num">Pembulatan</th><th class="num">Harga Berlaku</th></tr></thead>
                <tbody>
                    <tr><td>Ceri Merah</td><td class="num">{{ calc_rp($p['ceri_merah_raw'], 2) }}</td><td class="num">×{{ calc_num($p['ceri_merah_multiplier'], 2) }}</td><td class="num fw-bold">{{ calc_rp($p['ceri_merah_price']) }}</td></tr>
                    <tr><td>Asalan</td><td class="num">{{ calc_rp($p['asalan_raw'], 2) }}</td><td class="num">—</td><td class="num fw-bold">{{ calc_rp($p['asalan_price']) }}</td></tr>
                    <tr><td>Reject</td><td class="num">{{ calc_rp($p['ceri_reject_raw'], 2) }}</td><td class="num">×{{ calc_num($p['ceri_reject_multiplier'], 2) }}</td><td class="num fw-bold">{{ calc_rp($p['ceri_reject_price']) }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
