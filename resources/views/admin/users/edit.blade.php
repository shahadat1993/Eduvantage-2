@extends('admin.layouts.app')
@section('title','Edit User')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-muted">Users</a></li>
  <li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<form action="{{ route('admin.users.update',$user) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card border-0 shadow-sm" style="border-radius:14px">
  <div class="card-header border-0 bg-white p-4">
    <h5 class="fw-bold mb-0">Edit: {{ $user->name }}</h5>
    <small class="text-muted">Member since {{ $user->created_at->format('d M Y') }}</small>
  </div>
  <div class="card-body p-4">
    <div class="text-center mb-4">
      <img id="avatarPreview" src="{{ $user->avatar_url }}" class="rounded-circle mb-2" width="90" height="90" style="object-fit:cover">
      <input type="file" name="avatar" id="avatarInput" class="form-control form-control-sm mx-auto" style="max-width:240px" accept="image/*">
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-medium">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">New Password <small class="text-muted">(leave blank to keep current)</small></label>
        <input type="password" name="password" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Confirm New Password</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone',$user->phone) }}">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-medium">Role</label>
        <select name="role" class="form-select select2" required>
          @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ $user->hasRole($role->name)?'selected':'' }}>{{ ucfirst(str_replace('-',' ',$role->name)) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12">
        <label class="form-label fw-medium">Bio</label>
        <textarea name="bio" class="form-control" rows="3">{{ old('bio',$user->bio) }}</textarea>
      </div>
    </div>
  </div>
  <div class="card-footer border-0 bg-white p-4 pt-0">
    <button type="submit" class="btn btn-primary" style="border-radius:8px"><i class="bx bx-save me-1"></i>Save Changes</button>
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
</script>
@endpush
