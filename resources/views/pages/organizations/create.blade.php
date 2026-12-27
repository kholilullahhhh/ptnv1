@extends('layouts/layoutMaster')

@section('title', 'Tambah Organisasi')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a
                  href="{{ route('organizations.index') }}">Organisasi</a> /</span> Tambah
         </h4>
      </div>

      <div class="row">
         <div class="col-md-8 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Tambah Organisasi</h5>
                  <a href="{{ route('organizations.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  @if ($users->isEmpty())
                     <div class="alert alert-warning d-flex align-items-start" role="alert">
                        <i class="ri-alert-line me-2 ri-22px"></i>
                        <div>
                           Belum ada user dengan role <strong>kelompok</strong>, <strong>cooperative</strong>,
                           <strong>exporter</strong>, atau <strong>prosesor</strong> yang belum terhubung ke organisasi lain.
                           Buat user tersebut terlebih dahulu melalui
                           <a href="{{ route('user.create') }}">Manajemen User</a>.
                        </div>
                     </div>
                  @endif

                  <form action="{{ route('organizations.store') }}" method="POST">
                     @csrf
                     <div class="row">
                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="user_id">User Penghubung <span
                                 class="text-danger">*</span></label>
                           <select class="form-select @error('user_id') is-invalid @enderror" id="user_id"
                              name="user_id" required {{ $users->isEmpty() ? 'disabled' : '' }}>
                              <option value="">Pilih User</option>
                              @foreach ($users as $user)
                                 <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }}) — {{ $user->role->name ?? '-' }}
                                 </option>
                              @endforeach
                           </select>
                           @error('user_id')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                           <div class="form-text">Role user harus sesuai dengan jenis organisasi yang dipilih.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="type">Jenis Organisasi <span
                                 class="text-danger">*</span></label>
                           <select class="form-select @error('type') is-invalid @enderror" id="type" name="type"
                              required>
                              <option value="">Pilih Jenis</option>
                              <option value="kelompok" {{ old('type') == 'kelompok' ? 'selected' : '' }}>Kelompok
                              </option>
                              <option value="cooperative" {{ old('type') == 'cooperative' ? 'selected' : '' }}>Koperasi
                              </option>
                              <option value="exporter" {{ old('type') == 'exporter' ? 'selected' : '' }}>Eksportir
                              </option>
                              <option value="prosesor" {{ old('type') == 'prosesor' ? 'selected' : '' }}>Prosesor
                              </option>
                           </select>
                           @error('type')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                           <select class="form-select @error('status') is-invalid @enderror" id="status" name="status"
                              required>
                              <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif
                              </option>
                              <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Non-Aktif
                              </option>
                           </select>
                           @error('status')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="name">Nama Organisasi <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                              name="name" value="{{ old('name') }}" placeholder="Contoh: Koperasi Kopi Lampung Sejahtera"
                              required>
                           @error('name')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="legal_name">Nama Legal (Opsional)</label>
                           <input type="text" class="form-control @error('legal_name') is-invalid @enderror"
                              id="legal_name" name="legal_name" value="{{ old('legal_name') }}">
                           @error('legal_name')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="npwp">NPWP (Opsional)</label>
                           <input type="text" class="form-control @error('npwp') is-invalid @enderror" id="npwp"
                              name="npwp" value="{{ old('npwp') }}">
                           @error('npwp')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="email">Email (Opsional)</label>
                           <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                              name="email" value="{{ old('email') }}">
                           @error('email')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="phone">Telepon (Opsional)</label>
                           <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                              name="phone" value="{{ old('phone') }}">
                           @error('phone')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="address">Alamat (Opsional)</label>
                           <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                              name="address" rows="3">{{ old('address') }}</textarea>
                           @error('address')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                     </div>

                     <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2" {{ $users->isEmpty() ? 'disabled' : '' }}>
                           Simpan Organisasi
                        </button>
                        <a href="{{ route('organizations.index') }}" class="btn btn-label-secondary">Batal</a>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
