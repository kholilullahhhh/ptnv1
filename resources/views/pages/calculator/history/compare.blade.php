@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
@php
    $columns = $comparison['columns'] ?? [];
    $metrics = $comparison['metrics'] ?? [];
    $moneyMetrics = ['total_farm_cost_per_kg_ceri', 'harga_ceri_merah', 'raw_material_per_kg_gb', 'variable_processing_per_kg_gb', 'overhead_per_kg_gb', 'hpp_per_kg_gb', 'selling_price_per_kg_gb', 'profit_monthly', 'bep_revenue'];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / <a href="{{ route('calculator.scenarios.index') }}">Riwayat</a> / Perbandingan</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="calc-inline-actions">
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary"><i class="ri-history-line me-1"></i>Riwayat</a>
                    <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-outline-secondary"><i class="ri-add-line me-1"></i>Simulasi Baru</a>
                </div>
            </div>
        </div>

        @if($savedComparison)
            <div class="calc-note mb-3">
                <i class="ri-save-3-line me-1"></i>Perbandingan disimpan sebagai <strong>{{ $savedComparison->name }}</strong> pada {{ $savedComparison->created_at?->format('d/m/Y H:i') }}.
                @if($savedComparison->notes) Catatan: {{ $savedComparison->notes }}@endif
            </div>
        @endif

        @if(count($columns) === 0)
            <div class="calc-empty">
                <i class="ri-bar-chart-grouped-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada skenario untuk dibandingkan</div>
                <p class="mb-0">Pilih 2–6 skenario dari halaman Riwayat Simulasi untuk melihat perbandingan metrik.</p>
            </div>
        @else
            <div class="calc-section-head">
                <div>
                    <h2>Ringkasan skenario</h2>
                    <p>Angka utama setiap skenario yang dibandingkan.</p>
                </div>
            </div>
            <div class="row g-3 mb-4">
                @foreach($columns as $column)
                    <div class="col-md-6 col-xl-{{ (int) (12 / max(1, min(4, count($columns)))) }}">
                        <div class="calc-metric">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <span class="calc-badge">{{ $column['code'] }}</span>
                                <span class="calc-note">{{ $column['creator'] ?? '-' }}</span>
                            </div>
                            <div class="fw-semibold mb-2">
                                <a href="{{ route('calculator.scenarios.show', $column['id']) }}" class="text-decoration-none">{{ $column['name'] }}</a>
                            </div>
                            <div class="calc-kv"><span>HPP / kg GB</span><span>{{ calc_rp($column['values']['hpp_per_kg_gb']) }}</span></div>
                            <div class="calc-kv"><span>Harga jual / kg GB</span><span>{{ calc_rp($column['values']['selling_price_per_kg_gb']) }}</span></div>
                            <div class="calc-kv"><span>Laba bulanan</span><span>{{ calc_rp($column['values']['profit_monthly']) }}</span></div>
                            <div class="calc-kv"><span>BEP unit</span><span>{{ calc_num($column['values']['bep_units_kg'], 2) }} kg</span></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-table-line me-1"></i>Matriks Perbandingan Metrik</h5>
                    <span class="calc-note">Geser tabel ke kanan untuk melihat semua skenario.</span>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table">
                        <thead>
                            <tr>
                                <th>Metrik</th>
                                @foreach($columns as $column)
                                    <th class="num">{{ $column['name'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($metrics as $key => $label)
                                <tr>
                                    <td class="fw-semibold">{{ $label }}</td>
                                    @foreach($columns as $column)
                                        @php $value = $column['values'][$key] ?? 0; @endphp
                                        <td class="num">
                                            @if(in_array($key, $moneyMetrics, true))
                                                {{ calc_rp($value) }}
                                            @else
                                                {{ calc_num($value, 2) }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <details class="calc-disclosure" open>
                <summary>
                    <span>
                        Perbandingan rendemen ideal vs konservatif
                        <span class="summary-sub">Dampak perbedaan rendemen terhadap HPP per kg green bean.</span>
                    </span>
                </summary>
                <div class="calc-disclosure-body p-0 table-responsive">
                    <table class="calc-table">
                        <thead>
                            <tr>
                                <th>Skenario</th>
                                <th class="num">Rendemen ideal</th>
                                <th class="num">HPP ideal</th>
                                <th class="num">Rendemen konservatif</th>
                                <th class="num">HPP konservatif</th>
                                <th class="num">Selisih HPP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($comparison['rendemen_comparison'] ?? []) as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row['name'] }}</td>
                                    <td class="num">{{ calc_num($row['rendemen_percent'], 2) }}%</td>
                                    <td class="num">{{ calc_rp($row['ideal_hpp']) }}</td>
                                    <td class="num">{{ calc_num($row['conservative_rendemen_percent'], 2) }}%</td>
                                    <td class="num">{{ calc_rp($row['conservative_hpp']) }}</td>
                                    <td class="num fw-semibold">{{ calc_rp(($row['conservative_hpp'] ?? 0) - ($row['ideal_hpp'] ?? 0)) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endif
    </div>
</div>
@endsection
