@extends('admin.layouts.app')
@section('title','Create User')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
  <li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="card border-0 shadow-sm" style="border-radius:14px">
  <div class="card-header border-0 bg-white p-4"><h5 class="fw-bold mb-0">Create New User</h5></div>
  <div class="card-body p-4">
    <div class="text-center mb-4">
      <img id="avatarPreview" src="https://ui-avatars.com/api/?name=New+User&size=90&color=696cff&background=e7e7ff" class="rounded-circle mb-2" width="90" height="90" style="object-fit:cover">
      <input type="file" name="avatar" id="avatarInput" class="form-control form-control-sm mx-auto" style="max-width:240px" accept="image/*">
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="nameInput" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Password <span class="text-danger">*</span></label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Confirm Password <span class="text-danger">*</span></label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select select2 @error('role') is-invalid @enderror" required>
          <option value="">Select Role</option>
          @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ old('role')==$role->name?'selected':'' }}>{{ ucfirst(str_replace('-',' ',$role->name)) }}</option>
          @endforeach
        </select>
        @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>
      <div class="col-12">
        <label class="form-label fw-medium">Bio</label>
        <textarea name="bio" class="form-control" rows="3">{{ old('bio') }}</textarea>
      </div>
    </div>
  </div>
  <div class="card-footer border-0 bg-white p-4 pt-0">
    <button type="submit" class="btn btn-primary" style="border-radius:8px"><i class="bx bx-save me-1"></i>Create User</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-2" style="border-radius:8px">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
@push('scripts')
<script>
document.getElementById('avatarInput').addEventListener('change', function() {
  const file = this.files[0]; if (!file) return;
  const reader = new FileReader();
  reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
  reader.readAsDataURL(file);
});
document.getElementById('nameInput').addEventListener('input', function() {
  if (!this.value) return;
  const img = document.getElementById('avatarPreview');
  if (img.src.includes('ui-avatars')) {
    img.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(this.value) + '&size=90&color=696cff&background=e7e7ff';
  }
});
</script>
@endpush
