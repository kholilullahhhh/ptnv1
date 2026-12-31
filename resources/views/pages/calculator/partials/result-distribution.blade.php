@php
    $d = $result['sections']['distribution'];
    $colors = ['petani' => 'var(--bs-primary)', 'kolektor' => 'var(--bs-info)', 'prosesor' => 'var(--bs-warning)', 'koperasi' => 'var(--bs-success)'];
@endphp
<div class="calc-card">
    <div class="calc-card-header">
        <h5><i class="ri-pie-chart-2-line me-1"></i>Distribusi nilai rantai pasok</h5>
        <span class="calc-badge forest">Total {{ calc_rp($d['total_value_per_kg_gb']) }}/kg GB</span>
    </div>
    <div class="calc-card-body">
        <div class="calc-note mb-3"><i class="ri-information-line me-1"></i><strong>Basis:</strong> {{ $d['basis'] }}</div>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Aktor</th><th class="num">Nilai / kg GB</th><th class="num">Persentase</th><th>Definisi komponen</th></tr></thead>
                        <tbody>
                            @foreach($d['components'] as $key => $component)
                                <tr>
                                    <td data-label="Aktor"><span class="fw-semibold">{{ $component['label'] }}</span></td>
                                    <td class="num fw-semibold" data-label="Nilai / kg GB">{{ calc_rp($component['amount'], 2) }}</td>
                                    <td class="num" data-label="Persentase">{{ calc_num($component['percent'], 2) }}%</td>
                                    <td class="calc-note" data-label="Definisi">{{ $component['definition'] }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td data-label="Aktor">Total</td>
                                <td class="num" data-label="Nilai / kg GB">{{ calc_rp($d['sum_amount'], 2) }}</td>
                                <td class="num" data-label="Persentase">{{ calc_num($d['sum_percent'], 2) }}%</td>
                                <td data-label="Definisi"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="fw-semibold mb-3">Proporsi nilai</div>
                @foreach($d['components'] as $key => $component)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $component['label'] }}</span>
                            <span class="fw-semibold">{{ calc_num($component['percent'], 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ max(0, min(100, $component['percent'])) }}%; background: {{ $colors[$key] ?? 'var(--bs-primary)' }};" aria-valuenow="{{ round($component['percent']) }}" aria-valuemin="0" aria-valuemax="100"></div>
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
