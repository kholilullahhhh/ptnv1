@php
    $loadingText = $loadingText ?? ($isEdit ? 'Menyimpan...' : 'Menghitung...');
    $submitIcon = $submitIcon ?? 'ri-calculator-line';
@endphp

<div class="calc-form-actions">
    @if(! $canSubmit)
        <span class="calc-badge warn me-auto">
            <i class="ri-lock-line"></i>Mode baca — Anda tidak memiliki izin membuat atau mengubah simulasi
        </span>
    @else
        @if(! $scenario)
            <div class="form-check calc-save-option">
                <input class="form-check-input" type="checkbox" value="1" name="save_scenario" id="save_scenario" @checked(old('save_scenario'))>
                <div>
                    <label class="form-check-label" for="save_scenario">Simpan ke Riwayat (buat snapshot)</label>
                    <div class="calc-help">Opsional. Tanpa centang, hasil hanya tampil sementara. Bila nama skenario dikosongkan, sistem memberi nama otomatis.</div>
                </div>
            </div>
        @endif
        <button type="submit" class="btn btn-primary" data-primary-submit data-loading-text="{{ $loadingText }}">
            <i class="{{ $submitIcon }} me-1"></i>{{ $submitLabel }}
        </button>
    @endif
</div>
