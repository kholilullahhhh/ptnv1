@props([
    'id' => 'lpPriceChart',
    'endpoint' => null,
    'defaultRange' => '1m',
    'refreshSeconds' => 30,
    'title' => 'Harga acuan global',
    'subtitle' => 'Grafik diperbarui otomatis mengikuti data harga acuan terbaru yang tersimpan.',
    'detailUrl' => null,
    'detailLabel' => 'Harga Acuan',
])

@php
    $ranges = [
        '1d' => '1 Hari',
        '5d' => '5 Hari',
        '1m' => '1 Bulan',
        '3m' => '3 Bulan',
        '6m' => '6 Bulan',
        '1y' => '1 Tahun',
        'all' => 'Semua',
    ];
    $endpoint = $endpoint ?: route('public.pricing.data');
@endphp

<div id="{{ $id }}" class="lp-price-chart is-loading"
    data-price-chart
    data-endpoint="{{ $endpoint }}"
    data-default-range="{{ $defaultRange }}"
    data-refresh="{{ $refreshSeconds }}">

    <header class="lp-chart-head">
        <div class="lp-chart-heading">
            <span class="lp-chart-eyebrow">Data Harga</span>
            <h3>{{ $title }}</h3>
            <p>{{ $subtitle }}</p>
        </div>
        <div class="lp-chart-actions">
            @if ($detailUrl)
                <a href="{{ $detailUrl }}" class="lp-chart-detail">
                    {{ $detailLabel }} <i class="ri-arrow-right-line" aria-hidden="true"></i>
                </a>
            @endif
            <span class="lp-chart-status" data-chart-status aria-live="polite">
                <span class="lp-chart-dot" aria-hidden="true"></span>
                <span data-chart-status-text>Memuat data…</span>
            </span>
            <button type="button" class="lp-chart-refresh" data-chart-refresh
                aria-label="Muat ulang data harga" title="Muat ulang data harga">
                <i class="ri-refresh-line" aria-hidden="true"></i>
            </button>
        </div>
    </header>

    <div class="lp-chart-panel">
        <div class="lp-chart-toolbar">
            <div class="lp-chart-tabs" data-chart-commodities role="tablist" aria-label="Pilih komoditas" hidden></div>
            <div class="lp-chart-ranges" data-chart-ranges role="group" aria-label="Pilih rentang riwayat">
                @foreach ($ranges as $key => $label)
                    <button type="button"
                        class="lp-chart-range {{ $key === $defaultRange ? 'is-active' : '' }}"
                        data-range="{{ $key }}"
                        aria-pressed="{{ $key === $defaultRange ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="lp-chart-summary" data-chart-summary>
            <div class="lp-chart-hero lp-chart-placeholder" aria-hidden="true">
                <div class="lp-chart-leading">
                    <span class="lp-skel lp-skel-xs"></span>
                    <span class="lp-skel lp-skel-lg"></span>
                    <span class="lp-skel lp-skel-sm"></span>
                </div>
                <div class="lp-chart-stats">
                    <span class="lp-skel lp-skel-stat"></span>
                    <span class="lp-skel lp-skel-stat"></span>
                    <span class="lp-skel lp-skel-stat"></span>
                </div>
            </div>
        </div>

        <div class="lp-chart-canvas" data-chart-frame>
            <div class="lp-chart-skeleton" aria-hidden="true"></div>
            <svg class="lp-chart-svg" data-chart-svg viewBox="0 0 820 248" preserveAspectRatio="xMidYMid meet"
                role="img" tabindex="0"
                aria-label="Grafik riwayat harga acuan global. Gunakan tombol panah untuk menelusuri titik data."></svg>
            <div class="lp-chart-tooltip" data-chart-tooltip hidden></div>
            <div class="lp-chart-empty" data-chart-empty hidden>
                <i class="ri-line-chart-line" aria-hidden="true"></i>
                <p>Data riwayat harga belum tersedia untuk rentang ini.</p>
                <small>Coba pilih rentang lain atau muat ulang data.</small>
            </div>
        </div>

        <div class="lp-chart-foot" data-chart-foot>
            <span>Memuat data harga…</span>
        </div>
    </div>

    <span class="lp-sr-only" data-chart-sr aria-live="polite"></span>
</div>
