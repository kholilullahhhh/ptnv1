@php
    $overrideCategories = (array) ($categories ?? []);
    $currentOverrides = old('inputs.overrides', $inputs['overrides'] ?? []);
    $hasOverrides = collect($currentOverrides)->contains(fn ($value) => $value !== null && $value !== '');
@endphp
<details class="calc-disclosure" @if($hasOverrides) open @endif>
    <summary>
        <span>
            Sesuaikan komponen biaya (opsional)
            <span class="summary-sub">Kosongkan untuk memakai nilai standar dari Pengaturan Parameter.</span>
        </span>
    </summary>
    <div class="calc-disclosure-body">
        <div class="table-responsive">
            <table class="calc-table calc-table-stack">
                <thead>
                    <tr>
                        <th>Komponen biaya</th>
                        <th class="num">Nilai standar</th>
                        <th class="num" style="width: 200px;">Nilai khusus (opsional)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overrideCategories as $category)
                        @foreach(($parametersByCategory[$category] ?? collect()) as $param)
                            <tr>
                                <td data-label="Komponen">
                                    <div>
                                        <div class="fw-semibold">{{ $param->name }}</div>
                                        <div class="calc-note">{{ $param->code }} · {{ $param->basis }} · {{ $param->source }}</div>
                                    </div>
                                </td>
                                <td class="num" data-label="Nilai standar">
                                    {{ calc_num($param->current_value, 2) }} <span class="calc-note">{{ $param->unit }}</span>
                                </td>
                                <td class="text-end" data-label="Nilai khusus">
                                    <input type="number" step="any" min="0"
                                           name="inputs[overrides][{{ $param->code }}]"
                                           value="{{ $currentOverrides[$param->code] ?? '' }}"
                                           class="form-control form-control-sm ms-auto"
                                           style="max-width: 190px;"
                                           placeholder="Contoh: {{ calc_num($param->current_value, 0) }}"
                                           aria-label="Nilai khusus untuk {{ $param->name }}">
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="calc-note mt-2"><i class="ri-information-line me-1"></i>Nilai khusus hanya berlaku untuk simulasi ini dan tidak mengubah parameter master. Perubahan permanen dilakukan admin di menu Pengaturan Parameter.</div>
    </div>
</details>
