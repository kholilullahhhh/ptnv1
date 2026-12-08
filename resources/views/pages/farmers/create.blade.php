@extends('layouts/layoutMaster')

@section('title', 'Tambah Profil Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a href="{{ route('farmers.index') }}">Data Petani</a>
               /</span> Tambah
         </h4>
      </div>

      <div class="row">
         <div class="col-md-8 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Tambah Profil Petani</h5>
                  <a href="{{ route('farmers.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  @if ($users->isEmpty())
                     <div class="alert alert-warning d-flex align-items-start" role="alert">
                        <i class="ri-alert-line me-2 ri-22px"></i>
                        <div>
                           Belum ada user dengan role <strong>farmer</strong> yang belum memiliki profil.
                           Buat user petani terlebih dahulu melalui
                           <a href="{{ route('user.create') }}">Manajemen User</a>.
                        </div>
                     </div>
                  @endif

                  <form action="{{ route('farmers.store') }}" method="POST">
                     @csrf
                     <div class="row">
                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="user_id">User Petani <span class="text-danger">*</span></label>
                           <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id"
                              required {{ $users->isEmpty() ? 'disabled' : '' }}>
                              <option value="">Pilih User Petani</option>
                              @foreach ($users as $user)
                                 <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                 </option>
                              @endforeach
                           </select>
                           @error('user_id')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="farmer_group_id">Kelompok Petani <span class="text-danger">*</span></label>
                           <select class="form-select @error('farmer_group_id') is-invalid @enderror"
                              id="farmer_group_id" name="farmer_group_id" required>
                              <option value="">Pilih Kelompok Petani</option>
                              @foreach ($groups as $group)
                                 <option value="{{ $group->id }}"
                                    {{ old('farmer_group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->name }}{{ $group->locationLabel() !== '-' ? ' — ' . $group->locationLabel() : '' }}
                                    @if ($group->leader)
                                       (Ketua: {{ $group->leader->name }})
                                    @endif
                                 </option>
                              @endforeach
                           </select>
                           @error('farmer_group_id')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                           @if ($groups->isEmpty())
                              <div class="form-text text-danger">
                                 Belum ada kelompok. Buat kelompok terlebih dahulu di menu
                                 <a href="{{ route('farmer-groups.create') }}">Kelompok Petani</a>.
                              </div>
                           @else
                              <div class="form-text">Setiap petani wajib tergabung dalam satu kelompok.</div>
                           @endif
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="nik">NIK <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik"
                              name="nik" value="{{ old('nik') }}" maxlength="20" placeholder="Nomor Induk Kependudukan"
                              required>
                           @error('nik')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="phone">Telepon</label>
                           <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                              name="phone" value="{{ old('phone') }}" maxlength="20">
                           @error('phone')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="birth_date">Tanggal Lahir</label>
                           <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                              id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                           @error('birth_date')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="bank_account">Rekening Bank</label>
                           <input type="text" class="form-control @error('bank_account') is-invalid @enderror"
                              id="bank_account" name="bank_account" value="{{ old('bank_account') }}"
                              placeholder="Nama Bank / Nomor Rekening">
                           @error('bank_account')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="address">Alamat</label>
                           <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                              name="address" rows="3">{{ old('address') }}</textarea>
                           @error('address')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                           <div class="form-text">Profil dianggap lengkap bila kelompok, NIK, tanggal lahir, alamat, dan
                              telepon terisi.</div>
                        </div>
                     </div>

                     <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2" {{ $users->isEmpty() ? 'disabled' : '' }}>
                           Simpan Profil
                        </button>
                        <a href="{{ route('farmers.index') }}" class="btn btn-label-secondary">Batal</a>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
