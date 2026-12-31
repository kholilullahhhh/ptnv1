@php
    $summary = $result['summary'] ?? [];
    $sections = $result['sections'] ?? [];
    $moduleKey = $module ?? 'cultivation';
    $hero = [
        'eyebrow' => 'Hasil estimasi',
        'label' => 'Ringkasan perhitungan',
        'value' => '—',
        'sub' => '',
        'secondary' => [],
    ];

    if ($moduleKey === 'cultivation') {
        $c = $sections['cultivation'] ?? [];
        $hero = [
            'eyebrow' => 'Hasil estimasi biaya kebun',
            'label' => 'Total biaya budidaya per kg ceri',
            'value' => calc_rp($c['total_cost_per_kg_ceri'] ?? 0),
            'sub' => 'Total ' . calc_rp($c['total_cost_per_ha'] ?? 0) . ' per siklus untuk ' . calc_num($c['area_ha'] ?? 0, 2) . ' ha',
            'secondary' => [
                ['label' => 'Perkiraan panen ceri', 'value' => calc_num($c['production_ceri_kg'] ?? 0, 2) . ' kg'],
                ['label' => 'Biaya pra-panen', 'value' => calc_rp($c['pre_harvest_per_kg_ceri'] ?? 0) . '/kg'],
                ['label' => 'Biaya panen', 'value' => calc_rp($c['harvest_per_kg_ceri'] ?? 0) . '/kg'],
                ['label' => 'Premi tambahan', 'value' => calc_num($c['premium_percent'] ?? 0, 2) . '%'],
            ],
        ];
    } elseif ($moduleKey === 'ceri-price') {
        $p = $sections['ceri_price'] ?? [];
        $hero = [
            'eyebrow' => 'Hasil estimasi harga ceri',
            'label' => 'Harga ceri merah per kg',
            'value' => calc_rp($p['ceri_merah_price'] ?? 0),
            'sub' => 'Dihitung dari biaya budidaya dan kualitas ceri merah',
            'secondary' => [
                ['label' => 'Ceri asalan', 'value' => calc_rp($p['asalan_price'] ?? 0)],
                ['label' => 'Ceri reject', 'value' => calc_rp($p['ceri_reject_price'] ?? 0)],
                ['label' => 'Margin petani / kg', 'value' => calc_rp($p['farmer_profit_per_kg'] ?? 0)],
                ['label' => 'Pengali harga merah', 'value' => '×' . calc_num($p['ceri_merah_multiplier'] ?? 0, 2)],
            ],
        ];
    } elseif ($moduleKey === 'production') {
        $p = $sections['production'] ?? [];
        $comp = $sections['rendemen_comparison'] ?? [];
        $hero = [
            'eyebrow' => 'Hasil estimasi green bean',
            'label' => 'HPP per kg green bean',
            'value' => calc_rp($p['hpp_per_kg_gb'] ?? 0),
            'sub' => 'Bahan baku + biaya pengolahan per kg green bean',
            'secondary' => [
                ['label' => 'Hasil GB dari 1 ton ceri', 'value' => calc_num($p['output_from_1_ton_ceri_kg'] ?? 0, 2) . ' kg'],
                ['label' => 'Rasio rendemen ideal', 'value' => calc_num($p['rendemen_ratio'] ?? 0, 2) . ':1'],
                ['label' => 'HPP rendemen konservatif', 'value' => calc_rp($comp['conservative']['hpp_per_kg_gb'] ?? 0)],
                ['label' => 'Selisih HPP konservatif', 'value' => calc_rp($comp['difference']['hpp_per_kg_gb'] ?? 0)],
            ],
        ];
    } elseif ($moduleKey === 'hpp') {
        $h = $sections['hpp'] ?? [];
        $hero = [
            'eyebrow' => 'Hasil estimasi HPP & harga jual',
            'label' => 'Rekomendasi harga jual per kg green bean',
            'value' => calc_rp($h['selling_price_per_kg_gb'] ?? 0),
            'sub' => 'HPP ' . calc_rp($h['hpp_per_kg_gb'] ?? 0) . ' + target keuntungan ' . calc_num($h['actual_margin_percent'] ?? 0, 1) . '%',
            'secondary' => [
                ['label' => 'HPP per kg GB', 'value' => calc_rp($h['hpp_per_kg_gb'] ?? 0)],
                ['label' => 'Bahan baku / kg GB', 'value' => calc_rp($h['raw_material_per_kg_gb'] ?? 0)],
                ['label' => 'Biaya proses + overhead', 'value' => calc_rp($h['processing_total_per_kg_gb'] ?? 0)],
                ['label' => 'Target keuntungan', 'value' => calc_num($h['target_margin_percent'] ?? 0, 1) . '%'],
            ],
        ];
    } elseif ($moduleKey === 'profit-bep') {
        $pb = $sections['profit_bep'] ?? [];
        $statusMap = ['profit' => 'Laba', 'loss' => 'Rugi', 'break_even' => 'Impas', 'unavailable' => 'Belum dapat dihitung'];
        $hero = [
            'eyebrow' => 'Hasil estimasi laba & titik impas',
            'label' => 'Estimasi laba bulanan',
            'value' => calc_rp($pb['profit_monthly'] ?? 0),
            'sub' => 'Status: ' . ($statusMap[$pb['status'] ?? ''] ?? '-') . ' · omzet bulanan ' . calc_rp($pb['revenue'] ?? 0),
            'secondary' => [
                ['label' => 'Volume minimal (BEP)', 'value' => ($pb['bep_units_kg'] ?? null) !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : 'Tidak tersedia'],
                ['label' => 'Omzet minimal (BEP)', 'value' => calc_rp($pb['bep_revenue'] ?? 0)],
                ['label' => 'Biaya tetap / bulan', 'value' => calc_rp($pb['fixed_cost_per_month'] ?? 0)],
                ['label' => 'Margin kontribusi / kg', 'value' => calc_rp($pb['contribution_margin_per_kg_gb'] ?? 0)],
            ],
        ];
    } elseif ($moduleKey === 'distribution') {
        $d = $sections['distribution'] ?? [];
        $components = $d['components'] ?? [];
        $petani = $components['petani'] ?? [];
        $hero = [
            'eyebrow' => 'Hasil simulasi pembagian nilai',
            'label' => 'Nilai yang diterima petani per kg GB',
            'value' => calc_rp($petani['amount'] ?? 0),
            'sub' => calc_num($petani['percent'] ?? 0, 1) . '% dari total harga jual per kg green bean',
            'secondary' => [],
        ];
        foreach (['kolektor', 'prosesor', 'koperasi'] as $actor) {
            if (! isset($components[$actor])) {
                continue;
            }
            $hero['secondary'][] = [
                'label' => ($components[$actor]['label'] ?? ucfirst($actor)) . ' (' . calc_num($components[$actor]['percent'] ?? 0, 1) . '%)',
                'value' => calc_rp($components[$actor]['amount'] ?? 0),
            ];
        }
    }
@endphp

@include('pages.calculator.partials.result-warnings', ['result' => $result])

<div class="calc-result-hero">
    <div class="calc-hero-grid">
        <div>
            <div class="eyebrow">{{ $hero['eyebrow'] }}</div>
            <div class="main-label">{{ $hero['label'] }}</div>
            <div class="main-value">{{ $hero['value'] }}</div>
            @if($hero['sub'] !== '')
                <div class="main-sub">{{ $hero['sub'] }}</div>
            @endif
        </div>
        @if(! empty($hero['secondary']))
            <div class="calc-hero-secondary">
                @foreach($hero['secondary'] as $item)
                    <div class="mini-metric">
                        <div class="label">{{ $item['label'] }}</div>
                        <div class="value">{{ $item['value'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <div class="calc-result-disclaimer">
        <i class="ri-information-line me-1"></i>Nilai ini adalah estimasi berdasarkan input dan parameter yang berlaku. Buka rincian di bawah untuk melihat asumsi dan komponen perhitungan.
    </div>
</div>
