@php
    $calcProcessSteps = [
        ['key' => 'cultivation', 'num' => 1, 'label' => 'Biaya Kebun', 'title' => 'Biaya Budidaya', 'route' => 'calculator.cultivation.index', 'icon' => 'ri-plant-line'],
        ['key' => 'ceri-price', 'num' => 2, 'label' => 'Harga Ceri', 'title' => 'Harga Ceri', 'route' => 'calculator.ceri-price.index', 'icon' => 'ri-price-tag-3-line'],
        ['key' => 'production', 'num' => 3, 'label' => 'Green Bean', 'title' => 'Produksi Green Bean', 'route' => 'calculator.production.index', 'icon' => 'ri-seedling-line'],
        ['key' => 'hpp', 'num' => 4, 'label' => 'HPP & Jual', 'title' => 'HPP & Harga Jual', 'route' => 'calculator.hpp.index', 'icon' => 'ri-money-dollar-circle-line'],
        ['key' => 'profit-bep', 'num' => 5, 'label' => 'Laba & BEP', 'title' => 'Profit & BEP', 'route' => 'calculator.profit-bep.index', 'icon' => 'ri-line-chart-line'],
        ['key' => 'distribution', 'num' => 6, 'label' => 'Distribusi', 'title' => 'Distribusi Nilai', 'route' => 'calculator.distribution.index', 'icon' => 'ri-pie-chart-2-line'],
    ];
@endphp

<div class="calc-hero">
    <div class="calc-breadcrumb">
        <a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / {{ $pageTitle }}
    </div>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageSubtitle }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if($scenario)
                <a href="{{ route('calculator.scenarios.show', $scenario->id) }}" class="btn btn-outline-secondary">
                    <i class="ri-file-list-3-line me-1"></i>Detail Skenario
                </a>
            @endif
            <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary">
                <i class="ri-history-line me-1"></i>Riwayat
            </a>
        </div>
    </div>
</div>

<nav class="calc-process mb-3" aria-label="Tahapan kalkulator kopi">
    @foreach($calcProcessSteps as $step)
        <a href="{{ route($step['route']) }}"
           class="calc-process-step {{ ($module ?? '') === $step['key'] ? 'is-active' : '' }}"
           title="{{ $step['title'] }}"
           @if(($module ?? '') === $step['key']) aria-current="step" @endif>
            <span class="calc-process-num">{{ $step['num'] }}</span>
            <span>{{ $step['label'] }}</span>
        </a>
    @endforeach
</nav>
