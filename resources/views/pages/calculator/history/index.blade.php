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
                <div class="calc-inline-actions">
                    @if($canSimulate)
                        <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Simulasi Baru</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="calc-card">
            <div class="calc-card-header">
                <h5><i class="ri-filter-3-line me-1"></i>Cari &amp; filter</h5>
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
                        <label class="form-label" for="module">Modul asal</label>
                        <select id="module" name="module" class="form-select">
                            <option value="">— Semua —</option>
                            @foreach(['full' => 'Lengkap (harga ceri)', 'cultivation' => 'Budidaya', 'production' => 'Produksi GB', 'hpp' => 'HPP', 'profit-bep' => 'Profit & BEP', 'distribution' => 'Distribusi'] as $value => $label)
                                <option value="{{ $value }}" @selected(request('module') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="ri-search-line me-1"></i>Cari</button>
                        <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary" title="Reset filter"><i class="ri-refresh-line"></i></a>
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
                    <a href="{{ route('calculator.cultivation.index') }}" class="btn btn-primary"><i class="ri-calculator-line me-1"></i>Mulai Simulasi</a>
                @endif
            </div>
        @else
            <form method="POST" action="{{ route('calculator.scenarios.compare') }}" id="calcCompareForm">
                @csrf
                <input type="hidden" name="name" value="Perbandingan {{ now()->format('d/m/Y H:i') }}">
            </form>

            <div class="calc-card">
                <div class="calc-card-header">
                    <div>
                        <h5 class="mb-0"><i class="ri-file-list-3-line me-1"></i>Daftar skenario ({{ $scenarios->total() }})</h5>
                        <div class="calc-note mt-1">Centang 2–6 skenario untuk membandingkan.</div>
                    </div>
                    <button type="submit" form="calcCompareForm" class="btn btn-sm btn-primary" data-primary-submit>
                        <i class="ri-bar-chart-grouped-line me-1"></i>Bandingkan terpilih
                    </button>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead>
                            <tr>
                                <th style="width: 32px;"><span class="visually-hidden">Pilih</span></th>
                                <th>Skenario</th>
                                <th>Pembuat</th>
                                <th class="num">HPP / kg GB</th>
                                <th class="num">Harga jual</th>
                                <th class="num">Laba / bln</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scenarios as $item)
                                <tr>
                                    <td data-label="">
                                        <input class="form-check-input" type="checkbox" name="scenario_ids[]" value="{{ $item->id }}" form="calcCompareForm" aria-label="Pilih {{ $item->code }}">
                                    </td>
                                    <td data-label="Skenario">
                                        <div>
                                            <a href="{{ route('calculator.scenarios.show', $item->id) }}" class="fw-semibold text-decoration-none">{{ $item->name }}</a>
                                            <div class="calc-note">{{ $item->code }} · {{ $item->snapshots_count }} snapshot · {{ $item->last_calculated_at?->format('d/m/Y H:i') ?? $item->created_at?->format('d/m/Y H:i') }}</div>
                                            @if($item->lot || $item->commodity)
                                                <div class="calc-note">
                                                    @if($item->commodity){{ $item->commodity->name }}@endif
                                                    @if($item->grade) · {{ $item->grade->name }}@endif
                                                    @if($item->lot) · LOT {{ $item->lot->code }}@endif
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td data-label="Pembuat">{{ $item->creator?->name ?? '-' }}</td>
                                    <td class="num" data-label="HPP / kg GB">{{ $item->result ? calc_rp($item->result->hpp_per_kg_gb) : '—' }}</td>
                                    <td class="num fw-semibold" data-label="Harga jual">{{ $item->result ? calc_rp($item->result->selling_price_per_kg_gb) : '—' }}</td>
                                    <td class="num" data-label="Laba / bln">{{ $item->result ? calc_rp($item->result->profit_monthly) : '—' }}</td>
                                    <td class="text-end" data-label="Aksi">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('calculator.scenarios.show', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="Detail" aria-label="Detail {{ $item->code }}"><i class="ri-eye-line"></i></a>
                                            @if($canSimulate)
                                                <form method="POST" action="{{ route('calculator.scenarios.duplicate', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Duplikat" aria-label="Duplikat {{ $item->code }}"><i class="ri-file-copy-line"></i></button>
                                                </form>
                                            @endif
                                            @if($canDeleteSimulation)
                                                <form method="POST" action="{{ route('calculator.scenarios.destroy', $item->id) }}" class="d-inline" onsubmit="return confirm('Hapus skenario {{ $item->code }}? Tindakan ini dapat dipulihkan oleh admin.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus {{ $item->code }}"><i class="ri-delete-bin-line"></i></button>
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
                    <h5><i class="ri-bar-chart-grouped-line me-1"></i>Perbandingan tersimpan</h5>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Nama</th><th>Jumlah skenario</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @foreach($comparisons as $comparison)
                                <tr>
                                    <td class="fw-semibold" data-label="Nama">{{ $comparison->name }}</td>
                                    <td data-label="Jumlah skenario">{{ count($comparison->scenario_ids ?? []) }} skenario</td>
                                    <td class="calc-note" data-label="Dibuat">{{ $comparison->created_at?->format('d/m/Y H:i') }} · {{ $comparison->creator?->name }}</td>
                                    <td class="text-end" data-label="Aksi">
                                        <a href="{{ route('calculator.comparisons.show', $comparison->id) }}" class="btn btn-sm btn-outline-secondary"><i class="ri-eye-line me-1"></i>Lihat</a>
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
