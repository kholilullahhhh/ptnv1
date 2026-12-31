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
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Produksi Green Bean';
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
                    <h5><i class="ri-seedling-line me-1"></i>Perkirakan hasil green bean Anda</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-seedling-line"></i>Hasil green bean dari kopi ceri</div>
                            <div class="calc-section-desc">Hasil green bean menunjukkan berapa kg kopi ceri yang dibutuhkan untuk menghasilkan 1 kg green bean.</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="rendemen_percent">Hasil green bean ideal</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0.01" max="80" id="rendemen_percent" name="inputs[rendemen_percent]"
                                               class="form-control @error('inputs.rendemen_percent') is-invalid @enderror"
                                               value="{{ $val('rendemen_percent', $defaultInputs['rendemen_percent'] ?? 20) }}" placeholder="contoh: 20">
                                        <span class="unit">%</span>
                                    </div>
                                    <div class="calc-help">20% berarti 5 kg ceri menjadi 1 kg green bean (rasio 5:1).</div>
                                    @error('inputs.rendemen_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="conservative_rendemen_percent">Hasil green bean konservatif</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0.01" max="80" id="conservative_rendemen_percent" name="inputs[conservative_rendemen_percent]"
                                               class="form-control @error('inputs.conservative_rendemen_percent') is-invalid @enderror"
                                               value="{{ $val('conservative_rendemen_percent', $defaultInputs['conservative_rendemen_percent'] ?? 18.18) }}" placeholder="contoh: 18,18">
                                        <span class="unit">%</span>
                                    </div>
                                    <div class="calc-help">Perkiraan hati-hati. 18,18% setara rasio 5,5:1.</div>
                                    @error('inputs.conservative_rendemen_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="ceri_merah_price">Harga ceri merah (opsional)</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="ceri_merah_price" name="inputs[ceri_merah_price]"
                                               class="form-control @error('inputs.ceri_merah_price') is-invalid @enderror"
                                               value="{{ $val('ceri_merah_price') }}" placeholder="Kosongkan = dihitung dari biaya kebun">
                                        <span class="unit">Rp/kg</span>
                                    </div>
                                    @error('inputs.ceri_merah_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-building-4-line"></i>Kapasitas &amp; luas kebun</div>
                            <div class="calc-section-desc">Kapasitas produksi dipakai untuk membagi biaya tetap bulanan ke setiap kg green bean.</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="monthly_capacity_gb_kg">Kemampuan produksi per bulan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="monthly_capacity_gb_kg" name="inputs[monthly_capacity_gb_kg]"
                                               class="form-control @error('inputs.monthly_capacity_gb_kg') is-invalid @enderror"
                                               value="{{ $val('monthly_capacity_gb_kg', $defaultInputs['monthly_capacity_gb_kg'] ?? 2000) }}" placeholder="contoh: 2.000">
                                        <span class="unit">kg GB/bln</span>
                                    </div>
                                    @error('inputs.monthly_capacity_gb_kg')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="area_ha">Luas kebun</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="area_ha" name="inputs[area_ha]"
                                               class="form-control @error('inputs.area_ha') is-invalid @enderror"
                                               value="{{ $val('area_ha', $defaultInputs['area_ha'] ?? 1) }}" placeholder="contoh: 1">
                                        <span class="unit">ha</span>
                                    </div>
                                    @error('inputs.area_ha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
            @include('pages.calculator.partials.result-production', ['result' => $result, 'openDetails' => false])
        @else
            <div class="calc-empty">
                <i class="ri-seedling-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi hasil green bean ideal dan konservatif, lalu tekan <strong>Hitung Produksi Green Bean</strong> untuk melihat perkiraan HPP.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
