@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
@php
    $editModuleRoutes = [
        'cultivation' => 'calculator.cultivation.index',
        'production' => 'calculator.production.index',
        'hpp' => 'calculator.hpp.index',
        'profit-bep' => 'calculator.profit-bep.index',
        'distribution' => 'calculator.distribution.index',
        'full' => 'calculator.ceri-price.index',
    ];
    $editRoute = $editModuleRoutes[$scenario->module] ?? 'calculator.cultivation.index';
    $highlightModule = $scenario->module === 'full' ? 'ceri-price' : $scenario->module;
    $canEdit = $canEditParameter;
    $sellingPrice = $result['summary']['selling_price_per_kg_gb'] ?? 0;
@endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / <a href="{{ route('calculator.scenarios.index') }}">Riwayat</a> / {{ $scenario->code }}</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $scenario->name }}</h1>
                    <p>{{ $scenario->description ?: 'Skenario kalkulator perdagangan kopi.' }}</p>
                    <div class="d-flex flex-wrap gap-2 align-items-center mt-2">
                        <span class="calc-badge">{{ $scenario->code }}</span>
                        <span class="calc-note">Dibuat {{ $scenario->creator?->name ?? '-' }} · {{ $scenario->created_at?->format('d/m/Y H:i') }}</span>
                        <span class="calc-note">· Terakhir dihitung {{ $scenario->last_calculated_at?->format('d/m/Y H:i') ?? '-' }}</span>
                    </div>
                </div>
                <div class="calc-inline-actions">
                    @if($canSimulate)
                        <a href="{{ route($editRoute, ['scenario' => $scenario->id]) }}" class="btn btn-primary"><i class="ri-edit-2-line me-1"></i>Buka &amp; Ubah</a>
                    @endif
                    @if($canExport)
                        <a href="{{ route('calculator.scenarios.export.pdf', array_filter(['scenario' => $scenario->id, 'snapshot' => $selectedSnapshot?->id])) }}" class="btn btn-outline-secondary"><i class="ri-file-pdf-line me-1"></i>PDF</a>
                        <a href="{{ route('calculator.scenarios.export.excel', array_filter(['scenario' => $scenario->id, 'snapshot' => $selectedSnapshot?->id])) }}" class="btn btn-outline-secondary"><i class="ri-file-excel-line me-1"></i>Excel</a>
                        <a href="{{ route('calculator.scenarios.print', array_filter(['scenario' => $scenario->id, 'snapshot' => $selectedSnapshot?->id])) }}" target="_blank" class="btn btn-outline-secondary"><i class="ri-printer-line me-1"></i>Cetak</a>
                    @endif
                </div>
            </div>
        </div>

        @if($selectedSnapshot)
            <div class="calc-note mb-3">
                <i class="ri-git-commit-line me-1"></i>Menampilkan <strong>Snapshot v{{ $selectedSnapshot->version }}</strong> — {{ $selectedSnapshot->label }} ({{ $selectedSnapshot->created_at?->format('d/m/Y H:i') }}), formula {{ $selectedSnapshot->formula_version }}.
            </div>
        @endif

        @if(! $result)
            <div class="calc-empty mb-3">
                <i class="ri-error-warning-line"></i>
                <div class="calc-serif fs-4 mt-2">Skenario belum memiliki hasil</div>
                <p class="mb-0">Buka skenario di modul kalkulator dan hitung ulang untuk membuat snapshot pertama.</p>
            </div>
        @else
            @include('pages.calculator.partials.result-highlight', ['result' => $result, 'module' => $highlightModule])

            @include('pages.calculator.partials.result-meta', ['result' => $result])
            @include('pages.calculator.partials.result-cultivation', ['result' => $result])
            @include('pages.calculator.partials.result-ceri-price', ['result' => $result])
            @include('pages.calculator.partials.result-production', ['result' => $result])
            @include('pages.calculator.partials.result-hpp', ['result' => $result])
            @include('pages.calculator.partials.result-profit-bep', ['result' => $result])
            @include('pages.calculator.partials.result-distribution', ['result' => $result])

            @php $mr = $result['sections']['market_reference'] ?? []; @endphp
            <details class="calc-disclosure">
                <summary>
                    <span>
                        Referensi harga acuan global (indikatif)
                        <span class="summary-sub">{{ ($mr['is_fallback'] ?? true) ? 'Fallback parameter pasar' : 'Data harga acuan' }} — pembanding, bukan dasar harga jual skenario.</span>
                    </span>
                </summary>
                <div class="calc-disclosure-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-xl-3"><div class="calc-metric"><div class="label">Harga London</div><div class="value">{{ calc_num($mr['london_price_usd_per_kg'] ?? 0, 3) }} USD</div><div class="sub">per {{ $mr['price_unit'] ?? 'kg' }} · kurs {{ calc_num($mr['kurs'] ?? 0, 0) }}</div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="calc-metric"><div class="label">Harga acuan indikatif</div><div class="value">{{ calc_rp($mr['reference_price_idr_per_kg'] ?? 0) }}</div><div class="sub">per kg green bean</div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="calc-metric"><div class="label">Selisih vs harga jual</div><div class="value">{{ calc_rp($mr['difference_vs_selling_price'] ?? 0) }}</div><div class="sub">Harga jual {{ calc_rp($sellingPrice) }}</div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="calc-metric"><div class="label">Sumber data</div><div class="value" style="font-size: 1.05rem;">{{ $mr['source'] ?? $mr['price_formula_name'] ?? 'Parameter default' }}</div><div class="sub">Efektif {{ $mr['effective_date'] ?? $mr['rate_date'] ?? '-' }}</div></div></div>
                    </div>
                    <div class="calc-note mt-3"><i class="ri-information-line me-1"></i>Harga acuan global dan kurs bersifat referensi indikatif. Harga jual skenario tetap dihitung dari HPP dan target margin, bukan disamakan otomatis dengan harga global.</div>
                </div>
            </details>
        @endif

        @if($snapshots->isNotEmpty())
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-git-commit-line me-1"></i>Riwayat snapshot ({{ $snapshots->count() }})</h5>
                    <span class="calc-note">Snapshot menyimpan input, parameter master, versi formula, dan hasil.</span>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead><tr><th>Versi</th><th>Label</th><th>Formula</th><th>Disimpan oleh</th><th>Waktu</th><th>Hash</th><th class="text-end">Aksi</th></tr></thead>
                        <tbody>
                            @foreach($snapshots as $snapshot)
                                <tr>
                                    <td data-label="Versi"><span class="calc-badge {{ $selectedSnapshot && $selectedSnapshot->id === $snapshot->id ? 'forest' : '' }}">v{{ $snapshot->version }}</span></td>
                                    <td data-label="Label">{{ $snapshot->label }}</td>
                                    <td data-label="Formula">{{ $snapshot->formula_version }}</td>
                                    <td data-label="Disimpan oleh">{{ $snapshot->saver?->name ?? '-' }}</td>
                                    <td class="calc-note" data-label="Waktu">{{ $snapshot->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="calc-note" data-label="Hash" title="{{ $snapshot->snapshot_hash }}">{{ substr($snapshot->snapshot_hash, 0, 12) }}…</td>
                                    <td class="text-end" data-label="Aksi">
                                        @if($selectedSnapshot && $selectedSnapshot->id === $snapshot->id)
                                            <span class="calc-badge forest">Ditampilkan</span>
                                        @else
                                            <a href="{{ route('calculator.scenarios.show', ['scenario' => $scenario->id, 'snapshot' => $snapshot->id]) }}" class="btn btn-sm btn-outline-secondary">Lihat versi</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <details class="calc-disclosure">
            <summary>
                <span>
                    Identitas, integrasi data &amp; audit skenario
                    <span class="summary-sub">Referensi petani, lahan, komoditas, LOT, harga acuan, dan versi formula.</span>
                </span>
            </summary>
            <div class="calc-disclosure-body">
                <div class="row g-3">
                    <div class="col-md-6 col-xl-3">
                        <div class="calc-kv"><span>Formula version</span><span>{{ $scenario->formula_version }}</span></div>
                        <div class="calc-kv"><span>Modul asal</span><span>{{ $scenario->module }}</span></div>
                        <div class="calc-kv"><span>Jumlah snapshot</span><span>{{ $snapshots->count() }}</span></div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="calc-kv"><span>Komoditas / Klon</span><span>{{ $scenario->commodity?->name ?? '—' }} @if($scenario->variety) / {{ $scenario->variety->klon ?? $scenario->variety->name }}@endif</span></div>
                        <div class="calc-kv"><span>Grade</span><span>{{ $scenario->grade?->name ?? '—' }}</span></div>
                        <div class="calc-kv"><span>LOT Traceability</span><span>{{ $scenario->lot?->code ?? '—' }}</span></div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="calc-kv"><span>Petani / Lahan</span><span>{{ $scenario->farmer?->name ?? '—' }} @if($scenario->land) / {{ $scenario->land->name }}@endif</span></div>
                        <div class="calc-kv"><span>Harga acuan global</span><span>{{ $scenario->globalPrice ? $scenario->globalPrice->source . ' ' . calc_num($scenario->globalPrice->price, 2) : '—' }}</span></div>
                        <div class="calc-kv"><span>Kurs</span><span>{{ $scenario->exchangeRate ? calc_num($scenario->exchangeRate->rate, 0) : '—' }}</span></div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="calc-kv"><span>Dibuat oleh</span><span>{{ $scenario->creator?->name ?? '-' }}</span></div>
                        <div class="calc-kv"><span>Dibuat</span><span>{{ $scenario->created_at?->format('d/m/Y H:i') }}</span></div>
                        <div class="calc-kv"><span>Terakhir dihitung</span><span>{{ $scenario->last_calculated_at?->format('d/m/Y H:i') ?? '-' }}</span></div>
                    </div>
                </div>
                <div class="calc-note mt-3"><i class="ri-shield-check-line me-1"></i>Referensi ke data master hanya untuk keterkaitan dan tidak mengubah riwayat data sumber. Setiap perhitungan ulang membuat snapshot baru tanpa menimpa snapshot lama.</div>
            </div>
        </details>

        @if($result && $canUseInOffer)
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-file-transfer-line me-1"></i>Gunakan hasil kalkulator dalam penawaran</h5>
                    <span class="calc-badge warn">Perlu konfirmasi eksplisit</span>
                </div>
                <div class="calc-card-body">
                    <div class="alert alert-warning border-0 mb-3">
                        <i class="ri-alert-line me-1"></i>Penawaran akan menautkan skenario <strong>{{ $scenario->code }}</strong> dan snapshot <strong>v{{ $selectedSnapshot?->version ?? '-' }}</strong>. Snapshot bersifat permanen; perubahan parameter di masa depan tidak mengubah penawaran ini.
                    </div>
                    <form method="POST" action="{{ route('calculator.scenarios.use-in-offer', $scenario->id) }}" data-calc-form>
                        @csrf
                        <input type="hidden" name="snapshot_id" value="{{ $selectedSnapshot?->id }}">
                        <div class="row g-3">
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_direction">Arah penawaran</label>
                                <select id="offer_direction" name="direction" class="form-select @error('direction') is-invalid @enderror" required>
                                    <option value="sale" @selected(old('direction', 'sale') === 'sale')>Jual (sale)</option>
                                    <option value="purchase" @selected(old('direction') === 'purchase')>Beli (purchase)</option>
                                </select>
                                @error('direction')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_receiver_id">Pihak penerima</label>
                                <select id="offer_receiver_id" name="receiver_id" class="form-select @error('receiver_id') is-invalid @enderror" required>
                                    <option value="">— Pilih pengguna —</option>
                                    @foreach($offerUsers as $user)
                                        <option value="{{ $user->id }}" @selected((string) old('receiver_id') === (string) $user->id)>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('receiver_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_lot_id">LOT (opsional)</label>
                                <select id="offer_lot_id" name="lot_id" class="form-select">
                                    <option value="">— Tanpa LOT —</option>
                                    @foreach($lots as $lot)
                                        <option value="{{ $lot->id }}" @selected((string) old('lot_id', $scenario->lot_id) === (string) $lot->id)>{{ $lot->code }}@if($lot->owner) · {{ $lot->owner->name }}@endif</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_quantity_kg">Kuantitas (kg)</label>
                                <input type="number" step="0.01" min="0.01" id="offer_quantity_kg" name="quantity_kg" class="form-control @error('quantity_kg') is-invalid @enderror" value="{{ old('quantity_kg', $inputs['monthly_production_kg'] ?? ($defaultInputs['monthly_production_kg'] ?? 2000)) }}" required>
                                @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_unit_price">Harga satuan (Rp/kg)</label>
                                <input type="number" step="0.01" min="0" id="offer_unit_price" name="unit_price" class="form-control" value="{{ old('unit_price', $sellingPrice) }}" required>
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_currency">Mata uang</label>
                                <input type="text" id="offer_currency" name="currency" class="form-control" value="{{ old('currency', 'IDR') }}" maxlength="10">
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_valid_until">Berlaku sampai</label>
                                <input type="date" id="offer_valid_until" name="valid_until" class="form-control @error('valid_until') is-invalid @enderror" value="{{ old('valid_until', now()->addDays(7)->toDateString()) }}">
                                @error('valid_until')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 col-xl-3">
                                <label class="form-label" for="offer_notes">Catatan</label>
                                <input type="text" id="offer_notes" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Opsional">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input @error('confirmed') is-invalid @enderror" type="checkbox" value="1" id="offer_confirmed" name="confirmed" @checked(old('confirmed'))>
                                    <label class="form-check-label" for="offer_confirmed">
                                        Saya mengonfirmasi penggunaan hasil kalkulator snapshot ini sebagai dasar penawaran dan memahami data penawaran akan tertaut ke snapshot tersebut.
                                    </label>
                                    @error('confirmed')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="calc-form-actions">
                            <button type="submit" class="btn btn-primary" data-primary-submit data-loading-text="Membuat penawaran...">
                                <i class="ri-file-transfer-line me-1"></i>Buat Penawaran dari Snapshot
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="calc-card">
            <div class="calc-card-header">
                <h5><i class="ri-git-branch-line me-1"></i>Aksi skenario</h5>
            </div>
            <div class="calc-card-body">
                <div class="calc-inline-actions">
                    @if($canSimulate)
                        <form method="POST" action="{{ route('calculator.scenarios.duplicate', $scenario->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary"><i class="ri-file-copy-line me-1"></i>Duplikat Skenario</button>
                        </form>
                    @endif
                    @if($canEdit)
                        <form method="POST" action="{{ route('calculator.scenarios.recalculate', $scenario->id) }}" onsubmit="return confirm('Hitung ulang dengan parameter master terbaru? Snapshot baru akan dibuat tanpa menimpa snapshot lama.');">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary"><i class="ri-refresh-line me-1"></i>Hitung Ulang dengan Parameter Terbaru</button>
                        </form>
                    @endif
                    <a href="{{ route('calculator.scenarios.index') }}" class="btn btn-outline-secondary"><i class="ri-arrow-left-line me-1"></i>Kembali ke Riwayat</a>
                    @if($canDeleteSimulation)
                        <form method="POST" action="{{ route('calculator.scenarios.destroy', $scenario->id) }}" class="ms-auto" onsubmit="return confirm('Hapus skenario {{ $scenario->code }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"><i class="ri-delete-bin-line me-1"></i>Hapus Skenario</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
