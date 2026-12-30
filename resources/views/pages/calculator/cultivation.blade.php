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
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / Biaya Budidaya</div>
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
                    <h5><i class="ri-settings-3-line me-1"></i>Input Produksi & Identitas Skenario</h5>
                    @if($scenario)<span class="calc-badge">{{ $scenario->code }}</span>@endif
                </div>
                <div class="calc-card-body">
                    <fieldset @disabled(!$canSubmit)>
                        @include('pages.calculator.partials.scenario-meta')
                        <hr class="my-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label" for="area_ha">Luas Lahan (ha)</label>
                                <input type="number" step="any" min="0.0001" id="area_ha" name="inputs[area_ha]" class="form-control @error('inputs.area_ha') is-invalid @enderror" value="{{ $val('area_ha', $defaultInputs['area_ha'] ?? 1) }}" required>
                                @error('inputs.area_ha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="trees_per_ha">Populasi Pohon / ha</label>
                                <input type="number" step="1" min="1" id="trees_per_ha" name="inputs[trees_per_ha]" class="form-control @error('inputs.trees_per_ha') is-invalid @enderror" value="{{ $val('trees_per_ha', $defaultInputs['trees_per_ha'] ?? 1600) }}" required>
                                @error('inputs.trees_per_ha')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="ceri_per_tree_kg">Produksi Ceri / Pohon (kg)</label>
                                <input type="number" step="any" min="0.0001" id="ceri_per_tree_kg" name="inputs[ceri_per_tree_kg]" class="form-control @error('inputs.ceri_per_tree_kg') is-invalid @enderror" value="{{ $val('ceri_per_tree_kg', $defaultInputs['ceri_per_tree_kg'] ?? 3.75) }}" required>
                                @error('inputs.ceri_per_tree_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Estimasi Produksi Ceri</label>
                                <div class="form-control bg-light" id="estimate_ceri_preview">{{ calc_num((float) $val('area_ha', $defaultInputs['area_ha'] ?? 1) * (float) $val('trees_per_ha', $defaultInputs['trees_per_ha'] ?? 1600) * (float) $val('ceri_per_tree_kg', $defaultInputs['ceri_per_tree_kg'] ?? 3.75), 2) }} kg</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="fw-semibold mb-2">Biaya Budidaya & Panen (nilai master dapat di-override per skenario)</div>
                            @include('pages.calculator.partials.overrides', ['categories' => ['budidaya', 'panen']])
                        </div>
                    </fieldset>

                    <div class="calc-form-actions">
                        @if(!$canSubmit)
                            <span class="calc-badge warn"><i class="ri-lock-line"></i>Mode baca — Anda tidak memiliki izin membuat/mengubah simulasi</span>
                        @else
                            @if(!$scenario)
                                <div class="form-check me-auto">
                                    <input class="form-check-input" type="checkbox" value="1" name="save_scenario" id="save_scenario" @checked(old('save_scenario'))>
                                    <label class="form-check-label" for="save_scenario">Simpan sebagai skenario dan buat snapshot</label>
                                </div>
                            @endif
                            <button type="submit" class="btn btn-primary" data-primary-submit data-loading-text="{{ $isEdit ? 'Menyimpan...' : 'Menghitung...' }}">
                                <i class="ri-calculator-line me-1"></i>{{ $isEdit ? 'Perbarui & Hitung Ulang' : 'Hitung Biaya Budidaya' }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        @if($result)
            @include('pages.calculator.partials.result-meta', ['result' => $result])
            @include('pages.calculator.partials.result-cultivation', ['result' => $result])
        @else
            <div class="calc-empty">
                <i class="ri-calculator-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada hasil perhitungan</div>
                <p class="mb-0">Isi input produksi dan biaya, lalu tekan <strong>Hitung Biaya Budidaya</strong>. Semua angka dihitung dari parameter master yang aktif.</p>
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
