@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
@php
    $modules = [
        ['key' => 'cultivation', 'num' => 1, 'route' => 'calculator.cultivation.index', 'icon' => 'ri-plant-line', 'title' => 'Biaya Budidaya', 'desc' => 'Hitung biaya kebun dan panen per kg ceri.', 'purpose' => 'Untuk mengetahui modal budidaya kebun Anda per kg ceri.'],
        ['key' => 'ceri-price', 'num' => 2, 'route' => 'calculator.ceri-price.index', 'icon' => 'ri-price-tag-3-line', 'title' => 'Harga Ceri', 'desc' => 'Tentukan harga ceri asalan, merah, dan reject.', 'purpose' => 'Untuk menentukan harga jual ceri yang adil bagi petani.'],
        ['key' => 'production', 'num' => 3, 'route' => 'calculator.production.index', 'icon' => 'ri-seedling-line', 'title' => 'Produksi Green Bean', 'desc' => 'Ubahan ceri menjadi green bean dan HPP-nya.', 'purpose' => 'Untuk melihat hasil green bean dan HPP dari rendemen kebun.'],
        ['key' => 'hpp', 'num' => 4, 'route' => 'calculator.hpp.index', 'icon' => 'ri-money-dollar-circle-line', 'title' => 'HPP & Harga Jual', 'desc' => 'Susun HPP per kg green bean dan harga jual.', 'purpose' => 'Untuk menetapkan harga jual dengan target keuntungan.'],
        ['key' => 'profit-bep', 'num' => 5, 'route' => 'calculator.profit-bep.index', 'icon' => 'ri-line-chart-line', 'title' => 'Profit & BEP', 'desc' => 'Perkiraan laba bulanan dan titik impas.', 'purpose' => 'Untuk mengetahui kapan usaha mulai untung.'],
        ['key' => 'distribution', 'num' => 6, 'route' => 'calculator.distribution.index', 'icon' => 'ri-pie-chart-2-line', 'title' => 'Distribusi Nilai', 'desc' => 'Pembagian nilai antara petani, kolektor, prosesor, dan koperasi.', 'purpose' => 'Untuk melihat bagian nilai yang diterima setiap pihak.'],
    ];
    $latest = $dashboard['latest'];
    $latestSummary = $dashboard['latest_result']['summary'] ?? [];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb">Kalkulator Kopi / Dashboard</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="calc-inline-actions">
                    @if($canSimulate)
                        <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-calculator-line me-1"></i>Mulai Simulasi</a>
                    @endif
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary"><i class="ri-history-line me-1"></i>Riwayat</a>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="calc-section-head">
                <div>
                    <h2>Pilih perhitungan yang Anda butuhkan</h2>
                    <p>Ikuti urutan dari atas ke bawah, atau langsung pilih modul yang diperlukan.</p>
                </div>
            </div>
            <div class="calc-module-grid">
                @foreach($modules as $mod)
                    <a href="{{ route($mod['route']) }}" class="calc-module-card">
                        <div class="calc-module-card-top">
                            <span class="calc-module-icon"><i class="{{ $mod['icon'] }}"></i></span>
                            <span class="calc-module-num">LANGKAH {{ $mod['num'] }}</span>
                        </div>
                        <h3>{{ $mod['title'] }}</h3>
                        <p>{{ $mod['desc'] }}</p>
                        <div class="calc-module-purpose">{{ $mod['purpose'] }}</div>
                        <span class="calc-module-cta">Mulai hitung <i class="ri-arrow-right-line"></i></span>
                    </a>
                @endforeach
            </div>
        </div>

        @if($latest)
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-history-line me-1"></i>Hasil simulasi terakhir</h5>
                    <span class="calc-badge">{{ $latest->code }}</span>
                </div>
                <div class="calc-card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <div class="fw-semibold fs-6">{{ $latest->name }}</div>
                            <div class="calc-note">{{ $latest->last_calculated_at?->format('d/m/Y H:i') }} · {{ $latest->creator?->name ?? '-' }}</div>
                        </div>
                        <a href="{{ route('calculator.scenarios.show', $latest->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="ri-eye-line me-1"></i>Lihat detail
                        </a>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">HPP / kg Green Bean</div><div class="value">{{ calc_rp($latestSummary['hpp_per_kg_gb'] ?? 0) }}</div><div class="sub">Biaya produksi per kg green bean</div></div></div>
                        <div class="col-sm-6 col-xl-3"><div class="calc-metric accent"><div class="label">Harga jual / kg Green Bean</div><div class="value">{{ calc_rp($latestSummary['selling_price_per_kg_gb'] ?? 0) }}</div><div class="sub">Rekomendasi harga jual</div></div></div>
                        <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Estimasi laba bulanan</div><div class="value">{{ calc_rp($latestSummary['profit_monthly'] ?? 0) }}</div><div class="sub">Berdasarkan volume simulasi</div></div></div>
                        <div class="col-sm-6 col-xl-3"><div class="calc-metric"><div class="label">Titik impas (BEP)</div><div class="value">{{ isset($latestSummary['bep_units_kg']) && $latestSummary['bep_units_kg'] !== null ? calc_num($latestSummary['bep_units_kg'], 2) . ' kg' : '—' }}</div><div class="sub">Volume minimal terjual per bulan</div></div></div>
                    </div>
                </div>
            </div>

            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-file-list-3-line me-1"></i>Skenario terbaru</h5>
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead>
                            <tr>
                                <th>Kode / Nama</th>
                                <th class="num">HPP</th>
                                <th class="num">Harga jual</th>
                                <th class="num">Laba / bln</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dashboard['recent']->take(5) as $recent)
                                <tr>
                                    <td data-label="Skenario">
                                        <div>
                                            <div class="fw-semibold">{{ $recent->name }}</div>
                                            <div class="calc-note">{{ $recent->code }} · {{ $recent->last_calculated_at?->format('d/m/Y H:i') }}</div>
                                        </div>
                                    </td>
                                    <td class="num" data-label="HPP">{{ calc_rp($recent->result?->hpp_per_kg_gb) }}</td>
                                    <td class="num" data-label="Harga jual">{{ calc_rp($recent->result?->selling_price_per_kg_gb) }}</td>
                                    <td class="num" data-label="Laba / bln">{{ calc_rp($recent->result?->profit_monthly) }}</td>
                                    <td class="num" data-label="">
                                        <a href="{{ route('calculator.scenarios.show', $recent->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <details class="calc-disclosure" id="calcDashboardCharts">
                <summary>
                    <span>
                        Lihat grafik analisis lanjutan
                        <span class="summary-sub">Struktur biaya, perbandingan HPP vs harga jual, harga ceri, rendemen, dan distribusi nilai.</span>
                    </span>
                </summary>
                <div class="calc-disclosure-body">
                    <div class="row g-3">
                        <div class="col-xl-5">
                            <div class="calc-chart-panel">
                                <div class="title">Struktur biaya per kg GB ({{ $latest->code }})</div>
                                <div class="calc-chart-wrap"><canvas id="calcChartCost"></canvas></div>
                            </div>
                        </div>
                        <div class="col-xl-7">
                            <div class="calc-chart-panel">
                                <div class="title">HPP vs harga jual (10 skenario terakhir)</div>
                                <div class="calc-chart-wrap"><canvas id="calcChartSelling"></canvas></div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="calc-chart-panel">
                                <div class="title">Harga ceri per skenario</div>
                                <div class="calc-chart-wrap"><canvas id="calcChartCeri"></canvas></div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="calc-chart-panel">
                                <div class="title">HPP rendemen ideal vs konservatif</div>
                                <div class="calc-chart-wrap"><canvas id="calcChartRendemen"></canvas></div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="calc-chart-panel">
                                <div class="title">Distribusi nilai rantai pasok (skenario terbaru)</div>
                                <div class="calc-chart-wrap"><canvas id="calcChartDistribution"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>
            </details>
        @else
            <div class="calc-empty mb-4">
                <i class="ri-bar-chart-box-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada simulasi tersimpan</div>
                <p class="mb-3">Setelah Anda menyimpan hasil dari salah satu modul, ringkasan dan riwayatnya akan tampil di sini.</p>
                @if($canSimulate)
                    <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-calculator-line me-1"></i>Mulai dari Biaya Budidaya</a>
                @endif
            </div>
        @endif

        <div class="calc-fact-strip">
            <span>Skenario tersimpan: <strong>{{ calc_num($dashboard['total_scenarios'], 0) }}</strong> ({{ $canViewAllHistory ? 'semua pengguna' : 'milik Anda' }})</span>
            <span>Snapshot audit: <strong>{{ calc_num($dashboard['total_snapshots'], 0) }}</strong></span>
            <span>Parameter master aktif: <strong>{{ calc_num($dashboard['total_parameters'], 0) }}</strong></span>
        </div>
    </div>
