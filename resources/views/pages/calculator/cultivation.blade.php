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
    $submitLabel = $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Biaya Kebun';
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
                    <h5><i class="ri-plant-line me-1"></i>Hitung biaya kebun Anda</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        <div class="calc-form-section">
                            <div class="calc-section-title"><i class="ri-seedling-line"></i>Data kebun &amp; perkiraan panen</div>
                            <div class="calc-section-desc">Isi kondisi kebun Anda. Angka bawaan dapat langsung dipakai bila sesuai.</div>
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
                                    <div class="calc-metric accent h-100">
                                        <div class="label">Perkiraan panen ceri</div>
                                        <div class="value" id="estimate_ceri_preview">{{ calc_num((float) $val('area_ha', $defaultInputs['area_ha'] ?? 1) * (float) $val('trees_per_ha', $defaultInputs['trees_per_ha'] ?? 1600) * (float) $val('ceri_per_tree_kg', $defaultInputs['ceri_per_tree_kg'] ?? 3.75), 2) }} kg</div>
                                        <div class="sub">Luas kebun × jumlah pohon × hasil per pohon</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="calc-note mb-3">
                            <i class="ri-information-line me-1"></i>Biaya budidaya dan panen sudah disiapkan sistem berdasarkan parameter standar. Buka pengaturan di bawah hanya bila ada komponen biaya yang perlu disesuaikan.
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
            @include('pages.calculator.partials.result-cultivation', ['result' => $result, 'openDetails' => false])
        @else
            <div class="calc-empty">
                <i class="ri-calculator-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi data kebun, lalu tekan <strong>Hitung Biaya Kebun</strong> untuk melihat total biaya per kg ceri.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ids = ['area_ha', 'trees_per_ha', 'ceri_per_tree_kg'];
        const target = document.getElementById('estimate_ceri_preview');
        if (!target) return;
        function update() {
            let v = 1;
            ids.forEach(function (id) {
                const el = document.getElementById(id);
                if (el) v *= parseFloat(el.value || '0');
            });
            target.textContent = v.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' kg';
        }
        ids.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', update);
        });
    });
    </script>
@endsection
