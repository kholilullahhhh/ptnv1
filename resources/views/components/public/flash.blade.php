@php
  $flashSuccess = session('success');
  $flashError = session('error') ?: ($errors->any() ? $errors->first() : null);
@endphp
@if ($flashSuccess || $flashError)
  <div class="lp-flash-wrap" aria-live="polite">
    <div class="lp-alert {{ $flashError ? 'is-error' : 'is-success' }}">
      <i class="{{ $flashError ? 'ri-error-warning-line' : 'ri-checkbox-circle-line' }}" aria-hidden="true"></i>
      <span>{{ $flashError ?: $flashSuccess }}</span>
      <button type="button" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
    </div>
  </div>
@endif
