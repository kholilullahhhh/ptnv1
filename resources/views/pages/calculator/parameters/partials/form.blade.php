@php
    $isEdit = isset($parameter) && $parameter->exists;
    $basisOptions = [
        'per_ha_cycle' => 'Per ha per siklus',
        'per_tree' => 'Per pohon',
        'per_kg_ceri' => 'Per kg ceri',
        'per_kg_gb' => 'Per kg green bean',
        'per_month' => 'Per bulan (biaya tetap)',
        'percent_subtotal' => 'Persentase subtotal',
        'value' => 'Nilai langsung',
        'currency' => 'Mata uang / kurs',
    ];
@endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="param_code">Kode Parameter</label>
        <input type="text" id="param_code" name="code" class="form-control @error('code') is-invalid @enderror"
               value="{{ old('code', $parameter->code ?? '') }}" @readonly($isEdit) @required(!$isEdit)
               placeholder="contoh: biaya_pemangkasan" maxlength="100">
        @if($isEdit)
            <div class="calc-note">Kode tidak dapat diubah karena menjadi referensi rumus dan snapshot.</div>
        @endif
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label class="form-label" for="param_name">Nama Parameter</label>
        <input type="text" id="param_name" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $parameter->name ?? '') }}" required maxlength="255">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="param_category">Kategori</label>
        <select id="param_category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            @foreach($categories as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $parameter->category ?? 'budidaya') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="param_basis">Basis Perhitungan</label>
        <select id="param_basis" name="basis" class="form-select @error('basis') is-invalid @enderror" required>
            @foreach($basisOptions as $key => $label)
                <option value="{{ $key }}" @selected(old('basis', $parameter->basis ?? 'per_kg_gb') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('basis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="param_value">Nilai</label>
        <input type="number" step="any" id="param_value" name="current_value" class="form-control @error('current_value') is-invalid @enderror"
               value="{{ old('current_value', $parameter->current_value ?? 0) }}" required>
        @error('current_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="param_unit">Satuan</label>
        <input type="text" id="param_unit" name="unit" class="form-control @error('unit') is-invalid @enderror"
               value="{{ old('unit', $parameter->unit ?? '') }}" placeholder="Rp/kg GB" maxlength="40">
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="param_effective_date">Tanggal Efektif</label>
        <input type="date" id="param_effective_date" name="effective_date" class="form-control @error('effective_date') is-invalid @enderror"
               value="{{ old('effective_date', optional($parameter->effective_date ?? null)->format('Y-m-d') ?? now()->toDateString()) }}">
        @error('effective_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label class="form-label" for="param_sort_order">Urutan</label>
        <input type="number" min="0" max="9999" id="param_sort_order" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
               value="{{ old('sort_order', $parameter->sort_order ?? 0) }}">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-5">
        <label class="form-label" for="param_source">Sumber / Referensi</label>
        <input type="text" id="param_source" name="source" class="form-control @error('source') is-invalid @enderror"
               value="{{ old('source', $parameter->source ?? '') }}" placeholder="Robusta.xlsx / survei lapangan / kebijakan" maxlength="255">
        @error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="param_value_type">Tipe Nilai</label>
        <select id="param_value_type" name="value_type" class="form-select">
            @foreach(['decimal' => 'Desimal', 'integer' => 'Bulat', 'percentage' => 'Persentase', 'currency' => 'Rupiah'] as $key => $label)
                <option value="{{ $key }}" @selected(old('value_type', $parameter->value_type ?? 'decimal') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" role="switch" id="param_is_active" name="is_active" value="1"
                   @checked(old('is_active', $parameter->is_active ?? true))>
            <label class="form-check-label" for="param_is_active">Parameter aktif dipakai kalkulator</label>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="param_notes">Catatan / Asumsi</label>
        <textarea id="param_notes" name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" maxlength="2000">{{ old('notes', $parameter->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if($isEdit)
        <div class="col-md-6">
            <label class="form-label" for="param_change_notes">Alasan Perubahan (masuk riwayat versi)</label>
            <textarea id="param_change_notes" name="change_notes" class="form-control @error('change_notes') is-invalid @enderror" rows="3" maxlength="500" placeholder="contoh: update harga upah petik musim panen 2026">{{ old('change_notes') }}</textarea>
            @error('change_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endif
</div>
