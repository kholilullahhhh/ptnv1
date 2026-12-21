@extends('layouts/layoutMaster')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Katalog Produk /</span> Tambah Produk
        </h4>
    </div>

    <div class="row">
        <div class="col-md-9 mx-auto">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Form Tambah Produk</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="ri-arrow-left-line me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="cover">Cover Produk</label>
                                <input type="file" class="form-control @error('cover') is-invalid @enderror" id="cover" name="cover" accept="image/*" required>
                                <small class="text-muted">Format: JPG, PNG, GIF, WEBP. Maks 2MB. Tampil di katalog publik.</small>
                                @error('cover')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="preview-container" class="mt-2 d-none">
                                    <img id="preview-image" src="#" alt="Preview" class="img-thumbnail" style="max-height: 200px">
                                </div>
                            </div>

                            <div class="col-md-8 mb-3">
                                <label class="form-label" for="name">Nama Produk</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Robusta Lampung Green Bean Grade 1" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="sku">SKU</label>
                                <input type="text" class="form-control @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku') }}" placeholder="RB-LPG-G1-1KG">
                                @error('sku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="slug">Slug URL <span class="text-muted">(opsional)</span></label>
                                <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug') }}" placeholder="otomatis dari nama">
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="category">Kategori</label>
                                <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', 'Green Bean') }}" list="category-options" placeholder="Green Bean / Roasted / Sample">
                                <datalist id="category-options">
                                    <option value="Green Bean">
                                    <option value="Roasted">
                                    <option value="Sample">
                                    <option value="Merchandise">
                                    <option value="Minuman">
                                </datalist>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="origin">Asal / Origin</label>
                                <input type="text" class="form-control @error('origin') is-invalid @enderror" id="origin" name="origin" value="{{ old('origin') }}" placeholder="Lampung Barat">
                                @error('origin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="price">Harga (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="0" min="0" required>
                                </div>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="quantity">Stok</label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', 0) }}" placeholder="0" min="0" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="unit">Satuan</label>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit" value="{{ old('unit', 'kg') }}" placeholder="kg / pack / botol">
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="weight_grams">Berat (gram) <span class="text-muted">(opsional)</span></label>
                                <input type="number" class="form-control @error('weight_grams') is-invalid @enderror" id="weight_grams" name="weight_grams" value="{{ old('weight_grams') }}" placeholder="1000" min="0">
                                @error('weight_grams')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="sort_order">Urutan Tampil</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="processing_id">Proses Prosesor <span class="text-muted">(opsional)</span></label>
                                <select class="form-select @error('processing_id') is-invalid @enderror" id="processing_id" name="processing_id">
                                    <option value="">Tidak ditautkan</option>
                                    @foreach ($chainProcessings as $processing)
                                        <option value="{{ $processing->id }}" @selected(old('processing_id') == $processing->id)>
                                            {{ $processing->code }} — {{ $processing->process_type_label }} — {{ $processing->processor->name ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('processing_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="lot_id">Lot Hasil Olahan <span class="text-muted">(opsional)</span></label>
                                <select class="form-select @error('lot_id') is-invalid @enderror" id="lot_id" name="lot_id">
                                    <option value="">Tidak ditautkan</option>
                                    @foreach ($chainLots as $lot)
                                        <option value="{{ $lot->id }}" @selected(old('lot_id') == $lot->id)>
                                            {{ $lot->code }} — {{ number_format((float) $lot->remaining_kg, 2) }} kg
                                        </option>
                                    @endforeach
                                </select>
                                @error('lot_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="description">Deskripsi Singkat</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="2" maxlength="255" placeholder="Ringkasan produk untuk kartu katalog (maks 255 karakter)" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="details">Detail Produk <span class="text-muted">(opsional)</span></label>
                                <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="6" placeholder="Profil rasa, proses, kemasan, catatan pengiriman...">{{ old('details') }}</textarea>
                                @error('details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Aktifkan Produk (tampil di katalog publik)</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_featured">Produk Unggulan (tampil di Beranda)</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">Simpan Produk</button>
                            <button type="reset" class="btn btn-label-secondary">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    document.getElementById('cover').onchange = evt => {
        const [file] = evt.target.files;
        if (file) {
            const preview = document.getElementById('preview-image');
            const container = document.getElementById('preview-container');
            preview.src = URL.createObjectURL(file);
            container.classList.remove('d-none');
        }
    }
</script>
@endsection
