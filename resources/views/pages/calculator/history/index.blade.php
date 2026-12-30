@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / Riwayat Simulasi</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @if($canSimulate)
                        <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-calc-primary"><i class="ri-add-line me-1"></i>Simulasi Baru</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="calc-card">
            <div class="calc-card-header">
                <h5><i class="ri-filter-3-line me-1"></i>Filter Skenario</h5>
                <span class="calc-badge">{{ $viewAll ? 'Menampilkan semua pengguna' : 'Menampilkan milik Anda' }}</span>
            </div>
            <div class="calc-card-body">
                <form method="GET" action="{{ route('calculator.scenarios.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label" for="search">Cari kode / nama / catatan</label>
                        <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="KALK-... atau nama skenario">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">— Semua —</option>
                            @foreach(['saved' => 'Tersimpan', 'draft' => 'Draft', 'archived' => 'Arsip'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="module">Modul</label>
                        <select id="module" name="module" class="form-select">
                            <option value="">— Semua —</option>
                            @foreach(['full' => 'Lengkap', 'cultivation' => 'Budidaya', 'production' => 'Produksi GB', 'hpp' => 'HPP', 'profit-bep' => 'Profit & BEP', 'distribution' => 'Distribusi'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('module') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-calc-primary w-100"><i class="ri-search-line me-1"></i>Cari</button>
                        <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-calc-outline">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        @if($scenarios->isEmpty())
            <div class="calc-empty">
                <i class="ri-history-line"></i>
                <div class="calc-serif fs-4 mt-2">Belum ada skenario tersimpan</div>
                <p class="mb-3">Simpan hasil perhitungan dari salah satu modul kalkulator untuk membangun riwayat dan perbandingan.</p>
                @if($canSimulate)
                    <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-calc-primary"><i class="ri-calculator-line me-1"></i>Mulai Simulasi</a>
                @endif
            </div>
        @else
            <form method="POST" action="{{ route('calculator.scenarios.compare') }}" id="calcCompareForm">
                @csrf
                <input type="hidden" name="name" value="Perbandingan {{ now()->format('d/m/Y H:i') }}">
            </form>

            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-file-list-3-line me-1"></i>Daftar Skenario ({{ $scenarios->total() }})</h5>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <span class="calc-note">Centang 2–6 skenario untuk dibandingkan lalu</span>
                        <button type="submit" form="calcCompareForm" class="btn btn-sm btn-calc-coffee" data-primary-submit>
                            <i class="ri-bar-chart-grouped-line me-1"></i>Bandingkan
                        </button>
                    </div>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table">
                        <thead>
                            <tr>
                                <th style="width: 32px;"></th>
                                <th>Kode / Skenario</th>
                                <th>Pembuat</th>
                                <th class="num">HPP / kg GB</th>
                                <th class="num">Harga Jual</th>
                                <th class="num">Laba / Bln</th>
                                <th>Tanggal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scenarios as $item)
                                <tr>
                                    <td>
                                        <input class="form-check-input" type="checkbox" name="scenario_ids[]" value="{{ $item->id }}" form="calcCompareForm" aria-label="Pilih {{ $item->code }}">
                                    </td>
                                    <td>
                                        <a href="{{ route('calculator.scenarios.show', $item->id) }}" class="fw-semibold text-decoration-none" style="color: var(--calc-forest);">{{ $item->name }}</a>
                                        <div class="calc-note">{{ $item->code }} · {{ $item->snapshots_count }} snapshot · {{ $item->module }}</div>
                                        @if($item->lot || $item->commodity)
                                            <div class="calc-note">
                                                @if($item->commodity){{ $item->commodity->name }}@endif
                                                @if($item->grade) · {{ $item->grade->name }}@endif
                                                @if($item->lot) · LOT {{ $item->lot->code }}@endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $item->creator?->name ?? '-' }}</td>
                                    <td class="num">{{ $item->result ? calc_rp($item->result->hpp_per_kg_gb) : '—' }}</td>
                                    <td class="num fw-semibold">{{ $item->result ? calc_rp($item->result->selling_price_per_kg_gb) : '—' }}</td>
                                    <td class="num">{{ $item->result ? calc_rp($item->result->profit_monthly) : '—' }}</td>
                                    <td class="calc-note">{{ $item->last_calculated_at?->format('d/m/Y H:i') ?? $item->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('calculator.scenarios.show', $item->id) }}" class="btn btn-sm btn-calc-outline" title="Detail"><i class="ri-eye-line"></i></a>
                                            @if($canSimulate)
                                                <form method="POST" action="{{ route('calculator.scenarios.duplicate', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-calc-outline" title="Duplikat"><i class="ri-file-copy-line"></i></button>
                                                </form>
                                            @endif
                                            @if($canDeleteSimulation)
                                                <form method="POST" action="{{ route('calculator.scenarios.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('Hapus skenario {{ $item->code }}? Tindakan ini dapat dipulihkan oleh admin.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="ri-delete-bin-line"></i></button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($scenarios->hasPages())
                    <div class="calc-card-body border-top">
                        {{ $scenarios->links() }}
                    </div>
                @endif
            </div>
        @endif

        @if($comparisons->isNotEmpty())
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-bar-chart-grouped-line me-1"></i>Perbandingan Tersimpan</h5>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table">
                        <thead><tr><th>Nama</th><th>Jumlah Skenario</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @foreach($comparisons as $comparison)
                                <tr>
                                    <td class="fw-semibold">{{ $comparison->name }}</td>
                                    <td>{{ count($comparison->scenario_ids ?? []) }} skenario</td>
                                    <td class="calc-note">{{ $comparison->created_at?->format('d/m/Y H:i') }} · {{ $comparison->creator?->name }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('calculator.comparisons.show', $comparison->id) }}" class="btn btn-sm btn-calc-outline"><i class="ri-eye-line me-1"></i>Lihat</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
