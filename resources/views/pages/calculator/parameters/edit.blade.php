@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / <a href="{{ route('calculator.parameters.index') }}">Pengaturan Parameter</a> / Ubah</div>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageSubtitle }}</p>
        </div>

        <div class="row g-3">
            <div class="col-xl-8">
                <form method="POST" action="{{ route('calculator.parameters.update', $parameter->id) }}" data-calc-form>
                    @csrf
                    @method('PUT')
                    <div class="calc-card mb-0">
                        <div class="calc-card-header">
                            <h5><i class="ri-edit-2-line me-1"></i>Data Parameter</h5>
                            <span class="calc-badge {{ $parameter->is_active ? 'forest' : 'danger' }}">{{ $parameter->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <div class="calc-card-body">
                            <fieldset @disabled(!$canManageParameters)>
                                @include('pages.calculator.parameters.partials.form', ['parameter' => $parameter])
                            </fieldset>
                            <div class="calc-form-actions">
                                <a href="{{ route('calculator.parameters.index') }}" class="btn btn-outline-secondary">Kembali</a>
                                @if($canManageParameters)
                                    <button type="submit" class="btn btn-primary" data-primary-submit data-loading-text="Menyimpan...">
                                        <i class="ri-save-3-line me-1"></i>Simpan Perubahan
                                    </button>
                                @else
                                    <span class="calc-badge warn"><i class="ri-lock-line"></i>Mode baca — izin kelola parameter diperlukan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-xl-4">
                <div class="calc-card mb-0">
                    <div class="calc-card-header">
                        <h5><i class="ri-information-line me-1"></i>Ringkasan</h5>
                    </div>
                    <div class="calc-card-body">
                        <div class="calc-kv"><span>Kode</span><span><code>{{ $parameter->code }}</code></span></div>
                        <div class="calc-kv"><span>Kategori</span><span>{{ $categories[$parameter->category] ?? $parameter->category }}</span></div>
                        <div class="calc-kv"><span>Basis</span><span>{{ $parameter->basis }}</span></div>
                        <div class="calc-kv"><span>Nilai berlaku</span><span>{{ calc_num($parameter->current_value, 2) }} {{ $parameter->unit }}</span></div>
                        <div class="calc-kv"><span>Versi aktif</span><span>v{{ $parameter->versions->max('version') ?? 1 }}</span></div>
                        <div class="calc-kv"><span>Dibuat</span><span>{{ $parameter->created_at?->format('d/m/Y H:i') }}</span></div>
                        <div class="calc-kv"><span>Diperbarui</span><span>{{ $parameter->updated_at?->format('d/m/Y H:i') }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="calc-card mt-3">
            <div class="calc-card-header">
                <h5><i class="ri-git-commit-line me-1"></i>Riwayat Versi ({{ $versions->count() }})</h5>
                <span class="calc-note">Perubahan nilai tercatat otomatis; snapshot skenario lama tetap menampilkan parameter saat dihitung.</span>
            </div>
            <div class="calc-card-body p-0 table-responsive">
                <table class="calc-table">
                    <thead>
                        <tr>
                            <th>Versi</th>
                            <th class="num">Nilai Baru</th>
                            <th class="num">Nilai Sebelumnya</th>
                            <th>Tanggal Efektif</th>
                            <th>Sumber</th>
                            <th>Catatan Perubahan</th>
                            <th>Diubah Oleh</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($versions as $version)
                            <tr>
                                <td><span class="calc-badge {{ $loop->first ? 'forest' : '' }}">v{{ $version->version }}</span></td>
                                <td class="num fw-semibold">{{ calc_num($version->value, 2) }}</td>
                                <td class="num">{{ $version->previous_value !== null ? calc_num($version->previous_value, 2) : '—' }}</td>
                                <td class="calc-note">{{ $version->effective_date?->format('d/m/Y') ?? '—' }}</td>
                                <td class="calc-note">{{ $version->source ?: '—' }}</td>
                                <td>{{ $version->notes ?: '—' }}</td>
                                <td>{{ $version->changedBy?->name ?? 'Sistem' }}</td>
                                <td class="calc-note">{{ $version->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center calc-note py-3">Belum ada riwayat versi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
