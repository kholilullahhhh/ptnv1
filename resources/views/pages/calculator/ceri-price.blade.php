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
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Harga Ceri';
    $hasExplicitPrice = ($val('ceri_asalan_price') !== null && $val('ceri_asalan_price') !== '')
        || ($val('ceri_merah_price') !== null && $val('ceri_merah_price') !== '')
        || ($val('ceri_reject_price') !== null && $val('ceri_reject_price') !== '');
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
                    <h5><i class="ri-price-tag-3-line me-1"></i>Hitung harga jual ceri Anda</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-seedling-line"></i>Data panen ceri</div>
                            <div class="calc-section-desc">Harga ceri dihitung dari biaya kebun per kg ceri dan kualitas ceri yang dipanen.</div>
                            <div class="row g-3">
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label" for="area_ha">Luas kebun</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="area_ha" name="inputs[area_ha]"
                                               class="form-control @error('inputs.area_ha') is-invalid @enderror"
                                               value="{{ $val('area_ha', $defaultInputs['area_ha'] ?? 1) }}" placeholder="contoh: 1" required>
                                        <span class="unit">ha</span>
                                    </div>
                                    @error('inputs.area_ha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label" for="trees_per_ha">Jumlah pohon per hektare</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="1" min="1" id="trees_per_ha" name="inputs[trees_per_ha]"
                                               class="form-control @error('inputs.trees_per_ha') is-invalid @enderror"
                                               value="{{ $val('trees_per_ha', $defaultInputs['trees_per_ha'] ?? 1600) }}" placeholder="contoh: 1.600" required>
                                        <span class="unit">pohon/ha</span>
                                    </div>
                                    @error('inputs.trees_per_ha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label" for="ceri_per_tree_kg">Perkiraan hasil ceri per pohon</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="any" min="0.0001" id="ceri_per_tree_kg" name="inputs[ceri_per_tree_kg]"
                                               class="form-control @error('inputs.ceri_per_tree_kg') is-invalid @enderror"
                                               value="{{ $val('ceri_per_tree_kg', $defaultInputs['ceri_per_tree_kg'] ?? 3.75) }}" placeholder="contoh: 3,75" required>
                                        <span class="unit">kg/pohon</span>
                                    </div>
                                    @error('inputs.ceri_per_tree_kg')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <label class="form-label" for="ceri_merah_multiplier">Pengali harga ceri merah</label>
                                    <div class="calc-field-unit">
                                        <input type="number" step="0.01" min="0" id="ceri_merah_multiplier" name="inputs[ceri_merah_multiplier]"
                                               class="form-control @error('inputs.ceri_merah_multiplier') is-invalid @enderror"
                                               value="{{ $val('ceri_merah_multiplier', $defaultInputs['ceri_merah_multiplier'] ?? 2) }}" placeholder="contoh: 2">
                                        <span class="unit">×</span>
                                    </div>
                                    <div class="calc-help">Nilai 2 berarti harga ceri merah dua kali harga ceri asalan.</div>
                                    @error('inputs.ceri_merah_multiplier')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="calc-form-section">
                            <details class="calc-disclosure mb-0" @if($hasExplicitPrice) open @endif>
                                <summary>
                                    <span>
                                        Tentukan harga sendiri (opsional)
                                        <span class="summary-sub">Gunakan bila Anda sudah memiliki harga pembelian yang berlaku di lapangan.</span>
                                    </span>
                                </summary>
                                <div class="calc-disclosure-body">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label" for="ceri_asalan_price">Harga ceri asalan ditentukan</label>
                                            <div class="calc-field-unit">
                                                <input type="number" step="0.01" min="0" id="ceri_asalan_price" name="inputs[ceri_asalan_price]"
                                                       class="form-control @error('inputs.ceri_asalan_price') is-invalid @enderror"
                                                       value="{{ $val('ceri_asalan_price') }}" placeholder="Kosongkan = dihitung sistem">
                                                <span class="unit">Rp/kg</span>
                                            </div>
                                            <div class="calc-help">Isi harga asalan yang berlaku saat ini.</div>
                                            @error('inputs.ceri_asalan_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="ceri_merah_price">Harga ceri merah ditentukan</label>
                                            <div class="calc-field-unit">
                                                <input type="number" step="0.01" min="0" id="ceri_merah_price" name="inputs[ceri_merah_price]"
                                                       class="form-control @error('inputs.ceri_merah_price') is-invalid @enderror"
                                                       value="{{ $val('ceri_merah_price') }}" placeholder="Kosongkan = asalan × pengali">
                                                <span class="unit">Rp/kg</span>
                                            </div>
                                            <div class="calc-help">Isi bila harga ceri merah sudah disepakati.</div>
                                            @error('inputs.ceri_merah_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="ceri_reject_price">Harga ceri reject ditentukan</label>
                                            <div class="calc-field-unit">
                                                <input type="number" step="0.01" min="0" id="ceri_reject_price" name="inputs[ceri_reject_price]"
                                                       class="form-control @error('inputs.ceri_reject_price') is-invalid @enderror"
                                                       value="{{ $val('ceri_reject_price') }}" placeholder="Kosongkan = asalan × 0,5">
                                                <span class="unit">Rp/kg</span>
                                            </div>
                                            <div class="calc-help">Isi bila harga ceri reject berbeda dari standar.</div>
                                            @error('inputs.ceri_reject_price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </details>
                        </div>

                        @include('pages.calculator.partials.scenario-meta')
                        @include('pages.calculator.partials.overrides', ['categories' => ['budidaya', 'panen']])
                    </fieldset>

                    @include('pages.calculator.partials.form-actions')
                </div>
            </div>
        </form>

        @if($result)
            @include('pages.calculator.partials.result-highlight', ['module' => $module])
            @include('pages.calculator.partials.result-ceri-price', ['result' => $result, 'openDetails' => false])
        @else
            <div class="calc-empty">
                <i class="ri-price-tag-3-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi data panen, lalu tekan <strong>Hitung Harga Ceri</strong> untuk melihat estimasi harga asalan, ceri merah, dan reject.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
