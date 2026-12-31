@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
@php
    $val = fn ($key, $fallback = null) => old("inputs.$key", $inputs[$key] ?? $fallback);
    $isEdit = $scenario && $canEditParameter;
    $canSubmit = $scenario ? $canEditParameter : $canSimulate;
    $formAction = $isEdit ? route('calculator.scenarios.update', $scenario->id) : route("calculator.{$module}.calculate");
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Distribusi Nilai';
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        @include('pages.calculator.partials.module-hero')

        <form method="POST" action="{{ $formAction }}" data-calc-form>
            @csrf
            @if($isEdit) @method('PUT') @endif
            <input type="hidden" name="module" value="{{ $recordModule }}">
            @if($scenario && !$isEdit)<input type="hidden" name="scenario_id" value="{{ $scenario->id }}">@endif

            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-pie-chart-2-line me-1"></i>Lihat pembagian nilai perdagangan kopi</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-money-dollar-circle-line"></i>Harga jual &amp; rendemen</div>
                            <div class="calc-section-desc">Nilai akhir dibagi ke Petani, Kolektor, Prosesor, dan Koperasi berdasarkan harga jual per kg green bean.</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="selling_price_per_kg_gb">Harga jual yang ditentukan (opsional)</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="selling_price_per_kg_gb" name="inputs[selling_price_per_kg_gb]"
                                               class="form-control @error('inputs.selling_price_per_kg_gb') is-invalid @enderror"
                                               value="{{ $val('selling_price_per_kg_gb') }}" placeholder="Kosongkan = HPP × (1 + keuntungan)">
                                        <span class="unit">Rp/kg GB</span>
                                    </div>
                                    @error('inputs.selling_price_per_kg_gb')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="target_margin_percent">Target keuntungan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.1" min="-100" max="1000" id="target_margin_percent" name="inputs[target_margin_percent]"
                                               class="calc-form-control form-control @error('inputs.target_margin_percent') is-invalid @enderror"
                                               value="{{ $val('target_margin_percent', $defaultInputs['target_margin_percent'] ?? 10) }}" placeholder="contoh: 10">
                                        <span class="unit">%</span>
                                    </div>
                                    @error('inputs.target_margin_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="rendemen_percent">Hasil green bean dari kopi ceri</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0.01" max="80" id="rendemen_percent" name="inputs[rendemen_percent]"
                                               class="calc-form-control form-control @error('inputs.rendemen_percent') is-invalid @enderror"
                                               value="{{ $val('rendemen_percent', $defaultInputs['rendemen_percent'] ?? 20) }}" placeholder="contoh: 20">
                                        <span class="unit">%</span>
                                    </div>
                                    @error('inputs.rendemen_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="ceri_merah_price">Harga ceri merah (opsional)</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="ceri_merah_price" name="inputs[ceri_merah_price]"
                                               class="calc-form-control form-control @error('inputs.ceri_merah_price') is-invalid @enderror"
                                               value="{{ $val('ceri_merah_price') }}" placeholder="Kosongkan = dihitung dari biaya kebun">
                                        <span class="unit">Rp/kg</span>
                                    </div>
                                    @error('inputs.ceri_merah_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="monthly_capacity_gb_kg">Kapasitas produksi bulanan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="monthly_capacity_gb_kg" name="inputs[monthly_capacity_gb_kg]"
                                               class="calc-form-control form-control @error('inputs.monthly_capacity_gb_kg') is-invalid @enderror"
                                               value="{{ $val('monthly_capacity_gb_kg', $defaultInputs['monthly_capacity_gb_kg'] ?? 2000) }}" placeholder="contoh: 2.000">
                                        <span class="unit">kg/bln</span>
                                    </div>
                                    @error('inputs.monthly_capacity_gb_kg')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-hand-coin-line"></i>Pembagian ke lembaga</div>
                            <div class="calc-section-desc">Atur bagian kolektor dan koperasi. Sisanya menjadi bagian petani dan prosesor sesuai komponen biaya.</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="collector_fee_per_kg_ceri">Jasa kolektor</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="1" min="0" id="collector_fee_per_kg_ceri" name="inputs[collector_fee_per_kg_ceri]"
                                               class="calc-form-control form-control @error('inputs.collector_fee_per_kg_ceri') is-invalid @enderror"
                                               value="{{ $val('collector_fee_per_kg_ceri', $defaultInputs['collector_fee_per_kg_ceri'] ?? 500) }}" placeholder="contoh: 500">
                                        <span class="unit">Rp/kg ceri</span>
                                    </div>
                                    <div class="calc-help">Bagian kolektor di dalam harga ceri yang dibayarkan prosesor.</div>
                                    @error('inputs.collector_fee_per_kg_ceri')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="koperasi_profit_share_percent">Bagi hasil koperasi</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.1" min="0" max="100" id="koperasi_profit_share_percent" name="inputs[koperasi_profit_share_percent]"
                                               class="calc-form-control form-control @error('inputs.koperasi_profit_share_percent') is-invalid @enderror"
                                               value="{{ $val('koperasi_profit_share_percent', $defaultInputs['koperasi_profit_share_percent'] ?? 20) }}" placeholder="contoh: 20">
                                        <span class="unit">% margin</span>
                                    </div>
                                    <div class="calc-help">Dihitung dari margin aktual, bukan angka tetap.</div>
                                    @error('inputs.koperasi_profit_share_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        @include('pages.calculator.partials.scenario-meta')
                        @include('pages.calculator.partials.overrides', ['categories' => ['pascapanen', 'operasional']])
                    </fieldset>

                    @include('pages.calculator.partials.form-actions')
                </div>
            </div>
        </form>

        @if($result)
            @include('pages.calculator.partials.result-highlight', ['module' => $module])
            @include('pages.calculator.partials.result-distribution', ['result' => $result])
        @else
            <div class="calc-empty">
                <i class="ri-pie-chart-2-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil simulasi</div>
                <p class="mb-0">Isi harga jual atau target keuntungan, lalu tekan <strong>Hitung Distribusi Nilai</strong> untuk melihat bagian setiap pihak.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
