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
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung HPP & Harga Jual';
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
                    <h5><i class="ri-money-dollar-circle-line me-1"></i>Hitung HPP &amp; rekomendasi harga jual</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-seedling-line"></i>Bahan baku &amp; rendemen</div>
                            <div class="calc-section-desc">Tentukan harga bahan baku ceri dan hasil green bean yang diperoleh.</div>
                            <div class="row g-3">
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
                                <div class="col-md-4">
                                    <label class="form-label" for="rendemen_percent">Hasil green bean dari kopi ceri</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0.01" max="80" id="rendemen_percent" name="inputs[rendemen_percent]"
                                               class="form-control @error('inputs.rendemen_percent') is-invalid @enderror"
                                               value="{{ $val('rendemen_percent', $defaultInputs['rendemen_percent'] ?? 20) }}" placeholder="contoh: 20">
                                        <span class="unit">%</span>
                                    </div>
                                    <div class="calc-help">20% berarti 5 kg ceri menjadi 1 kg green bean.</div>
                                    @error('inputs.rendemen_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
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
                            </div>
                        </div>

                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-price-tag-3-line"></i>Target keuntungan &amp; harga jual</div>
                            <div class="calc-section-desc">Harga jual rekomendasi dihitung dari HPP ditambah target keuntungan. Bila harga pasar sudah diketahui, isi harga jual sendiri.</div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="target_margin_percent">Target keuntungan</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.1" min="-100" max="1000" id="target_margin_percent" name="inputs[target_margin_percent]"
                                               class="form-control @error('inputs.target_margin_percent') is-invalid @enderror"
                                               value="{{ $val('target_margin_percent', $defaultInputs['target_margin_percent'] ?? 10) }}" placeholder="contoh: 10">
                                        <span class="unit">%</span>
                                    </div>
                                    <div class="calc-help">Tambahan di atas HPP. Contoh: 10%.</div>
                                    @error('inputs.target_margin_percent')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label" for="selling_price_per_kg_gb">Harga jual yang ditentukan (opsional)</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="selling_price_per_kg_gb" name="inputs[selling_price_per_kg_gb]"
                                               class="calc-form-control form-control @error('inputs.selling_price_per_kg_gb') is-invalid @enderror"
                                               value="{{ $val('selling_price_per_kg_gb') }}" placeholder="Kosongkan = HPP × (1 + target keuntungan)">
                                        <span class="unit">Rp/kg GB</span>
                                    </div>
                                    <div class="calc-help">Isi bila harga jual sudah ditetapkan pasar atau pembeli.</div>
                                    @error('inputs.selling_price_per_kg_gb')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="calc-help mt-2"><i class="ri-information-line me-1"></i>HPP = bahan baku + biaya proses + biaya tetap bulanan yang dibagi ke kapasitas produksi.</div>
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
            @include('pages.calculator.partials.result-hpp', ['result' => $result])
        @else
            <div class="calc-empty">
                <i class="ri-money-dollar-circle-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi hasil green bean dan target keuntungan, lalu tekan <strong>Hitung HPP &amp; Harga Jual</strong>.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