</div>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/chartjs/chartjs.js'])
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
    @if($latest)
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const details = document.getElementById('calcDashboardCharts');
        if (!details || typeof Chart === 'undefined') return;
        let chartsReady = false;

        function initCharts() {
            if (chartsReady) return;
            chartsReady = true;
            const charts = @json($dashboard['charts']);
            const rp = (v) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(v || 0);
            const cssVar = (name, fallback) => getComputedStyle(document.documentElement).getPropertyValue(name).trim() || fallback;
            const primary = cssVar('--bs-primary', '#666cff');
            const info = cssVar('--bs-info', '#26c6f9');
            const warning = cssVar('--bs-warning', '#fdb528');
            const success = cssVar('--bs-success', '#72e128');
            const secondary = cssVar('--bs-secondary', '#6d788d');
            const danger = cssVar('--bs-danger', '#ff4d49');
            const palette = [primary, info, warning, success, secondary, danger];
            const withAlpha = (hex, alpha) => {
                const clean = (hex || '').replace('#', '');
                const full = clean.length === 3 ? clean.split('').map((c) => c + c).join('') : clean;
                const num = parseInt(full, 16);
                if (Number.isNaN(num) || full.length !== 6) return hex;
                return 'rgba(' + ((num >> 16) & 255) + ', ' + ((num >> 8) & 255) + ', ' + (num & 255) + ', ' + alpha + ')';
            };
            const baseOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { font: { family: 'Inter', size: 11 }, boxWidth: 12 } },
                    tooltip: { callbacks: { label: (ctx) => ctx.dataset.label + ': ' + rp(ctx.parsed.y ?? ctx.parsed) } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: (v) => new Intl.NumberFormat('id-ID').format(v) } }
                }
            };

            new Chart(document.getElementById('calcChartCost'), {
                type: 'doughnut',
                data: { labels: charts.cost_structure.labels, datasets: [{ data: charts.cost_structure.values, backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }] },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11 }, boxWidth: 12 } },
                        tooltip: { callbacks: { label: (ctx) => ctx.label + ': ' + rp(ctx.parsed) } }
                    }
                }
            });

            new Chart(document.getElementById('calcChartSelling'), {
                type: 'bar',
                data: {
                    labels: charts.selling_prices.labels,
                    datasets: [
                        { label: 'HPP', data: charts.selling_prices.hpp, backgroundColor: info, borderRadius: 5 },
                        { label: 'Harga Jual', data: charts.selling_prices.selling, backgroundColor: primary, borderRadius: 5 }
                    ]
                },
                options: baseOptions
            });

            new Chart(document.getElementById('calcChartCeri'), {
                type: 'line',
                data: {
                    labels: charts.ceri_prices.labels,
                    datasets: [
                        { label: 'Asalan', data: charts.ceri_prices.asalan, borderColor: secondary, backgroundColor: withAlpha(secondary, 0.15), fill: true, tension: 0.3 },
                        { label: 'Ceri Merah', data: charts.ceri_prices.merah, borderColor: primary, backgroundColor: withAlpha(primary, 0.12), fill: true, tension: 0.3 },
                        { label: 'Reject', data: charts.ceri_prices.reject, borderColor: warning, backgroundColor: withAlpha(warning, 0.12), fill: true, tension: 0.3 }
                    ]
                },
                options: baseOptions
            });

            new Chart(document.getElementById('calcChartRendemen'), {
                type: 'bar',
                data: {
                    labels: charts.hpp_rendemen.labels,
                    datasets: [
                        { label: 'Ideal', data: charts.hpp_rendemen.ideal, backgroundColor: primary, borderRadius: 5 },
                        { label: 'Konservatif', data: charts.hpp_rendemen.conservative, backgroundColor: warning, borderRadius: 5 }
                    ]
                },
                options: baseOptions
            });

            new Chart(document.getElementById('calcChartDistribution'), {
                type: 'pie',
                data: {
                    labels: charts.value_distribution.labels,
                    datasets: [{ data: charts.value_distribution.amounts, backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11 }, boxWidth: 12 } },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ctx.label + ': ' + rp(ctx.parsed) + ' (' + (charts.value_distribution.percents[ctx.dataIndex] || 0).toFixed(2) + '%)'
                            }
                        }
                    }
                }
            });
        }

        details.addEventListener('toggle', function () {
            if (details.open) initCharts();
        });
        if (details.open) initCharts();
    });
    </script>
    @endif
@endsection
