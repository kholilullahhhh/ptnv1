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
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Laba & Titik Impas';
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
                    <h5><i class="ri-line-chart-line me-1"></i>Perkirakan laba &amp; titik impas</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-briefcase-4-line"></i>Penjualan bulanan</div>
                            <div class="calc-section-desc">Isi harga jual dan berapa kg green bean yang diperkirakan terjual setiap bulan.</div>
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
                                    <label class="form-label" for="monthly_production_kg">Perkiraan produksi bulanan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="monthly_production_kg" name="inputs[monthly_production_kg]"
                                               class="calc-form-control form-control @error('inputs.monthly_production_kg') is-invalid @enderror"
                                               value="{{ $val('monthly_production_kg', $defaultInputs['monthly_production_kg'] ?? 2000) }}" placeholder="contoh: 2.000">
                                        <span class="unit">kg/bln</span>
                                    </div>
                                    @error('inputs.monthly_production_kg')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="monthly_capacity_gb_kg">Kapasitas produksi bulanan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="monthly_capacity_gb_kg" name="inputs[monthly_capacity_gb_kg]"
                                               class="calc-form-control form-control @error('inputs.monthly_capacity_gb_kg') is-invalid @enderror"
                                               value="{{ $val('monthly_capacity_gb_kg', $defaultInputs['monthly_capacity_gb_kg'] ?? 2000) }}" placeholder="contoh: 2.000">
                                        <span class="unit">kg/bln</span>
                                    </div>
                                    <div class="calc-help">Dipakai untuk membagi biaya tetap bulanan per kg green bean.</div>
                                    @error('inputs.monthly_capacity_gb_kg')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-seedling-line"></i>Biaya bahan baku &amp; rendemen</div>
                            <div class="calc-section-desc">Sesuaikan bila harga ceri atau hasil green bean berbeda dari standar.</div>
                            <div class="row g-3">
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
                                    <label class="form-label" for="target_margin_percent">Target keuntungan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.1" min="-100" max="1000" id="target_margin_percent" name="inputs[target_margin_percent]"
                                               class="calc-form-control form-control @error('inputs.target_margin_percent') is-invalid @enderror"
                                               value="{{ $val('target_margin_percent', $defaultInputs['target_margin_percent'] ?? 10) }}" placeholder="contoh: 10">
                                        <span class="unit">%</span>
                                    </div>
                                    @error('inputs.target_margin_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="calc-help mt-2"><i class="ri-information-line me-1"></i>Titik impas (BEP) adalah jumlah kg green bean minimal yang perlu terjual agar seluruh biaya bulanan tertutup.</div>
                        </div>

                        @include('pages.calculator.partials.scenario-meta')
                        @include('pages.calculator.partials.overrides', ['categories' => ['operasional', 'pascapanen']])
                    </fieldset>

                    @include('pages.calculator.partials.form-actions')
                </div>
            </div>
        </form>

        @if($result)
            @include('pages.calculator.partials.result-highlight', ['module' => $module])
            @include('pages.calculator.partials.result-profit-bep', ['result' => $result])
        @else
            <div class="calc-empty">
                <i class="ri-line-chart-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi harga jual atau target keuntungan, volume produksi, lalu tekan <strong>Hitung Laba &amp; Titik Impas</strong>.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
