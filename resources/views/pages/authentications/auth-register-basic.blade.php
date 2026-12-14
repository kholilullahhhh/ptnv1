@php
   $configData = Helper::appClasses();
   $customizerHidden = 'customizer-hide';
   $pageConfigs = ['myLayout' => 'blank'];
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Daftar Akun - ' . get_setting('app_name', config('variables.templateName')))

@section('vendor-style')
   @vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('page-style')
   @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('vendor-script')
   @vite(['resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection

@section('page-script')
   @vite(['resources/assets/js/pages-auth.js'])
   <script>
      document.addEventListener('DOMContentLoaded', function() {
         const roleSelect = document.getElementById('role');
         const panels = document.querySelectorAll('[data-group-panel]');

         if (!roleSelect) {
            return;
         }

         const toggleGroups = function() {
            const activeValue = roleSelect.value;
            const isFarmerType = activeValue === 'ketua_petani' || activeValue === 'petani';

            document.querySelectorAll('[data-group-heading]').forEach(function(element) {
               element.classList.toggle('d-none', !isFarmerType);
            });

            panels.forEach(function(panel) {
               const isActive = panel.dataset.groupPanel === activeValue;
               panel.classList.toggle('d-none', !isActive);

               panel.querySelectorAll('[data-required="1"]').forEach(function(field) {
                  field.required = isActive;
               });
            });
         };

         roleSelect.addEventListener('change', toggleGroups);
         toggleGroups();
      });
   </script>
@endsection

@section('content')
   <div class="position-relative">
      <div class="authentication-wrapper authentication-basic container-p-y p-4 p-sm-0">
         <div class="authentication-inner py-6">

            <!-- Register Card -->
            <div class="card p-md-7 p-1">
               <!-- Logo -->
               <div class="app-brand justify-content-center mt-5">
                  <a href="{{ url('/') }}" class="app-brand-link gap-2">
                     <span class="app-brand-logo demo">
                        @if (get_setting('app_logo'))
                           <img src="{{ asset('storage/' . get_setting('app_logo')) }}" alt="Logo" height="30">
                        @else
                           @include('_partials.macros', ['width' => 25, 'withbg' => 'var(--bs-primary)'])
                        @endif
                     </span>
                     <span
                        class="app-brand-text demo text-heading fw-semibold">{{ get_setting('app_name', config('variables.templateName')) }}</span>
                  </a>
               </div>
               <!-- /Logo -->
               <div class="card-body mt-1">
                  <h4 class="mb-1">Buat akun COFTRACE</h4>
                  <p class="mb-5">Daftar sebagai ketua petani, petani, atau pembeli untuk mulai menggunakan platform.</p>

                  <form id="formAuthentication" class="mb-5" action="{{ route('register') }}" method="POST">
                     @csrf
                     <div class="mb-5">
                        <label for="role" class="form-label">Daftar Sebagai <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                           <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih tipe akun</option>
                           <option value="ketua_petani" {{ old('role') === 'ketua_petani' ? 'selected' : '' }}>Ketua Petani</option>
                           <option value="petani" {{ old('role') === 'petani' ? 'selected' : '' }}>Petani</option>
                           <option value="pembeli" {{ old('role') === 'pembeli' ? 'selected' : '' }}>Pembeli (Member)</option>
                        </select>
                        <div class="form-text">Ketua Petani dan Petani menggunakan akses petani yang sama.</div>
                        @error('role')
                           <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="form-floating form-floating-outline mb-5">
                        <input type="text" class="form-control" id="name" name="name"
                           value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autofocus>
                        <label for="name">Nama Lengkap</label>
                        @error('name')
                           <span class="text-danger small">{{ $message }}</span>
                        @enderror
                     </div>
                     <div class="form-floating form-floating-outline mb-5">
                        <input type="text" class="form-control" id="email" name="email"
                           value="{{ old('email') }}" placeholder="nama@email.com">
                        <label for="email">Email</label>
                        @error('email')
                           <span class="text-danger small">{{ $message }}</span>
                        @enderror
                     </div>
                     <div class="mb-5 form-password-toggle">
                        <div class="input-group input-group-merge">
                           <div class="form-floating form-floating-outline">
                              <input type="password" id="password" class="form-control" name="password"
                                 placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                 aria-describedby="password" />
                              <label for="password">Password</label>
                           </div>
                           <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                        </div>
                        @error('password')
                           <span class="text-danger small">{{ $message }}</span>
                        @enderror
                     </div>

                     <div class="mb-5 form-password-toggle">
                        <div class="input-group input-group-merge">
                           <div class="form-floating form-floating-outline">
                              <input type="password" id="password_confirmation" class="form-control"
                                 name="password_confirmation"
                                 placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                              <label for="password_confirmation">Konfirmasi Password</label>
                           </div>
                           <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line"></i></span>
                        </div>
                     </div>

                     <hr class="my-5" data-group-heading>
                     <h6 class="mb-3 text-muted" data-group-heading>Informasi Kelompok</h6>

                     {{-- Ketua Petani: membuat kelompok baru --}}
                     <div class="d-none" data-group-panel="ketua_petani">
                        <div class="alert alert-info d-flex align-items-start py-2" role="alert">
                           <i class="ri-information-line me-2 ri-20px"></i>
                           <div class="small">Anda akan membuat kelompok petani baru dan tercatat sebagai ketua kelompok.
                           </div>
                        </div>
                        <div class="form-floating form-floating-outline mb-5">
                           <input type="text" class="form-control @error('group_name') is-invalid @enderror"
                              id="group_name" name="group_name" value="{{ old('group_name') }}" data-required="1"
                              placeholder="Contoh: Kelompok Tani Robusta Sejahtera">
                           <label for="group_name">Nama Kelompok <span class="text-danger">*</span></label>
                           @error('group_name')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                        <div class="form-floating form-floating-outline mb-3">
                           <input type="text" class="form-control @error('group_address') is-invalid @enderror"
                              id="group_address" name="group_address" value="{{ old('group_address') }}"
                              placeholder="Desa, kecamatan, kabupaten">
                           <label for="group_address">Alamat Kelompok</label>
                           @error('group_address')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                        <div class="form-floating form-floating-outline mb-5">
                           <input type="text" class="form-control @error('group_phone') is-invalid @enderror"
                              id="group_phone" name="group_phone" value="{{ old('group_phone') }}"
                              placeholder="08xxxxxxxxxx">
                           <label for="group_phone">Telepon Kelompok</label>
                           @error('group_phone')
                              <div class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                     </div>

                     {{-- Petani: memilih kelompok yang sudah ada --}}
                     <div class="d-none" data-group-panel="petani">
                        @if (($groups ?? collect())->isEmpty())
                           <div class="alert alert-warning d-flex align-items-start py-2" role="alert">
                              <i class="ri-alert-line me-2 ri-20px"></i>
                              <div class="small">
                                 Belum ada kelompok petani terdaftar. Daftar sebagai <strong>Ketua Petani</strong> untuk
                                 membuat kelompok baru, atau hubungi admin.
                              </div>
                           </div>
                        @else
                           <div class="mb-5">
                              <label for="farmer_group_id" class="form-label">Kelompok Petani
                                 <span class="text-danger">*</span></label>
                              <select class="form-select @error('farmer_group_id') is-invalid @enderror"
                                 id="farmer_group_id" name="farmer_group_id" data-required="1">
                                 <option value="">Pilih kelompok Anda</option>
                                 @foreach ($groups as $group)
                                    <option value="{{ $group->id }}"
                                       {{ old('farmer_group_id') == $group->id ? 'selected' : '' }}>
                                       {{ $group->name }}{{ $group->locationLabel() !== '-' ? ' — ' . $group->locationLabel() : '' }}
                                       ({{ $group->profiles_count }} anggota)
                                    </option>
                                 @endforeach
                              </select>
                              <div class="form-text">Pilih kelompok yang dipimpin seorang Ketua Petani.</div>
                              @error('farmer_group_id')
                                 <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>
                        @endif
                     </div>

                     <div class="mb-5">
                        <div class="form-check mt-2">
                           <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" {{ old('terms') ? 'checked' : '' }}>
                           <label class="form-check-label" for="terms-conditions">
                              Saya setuju dengan
                              <a href="javascript:void(0);">kebijakan privasi & ketentuan</a>
                           </label>
                        </div>
                        @error('terms')
                           <span class="text-danger small">{{ $message }}</span>
                        @enderror
                     </div>
                     <button class="btn btn-primary d-grid w-100">
                        Daftar
                     </button>
                  </form>

                  <p class="text-center">
                     <span>Sudah memiliki akun?</span>
                     <a href="{{ route('login') }}">
                        <span>Masuk Sekarang</span>
                     </a>
                  </p>
               </div>
            </div>
            <!-- Register Card -->
            <img alt="mask"
               src="{{ asset('assets/img/illustrations/auth-basic-register-mask-' . $configData['style'] . '.png') }}"
               class="authentication-image d-none d-lg-block"
               data-app-light-img="illustrations/auth-basic-register-mask-light.png"
               data-app-dark-img="illustrations/auth-basic-register-mask-dark.png" />
         </div>
      </div>
   </div>
@endsection
