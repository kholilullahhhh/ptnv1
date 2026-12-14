@php
   $isEdit = isset($group) && $group;
   $action = $isEdit ? route('farmer-groups.update', $group->id) : route('farmer-groups.store');
@endphp

<form action="{{ $action }}" method="POST">
   @csrf
   @if ($isEdit)
      @method('PUT')
   @endif

   <div class="row">
      <div class="col-md-7 mb-3">
         <label class="form-label" for="name">Nama Kelompok <span class="text-danger">*</span></label>
         <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $group->name ?? '') }}" maxlength="150" required
            placeholder="Contoh: Kelompok Tani Robusta Sejahtera">
         @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-5 mb-3">
         <label class="form-label" for="leader_user_id">Ketua Kelompok <span class="text-danger">*</span></label>
         <select class="form-select @error('leader_user_id') is-invalid @enderror" id="leader_user_id"
            name="leader_user_id" required>
            <option value="">Pilih Ketua (role Petani)</option>
            @foreach ($leaders as $leader)
               <option value="{{ $leader->id }}"
                  {{ (int) old('leader_user_id', $group->leader_user_id ?? 0) === (int) $leader->id ? 'selected' : '' }}>
                  {{ $leader->name }} ({{ $leader->email }})
               </option>
            @endforeach
         </select>
         @error('leader_user_id')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
         @if ($leaders->isEmpty())
            <div class="form-text text-danger">
               Belum ada user role Petani yang bisa dipilih. Buat user petani terlebih dahulu melalui
               <a href="{{ route('user.create') }}">Manajemen User</a>.
            </div>
         @else
            <div class="form-text">Ketua otomatis tercatat sebagai anggota kelompok ini. Satu user hanya boleh
               menjadi ketua satu kelompok.</div>
         @endif
      </div>

      <div class="col-md-4 mb-3">
         <label class="form-label" for="village">Desa</label>
         <input type="text" class="form-control @error('village') is-invalid @enderror" id="village" name="village"
            value="{{ old('village', $group->village ?? '') }}" maxlength="100">
         @error('village')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-4 mb-3">
         <label class="form-label" for="district">Kecamatan / Kabupaten</label>
         <input type="text" class="form-control @error('district') is-invalid @enderror" id="district" name="district"
            value="{{ old('district', $group->district ?? '') }}" maxlength="100">
         @error('district')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-4 mb-3">
         <label class="form-label" for="phone">Telepon</label>
         <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
            value="{{ old('phone', $group->phone ?? '') }}" maxlength="30">
         @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-4 mb-3">
         <label class="form-label" for="founded_at">Tanggal Berdiri</label>
         <input type="date" class="form-control @error('founded_at') is-invalid @enderror" id="founded_at"
            name="founded_at" value="{{ old('founded_at', $group?->founded_at?->format('Y-m-d') ?? '') }}">
         @error('founded_at')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-4 mb-3">
         <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
         <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="active" {{ old('status', $group->status ?? 'active') === 'active' ? 'selected' : '' }}>
               Aktif</option>
            <option value="inactive" {{ old('status', $group->status ?? '') === 'inactive' ? 'selected' : '' }}>
               Nonaktif</option>
         </select>
         @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-12 mb-3">
         <label class="form-label" for="address">Alamat Kelompok</label>
         <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
            rows="2">{{ old('address', $group->address ?? '') }}</textarea>
         @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>

      <div class="col-md-12 mb-3">
         <label class="form-label" for="notes">Catatan</label>
         <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes"
            rows="2">{{ old('notes', $group->notes ?? '') }}</textarea>
         @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
         @enderror
      </div>
   </div>

   <div class="d-flex align-items-center gap-2 mt-4">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Perbarui Kelompok' : 'Simpan Kelompok' }}</button>
      <a href="{{ route('farmer-groups.index') }}" class="btn btn-label-secondary">Batal</a>
   </div>
</form>
