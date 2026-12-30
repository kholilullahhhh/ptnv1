@extends('layouts/layoutMaster')

@section('title', $pageTitle)

@section('page-style')
    @include('pages.calculator.partials.styles')
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="calc-app">
        <div class="calc-hero">
            <div class="calc-breadcrumb"><a href="{{ route('calculator.dashboard.index') }}">Kalkulator Kopi</a> / <a href="{{ route('calculator.parameters.index') }}">Pengaturan Parameter</a> / Tambah</div>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageSubtitle }}</p>
        </div>

        <form method="POST" action="{{ route('calculator.parameters.store') }}" data-calc-form>
            @csrf
            <div class="calc-card">
                <div class="calc-card-header">
                    <h5><i class="ri-add-circle-line me-1"></i>Data Parameter Baru</h5>
                </div>
                <div class="calc-card-body">
                    @include('pages.calculator.parameters.partials.form', ['parameter' => $parameter])
                    <div class="calc-form-actions">
                        <a href="{{ route('calculator.parameters.index') }}" class="btn btn-calc-outline">Batal</a>
                        <button type="submit" class="btn btn-calc-primary" data-primary-submit data-loading-text="Menyimpan...">
                            <i class="ri-save-3-line me-1"></i>Simpan Parameter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('page-script')
    @include('pages.calculator.partials.scripts')
@endsection
