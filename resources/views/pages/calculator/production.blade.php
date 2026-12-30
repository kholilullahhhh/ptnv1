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
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / Produksi Green Bean</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @if($scenario)
                        <a href="{{ route('calculator.scenarios.show', $scenario->id) }}" class="btn btn-outline-secondary"><i class="ri-file-list-3-line me-1"></i>Detail Skenario</a>
                    @endif
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary"><i class="ri-history-line me-1"></i>Riwayat</a>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ $formAction }}" data-calc-form>
            @csrf
            @if($isEdit) @method('PUT') @endif
            <input type="hidden" name="module" value="{{ $recordModule }}">
            @if($scenario && !$isEdit)<input type="hidden" name="scenario_id" value="{{ $scenario->id }}">@endif

            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-seedling-line me-1"></i>Input Produksi Green Bean & Rendemen</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        @include('pages.calculator.partials.scenario-meta')
                        <hr class="my-3">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="ceri_merah_price">Harga Ceri Merah (Rp/kg, opsional)</label>
                                <input type="number" step="0.01" min="0" id="ceri_merah_price" name="inputs[ceri_merah_price]" class="form-control" value="{{ $val('ceri_merah_price') }}" placeholder="Kosongkan = hitung dari biaya budidaya">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="rendemen_percent">Rendemen Ideal (%)</label>
                                <input type="number" step="0.01" min="0.01" max="80" id="rendemen_percent" name="inputs[rendemen_percent]" class="form-control" value="{{ $val('rendemen_percent', $defaultInputs['rendemen_percent'] ?? 20) }}">
                                <div class="calc-note">20% = rasio 5:1</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="conservative_rendemen_percent">Rendemen Konservatif (%)</label>
                                <input type="number" step="0.01" min="0.01" max="80" id="conservative_rendemen_percent" name="inputs[conservative_rendemen_percent]" class="form-control" value="{{ $val('conservative_rendemen_percent', $defaultInputs['conservative_rendemen_percent'] ?? 18.18) }}">
                                <div class="calc-note">18,18% = rasio 5,5:1</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="monthly_capacity_gb_kg">Kapasitas Produksi (kg GB/bulan)</label>
                                <input type="number" step="any" min="0.0001" id="monthly_capacity_gb_kg" name="inputs[monthly_capacity_gb_kg]" class="form-control" value="{{ $val('monthly_capacity_gb_kg', $defaultInputs['monthly_capacity_gb_kg'] ?? 2000) }}">
                                <div class="calc-note">Dipakai untuk alokasi overhead tetap per kg.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="area_ha">Luas Lahan (ha)</label>
                                <input type="number" step="any" min="0.0001" id="area_ha" name="inputs[area_ha]" class="form-control" value="{{ $val('area_ha', $defaultInputs['area_ha'] ?? 1) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Info Integrasi</label>
                                <div class="form-control bg-light small">Harga acuan global & kurs dipakai sebagai konteks indikatif di bagian hasil.</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="fw-semibold mb-2">Parameter Pascapanen & Operasional Tetap</div>
                            @include('pages.calculator.partials.overrides', ['categories' => ['pascapanen', 'operasional']])
                        </div>
                    </fieldset>

                    <div class="calc-form-actions">
                        @if(!$canSubmit)
                            <span class="calc-badge warn"><i class="ri-lock-line"></i>Mode baca — izin simulasi diperlukan</span>
                        @else
                            @if(!$scenario)
                                <div class="form-check me-auto">
                                    <input class="form-check-input" type="checkbox" value="1" name="save_scenario" id="save_scenario" @checked(old('save_scenario'))>
                                    <label class="form-check-label" for="save_scenario">Simpan sebagai skenario dan buat snapshot</label>
                                </div>
                            @endif
                            <button type="submit" class="btn btn-primary" data-primary-submit data-loading-text="{{ $isEdit ? 'Menyimpan...' : 'Menghitung...' }}">
                                <i class="ri-calculator-line me-1"></i>{{ $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Produksi Green Bean' }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        @if($result)
            @include('pages.calculator.partials.result-meta', ['result' => $result])
            @include('pages.calculator.partials.result-production', ['result' => $result])
        @else
            <div class="calc-empty">
                <i class="ri-seedling-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Masukkan rendemen dan kapasitas produksi untuk membandingkan HPP rasio 5:1 dan 5,5:1.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
