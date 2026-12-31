@php
    $profitStatusMap = ['profit' => 'Laba', 'loss' => 'Rugi', 'break_even' => 'Impas', 'unavailable' => 'Belum dapat dihitung'];
    $profitStatus = $profitStatusMap[$result['sections']['profit_bep']['status'] ?? ''] ?? '-';
@endphp
<div class="row g-3 mb-1">
    @php
        $summaryCards = [
            ['label' => 'Biaya kebun / kg ceri', 'value' => calc_rp($result['summary']['total_farm_cost_per_kg_ceri'] ?? 0), 'sub' => 'Pra-panen + panen + premi'],
            ['label' => 'Harga ceri merah', 'value' => calc_rp($result['summary']['harga_ceri_merah'] ?? 0), 'sub' => 'Asalan ' . calc_rp($result['summary']['harga_ceri_asalan'] ?? 0) . ' · Reject ' . calc_rp($result['summary']['harga_ceri_reject'] ?? 0)],
            ['label' => 'HPP per kg green bean', 'value' => calc_rp($result['summary']['hpp_per_kg_gb'] ?? 0), 'sub' => 'Termasuk biaya tetap teralokasi'],
            ['label' => 'Harga jual per kg green bean', 'value' => calc_rp($result['summary']['selling_price_per_kg_gb'] ?? 0), 'sub' => 'Margin aktual ' . calc_num($result['sections']['hpp']['actual_margin_percent'] ?? 0, 1) . '%'],
            ['label' => 'Estimasi laba bulanan', 'value' => calc_rp($result['summary']['profit_monthly'] ?? 0), 'sub' => 'Status: ' . $profitStatus, 'accent' => true],
            ['label' => 'Titik impas (BEP)', 'value' => ($result['summary']['bep_units_kg'] ?? null) !== null ? calc_num($result['summary']['bep_units_kg'], 2) . ' kg' : 'Belum dapat dihitung', 'sub' => 'Omzet minimal ' . calc_rp($result['summary']['bep_revenue'] ?? 0)],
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
<div class="calc-note mb-3"><i class="ri-information-line me-1"></i>Semua angka adalah estimasi berdasarkan input skenario dan parameter yang berlaku, bukan harga transaksi final.</div>
