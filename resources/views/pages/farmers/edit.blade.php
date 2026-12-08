@extends('layouts/layoutMaster')

@section('title', 'Edit Profil Petani')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="mb-4">
         <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Master Data / <a href="{{ route('farmers.index') }}">Data Petani</a>
               /</span> Edit
         </h4>
      </div>

      <div class="row">
         <div class="col-md-8 mx-auto">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Form Edit Profil Petani</h5>
                  <a href="{{ route('farmers.index') }}" class="btn btn-sm btn-outline-secondary">
                     <i class="ri-arrow-left-line me-1"></i> Kembali
                  </a>
               </div>
               <div class="card-body">
                  <form action="{{ route('farmers.update', $farmer->id) }}" method="POST">
                     @csrf
                     @method('PUT')

                     <div class="mb-3">
                        <label class="form-label">User Petani</label>
                        <input type="text" class="form-control"
                           value="{{ $farmer->user->name ?? '-' }} ({{ $farmer->user->email ?? '-' }})" disabled>
                     </div>

                     <div class="mb-3">
                        <label class="form-label" for="farmer_group_id">Kelompok Petani
                           <span class="text-danger">*</span></label>
                        <select class="form-select @error('farmer_group_id') is-invalid @enderror"
                           id="farmer_group_id" name="farmer_group_id" required>
                           <option value="">Pilih Kelompok Petani</option>
                           @foreach ($groups as $group)
                              <option value="{{ $group->id }}"
                                 {{ old('farmer_group_id', $farmer->farmer_group_id) == $group->id ? 'selected' : '' }}>
                                 {{ $group->name }}{{ $group->locationLabel() !== '-' ? ' — ' . $group->locationLabel() : '' }}
                                 @if ($group->leader)
                                    (Ketua: {{ $group->leader->name }})
                                 @endif
                                 @if ($group->status !== 'active')
                                    — Nonaktif
                                 @endif
                              </option>
                           @endforeach
                        </select>
                        @error('farmer_group_id')
                           <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                           Pindahkan petani ke kelompok lain di sini bila diperlukan.
                           @if ($farmer->group?->leader_user_id === $farmer->user_id)
                              <span class="badge bg-label-primary ms-1">Ketua Kelompok</span>
                           @endif
                        </div>
                     </div>

                     <div class="row">
                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="nik">NIK <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik"
                              name="nik" value="{{ old('nik', $farmer->nik) }}" maxlength="20" required>
                           @error('nik')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="phone">Telepon</label>
                           <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                              name="phone" value="{{ old('phone', $farmer->phone) }}" maxlength="20">
                           @error('phone')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="birth_date">Tanggal Lahir</label>
                           <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                              id="birth_date" name="birth_date"
                              value="{{ old('birth_date', $farmer->birth_date?->format('Y-m-d')) }}">
                           @error('birth_date')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                           <label class="form-label" for="bank_account">Rekening Bank</label>
                           <input type="text" class="form-control @error('bank_account') is-invalid @enderror"
                              id="bank_account" name="bank_account"
                              value="{{ old('bank_account', $farmer->bank_account) }}">
                           @error('bank_account')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label" for="address">Alamat</label>
                           <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                              name="address" rows="3">{{ old('address', $farmer->address) }}</textarea>
                           @error('address')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                     </div>

                     <div class="d-flex align-items-center gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Perbarui Profil</button>
                        <a href="{{ route('farmers.index') }}" class="btn btn-label-secondary">Batal</a>
                        <span class="ms-auto">
                           @if ($farmer->is_complete)
                              <span class="badge bg-label-success">Profil Lengkap</span>
                           @else
                              <span class="badge bg-label-warning">Profil Belum Lengkap</span>
                           @endif
                        </span>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection
