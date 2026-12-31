@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / Pengaturan Parameter</div>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageSubtitle }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @if($canManageParameters)
                        <a href="{{ route('calculator.parameters.create') }}" class="btn btn-primary"><i class="ri-add-line me-1"></i>Tambah Parameter</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="calc-card">
            <div class="calc-card-header">
                <h5><i class="ri-filter-3-line me-1"></i>Filter Parameter</h5>
                <span class="calc-badge">{{ $parameters->total() }} parameter</span>
            </div>
            <div class="calc-card-body">
                <form method="GET" action="{{ route('calculator.parameters.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label" for="search">Cari kode / nama / sumber</label>
                        <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="contoh: upah_petik">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="category">Kategori</label>
                        <select id="category" name="category" class="form-select">
                            <option value="">— Semua kategori —</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">— Semua —</option>
                            <option value="active" @selected(request('status') === 'active')>Aktif</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="ri-search-line me-1"></i>Cari</button>
                        <a href="{{ route('calculator.parameters.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        @if($parameters->isEmpty())
            <div class="calc-empty">
                <i class="ri-settings-4-line"></i>
                <div class="calc-serif fs-4 mt-2">Parameter tidak ditemukan</div>
                <p class="mb-0">Ubah filter pencarian atau tambahkan parameter master baru. Pastikan seeder parameter kalkulator sudah dijalankan.</p>
            </div>
        @else
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-settings-4-line me-1"></i>Daftar Parameter Master</h5>
                    <span class="calc-note">Nilai di sini menjadi default seluruh kalkulator dan tercatat riwayat versinya.</span>
                </div>
                <div class="calc-card-body p-0 table-responsive">
                    <table class="calc-table calc-table-stack">
                        <thead>
                            <tr>
                                <th>Kode / Nama</th>
                                <th>Kategori</th>
                                <th>Basis</th>
                                <th class="num">Nilai</th>
                                <th>Sumber</th>
                                <th>Efektif</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parameters as $parameter)
                                <tr>
                                    <td data-label="Parameter">
                                        <div>
                                            <div class="fw-semibold">{{ $parameter->name }}</div>
                                            <div class="calc-note"><code>{{ $parameter->code }}</code> · v{{ $parameter->versions_count }} riwayat</div>
                                        </div>
                                    </td>
                                    <td data-label="Kategori"><span class="calc-badge">{{ $categories[$parameter->category] ?? $parameter->category }}</span></td>
                                    <td data-label="Basis"><span class="calc-badge forest">{{ $parameter->basis }}</span></td>
                                    <td class="num fw-semibold" data-label="Nilai">
                                        <div>
                                            {{ calc_num($parameter->current_value, 2) }}
                                            <div class="calc-note">{{ $parameter->unit }}</div>
                                        </div>
                                    </td>
                                    <td class="calc-note" style="max-width: 180px;" data-label="Sumber">{{ $parameter->source ?: '—' }}</td>
                                    <td class="calc-note" data-label="Efektif">{{ $parameter->effective_date?->format('d/m/Y') ?? '—' }}</td>
                                    <td data-label="Status">
                                        @if($parameter->is_active)
                                            <span class="calc-badge forest">Aktif</span>
                                        @else
                                            <span class="calc-badge danger">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end" data-label="Aksi">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('calculator.parameters.edit', $parameter->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat / Ubah">
                                                <i class="ri-{{ $canManageParameters ? 'edit-2-line' : 'eye-line' }}"></i>
                                            </a>
                                            @if($canManageParameters)
                                                <form method="POST" action="{{ route('calculator.parameters.destroy', $parameter->id) }}" onsubmit="return confirm('Hapus/nonaktifkan parameter {{ $parameter->code }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus / nonaktifkan"><i class="ri-delete-bin-line"></i></button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($parameters->hasPages())
                    <div class="calc-card-body border-top">
                        {{ $parameters->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
