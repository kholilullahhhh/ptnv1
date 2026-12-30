@if(!empty($result['warnings'] ?? []))
    <div class="alert alert-warning border-0 mb-3" role="alert">
        <div class="fw-semibold mb-1"><i class="ri-alert-line me-1"></i>Catatan validasi</div>
        <ul class="mb-0 ps-3">
            @foreach($result['warnings'] as $warning)
                <li>{{ $warning }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-1">
    @php
        $summaryCards = [
            ['label' => 'Biaya Budidaya / kg Ceri', 'value' => calc_rp($result['summary']['total_farm_cost_per_kg_ceri'] ?? 0), 'sub' => 'Pra-panen + panen + premi'],
            ['label' => 'Harga Ceri Merah', 'value' => calc_rp($result['summary']['harga_ceri_merah'] ?? 0), 'sub' => 'Asalan ' . calc_rp($result['summary']['harga_ceri_asalan'] ?? 0) . ' · Reject ' . calc_rp($result['summary']['harga_ceri_reject'] ?? 0)],
            ['label' => 'HPP / kg Green Bean', 'value' => calc_rp($result['summary']['hpp_per_kg_gb'] ?? 0), 'sub' => 'Termasuk overhead tetap'],
            ['label' => 'Harga Jual / kg GB', 'value' => calc_rp($result['summary']['selling_price_per_kg_gb'] ?? 0), 'sub' => 'Margin ' . calc_num($result['sections']['hpp']['actual_margin_percent'] ?? 0, 1) . '%'],
            ['label' => 'Laba Bulanan', 'value' => calc_rp($result['summary']['profit_monthly'] ?? 0), 'sub' => 'Status: ' . ($result['sections']['profit_bep']['status'] ?? '-'), 'accent' => true],
            ['label' => 'BEP Unit', 'value' => ($result['summary']['bep_units_kg'] ?? null) !== null ? calc_num($result['summary']['bep_units_kg'], 2) . ' kg' : 'Tidak tersedia', 'sub' => 'Omzet BEP ' . calc_rp($result['summary']['bep_revenue'] ?? 0)],
        ];
    @endphp
    @foreach($summaryCards as $card)
        <div class="col-sm-6 col-xl-4">
            <div class="calc-metric {{ !empty($card['accent']) ? 'accent' : '' }}">
                <div class="label">{{ $card['label'] }}</div>
                <div class="value">{{ $card['value'] }}</div>
                <div class="sub">{{ $card['sub'] }}</div>
            </div>
        </div>
    @endforeach
</div>
