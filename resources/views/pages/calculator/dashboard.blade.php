@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb">Kalkulator Kopi / Dashboard</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @if($canSimulate)
                        <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-calculator-line me-1"></i>Mulai Simulasi</a>
                    @endif
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary"><i class="ri-history-line me-1"></i>Riwayat</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-xl-3">
                <div class="calc-metric">
                    <div class="label">Total Skenario Tersimpan</div>
                    <div class="value">{{ calc_num($dashboard['total_scenarios'], 0) }}</div>
                    <div class="sub">{{ $canViewAllHistory ? 'Semua pengguna' : 'Milik Anda' }}</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="calc-metric">
                    <div class="label">Total Snapshot Audit</div>
                    <div class="value">{{ calc_num($dashboard['total_snapshots'], 0) }}</div>
                    <div class="sub">Input + parameter + hasil tersimpan</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="calc-metric">
                    <div class="label">Parameter Master Aktif</div>
                    <div class="value">{{ calc_num($dashboard['total_parameters'], 0) }}</div>
                    <div class="sub">Dari Pengaturan Parameter</div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="calc-metric accent">
                    <div class="label">Harga Jual Terbaru / kg GB</div>
                    <div class="value">{{ calc_rp($dashboard['latest_result']['summary']['selling_price_per_kg_gb'] ?? 0) }}</div>
                    <div class="sub">{{ $dashboard['latest'] ? $dashboard['latest']->name : 'Belum ada skenario' }}</div>
                </div>
            </div>
        </div>

        @if(! $dashboard['latest'])
            <div class="calc-empty">
                <i class="ri-bar-chart-box-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada data simulasi</div>
                <p class="mb-3">Dashboard akan menampilkan grafik struktur biaya, harga ceri, HPP rendemen, dan distribusi nilai setelah Anda menyimpan skenario pertama.</p>
                @if($canSimulate)
                    <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-calculator-line me-1"></i>Buka Kalkulator Biaya Budidaya</a>
                @endif
            </div>
        @else
            <div class="row g-3 mb-3">
                <div class="col-xl-5">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-pie-chart-line me-1"></i>Struktur Biaya per kg GB</h5>
                            <span class="calc-badge">{{ $dashboard['latest']->code }}</span>
                        </div>
                        <div class="calc-card-body">
                            <div class="calc-chart-wrap"><canvas id="calcChartCost"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-line-chart-line me-1"></i>HPP vs Harga Jual (10 Skenario Terakhir)</h5>
                        </div>
                        <div class="calc-card-body">
                            <div class="calc-chart-wrap"><canvas id="calcChartSelling"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-price-tag-3-line me-1"></i>Harga Ceri per Skenario</h5>
                        </div>
                        <div class="calc-card-body">
                            <div class="calc-chart-wrap"><canvas id="calcChartCeri"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-seedling-line me-1"></i>HPP Rendemen Ideal vs Konservatif</h5>
                        </div>
                        <div class="calc-card-body">
                            <div class="calc-chart-wrap"><canvas id="calcChartRendemen"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-share-circle-line me-1"></i>Distribusi Nilai Rantai Pasok</h5>
                            <span class="calc-badge forest">Skenario terbaru</span>
                        </div>
                        <div class="calc-card-body">
                            <div class="calc-chart-wrap"><canvas id="calcChartDistribution"></canvas></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="calc-card h-100 mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-history-line me-1"></i>Skenario Terbaru</h5>
                            <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                        </div>
                        <div class="calc-card-body p-0 table-responsive">
                            <table class="calc-table">
                                <thead>
                                    <tr>
                                        <th>Kode / Nama</th>
                                        <th class="num">HPP</th>
                                        <th class="num">Harga Jual</th>
                                        <th class="num">Laba/Bln</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dashboard['recent'] as $recent)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $recent->name }}</div>
                                                <div class="calc-note">{{ $recent->code }} · {{ $recent->last_calculated_at?->format('d/m/Y H:i') }}</div>
                                            </td>
                                            <td class="num">{{ calc_rp($recent->result?->hpp_per_kg_gb) }}</td>
                                            <td class="num">{{ calc_rp($recent->result?->selling_price_per_kg_gb) }}</td>
                                            <td class="num">{{ calc_rp($recent->result?->profit_monthly) }}</td>
                                            <td class="num">
                                                <a href="{{ route('calculator.scenarios.show', $recent->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="calc-card">
            <div class="calc-card-header">
                <h5><i class="ri-apps-line me-1"></i>Jelajahi Modul Kalkulator</h5>
            </div>
            <div class="calc-card-body">
                <div class="row g-3">
                    @php
                        $modules = [
                            ['route' => 'calculator.cultivation.index', 'icon' => 'ri-plant-line', 'title' => 'Biaya Budidaya', 'desc' => 'Pra-panen, panen, dan biaya per kg ceri.'],
                            ['route' => 'calculator.ceri-price.index', 'icon' => 'ri-price-tag-3-line', 'title' => 'Harga Ceri', 'desc' => 'Ceri asalan, merah, dan reject.'],
                            ['route' => 'calculator.production.index', 'icon' => 'ri-seedling-line', 'title' => 'Produksi Green Bean', 'desc' => 'Rendemen 5:1 vs 5,5:1 dan HPP.'],
                            ['route' => 'calculator.hpp.index', 'icon' => 'ri-money-dollar-circle-line', 'title' => 'HPP & Harga Jual', 'desc' => 'HPP per kg GB dan target margin.'],
                            ['route' => 'calculator.profit-bep.index', 'icon' => 'ri-line-chart-line', 'title' => 'Profit & BEP', 'desc' => 'Laba bulanan dan titik pulang pokok.'],
                            ['route' => 'calculator.distribution.index', 'icon' => 'ri-pie-chart-2-line', 'title' => 'Distribusi Nilai', 'desc' => 'Petani, Kolektor, Prosesor, Koperasi.'],
                        ];
                    @endphp
                    @foreach($modules as $mod)
                        <div class="col-md-6 col-xl-4">
                            <a href="{{ route($mod['route']) }}" class="d-block text-decoration-none">
                                <div class="calc-metric">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="calc-badge forest"><i class="{{ $mod['icon'] }}"></i></span>
                                        <span class="calc-serif fs-5 fw-bold">{{ $mod['title'] }}</span>
                                    </div>
                                    <div class="sub">{{ $mod['desc'] }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/chartjs/chartjs.js'])
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
    @if($dashboard['latest'])
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;
        const charts = @json($dashboard['charts']);
        const rp = (v) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(v || 0);
        const palette = ['#696cff', '#03c3ec', '#71dd37', '#ffab00', '#8592a3', '#ff3e1d'];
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
                    { label: 'HPP', data: charts.selling_prices.hpp, backgroundColor: '#ffab00', borderRadius: 5 },
                    { label: 'Harga Jual', data: charts.selling_prices.selling, backgroundColor: '#696cff', borderRadius: 5 }
                ]
            },
            options: baseOptions
        });

        new Chart(document.getElementById('calcChartCeri'), {
            type: 'line',
            data: {
                labels: charts.ceri_prices.labels,
                datasets: [
                    { label: 'Asalan', data: charts.ceri_prices.asalan, borderColor: '#8592a3', backgroundColor: 'rgba(133,146,163,0.15)', fill: true, tension: 0.3 },
                    { label: 'Ceri Merah', data: charts.ceri_prices.merah, borderColor: '#696cff', backgroundColor: 'rgba(105,108,255,0.12)', fill: true, tension: 0.3 },
                    { label: 'Reject', data: charts.ceri_prices.reject, borderColor: '#ffab00', backgroundColor: 'rgba(255,171,0,0.12)', fill: true, tension: 0.3 }
                ]
            },
            options: baseOptions
        });

        new Chart(document.getElementById('calcChartRendemen'), {
            type: 'bar',
            data: {
                labels: charts.hpp_rendemen.labels,
                datasets: [
                    { label: 'Ideal', data: charts.hpp_rendemen.ideal, backgroundColor: '#696cff', borderRadius: 5 },
                    { label: 'Konservatif', data: charts.hpp_rendemen.conservative, backgroundColor: '#ffab00', borderRadius: 5 }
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
    });
    </script>
    @endif
@endsection
