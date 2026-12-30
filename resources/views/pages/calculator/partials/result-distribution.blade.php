@php
    $d = $result['sections']['distribution'];
    $colors = ['petani' => '#183D2B', 'kolektor' => '#6F4E37', 'prosesor' => '#B08D6A', 'koperasi' => '#D9B382'];
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-pie-chart-2-line me-1"></i>Distribusi Nilai Rantai Pasok</h5>
        <span class="calc-badge forest">Total {{ calc_rp($d['total_value_per_kg_gb']) }}/kg GB</span>
    </div>
    <div class="calc-card-body">
        <div class="alert alert-light border mb-3" style="background: var(--calc-cream);">
            <i class="ri-information-line me-1"></i><strong>Basis:</strong> {{ $d['basis'] }}
        </div>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="table-responsive">
                    <table class="calc-table">
                        <thead><tr><th>Aktor</th><th class="num">Nilai / kg GB</th><th class="num">Persentase</th><th>Definisi komponen</th></tr></thead>
                        <tbody>
                            @foreach($d['components'] as $key => $component)
                                <tr>
                                    <td><span class="fw-semibold">{{ $component['label'] }}</span></td>
                                    <td class="num fw-semibold">{{ calc_rp($component['amount'], 2) }}</td>
                                    <td class="num">{{ calc_num($component['percent'], 2) }}%</td>
                                    <td class="calc-note">{{ $component['definition'] }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td>Total</td>
                                <td class="num">{{ calc_rp($d['sum_amount'], 2) }}</td>
                                <td class="num">{{ calc_num($d['sum_percent'], 2) }}%</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="fw-semibold mb-3">Proporsi Nilai</div>
                @foreach($d['components'] as $key => $component)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $component['label'] }}</span>
                            <span class="fw-semibold">{{ calc_num($component['percent'], 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 12px; background: #F5F0E8;">
                            <div class="progress-bar" role="progressbar" style="width: {{ max(0, min(100, $component['percent'])) }}%; background: {{ $colors[$key] ?? '#6F4E37' }};"></div>
                        </div>
                        <div class="calc-note mt-1">{{ calc_rp($component['amount'], 2) }} / kg GB</div>
                    </div>
                @endforeach
                <div class="calc-kv mt-3"><span>Jasa kolektor / kg ceri</span><span>{{ calc_rp($d['collector_fee_per_kg_ceri']) }}</span></div>
                <div class="calc-kv"><span>Bagi hasil koperasi</span><span>{{ calc_num($d['koperasi_profit_share_percent'], 2) }}% dari margin</span></div>
            </div>
        </div>
    </div>
</div>
