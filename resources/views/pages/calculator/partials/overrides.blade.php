@php
    $overrideCategories = (array) ($categories ?? []);
    $currentOverrides = old('inputs.overrides', $inputs['overrides'] ?? []);
@endphp
<div class="table-responsive">
    <table class="calc-table">
        <thead>
            <tr>
                <th>Parameter</th>
                <th>Basis</th>
                <th class="num">Nilai Master</th>
                <th style="width: 190px;">Override Skenario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($overrideCategories as $category)
                @foreach(($parametersByCategory[$category] ?? collect()) as $param)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $param->name }}</div>
                            <div class="calc-note">{{ $param->code }} · {{ $param->source }}</div>
                        </td>
                        <td><span class="calc-badge">{{ $param->basis }}</span></td>
                        <td class="num">{{ calc_num($param->current_value, 2) }} <span class="calc-note">{{ $param->unit }}</span></td>
                        <td>
                            <input type="number" step="any" min="0"
                                   name="inputs[overrides][{{ $param->code }}]"
                                   value="{{ $currentOverrides[$param->code] ?? '' }}"
                                   class="form-control form-control-sm"
                                   placeholder="{{ $param->current_value }}">
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
<div class="calc-note mt-2"><i class="ri-information-line me-1"></i>Kosongkan kolom override untuk memakai nilai master yang berlaku. Perubahan parameter master hanya dapat dilakukan di menu Pengaturan Parameter.</div>
