@extends('frontend.layouts.app')
@section('title','My Profile')
@section('content')
<div class="page-hero"><div class="container">
  <div class="eyebrow mb-2"><span class="ln"></span>Account</div>
  <h2 class="font-display fw-normal mb-0" style="font-weight:600">My profile</h2>
</div></div>
<div class="container py-5">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card border text-center p-4" style="border-radius:14px;border-color:var(--line)!important">
        <img src="{{ $user->avatar_url }}" class="rounded-circle mx-auto mb-3" width="96" height="96" style="object-fit:cover;border:4px solid var(--paper-dim)">
        <h5 class="fw-bold text-ink mb-1">{{ $user->name }}</h5>
        <p class="text-soft small mb-3">{{ $user->email }}</p>
        @if($user->bio)<p class="text-soft small">{{ $user->bio }}</p>@endif
        <div class="d-flex justify-content-center gap-3 text-soft small">
          <div><div class="fw-bold text-ink fs-5 font-display">{{ $user->enrollments()->count() }}</div>Courses</div>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card border" style="border-radius:14px;border-color:var(--line)!important">
        <div class="card-body p-4">
          <ul class="nav nav-tabs mb-4" id="profileTabs">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#editProfile">Edit Profile</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#changePassword">Change Password</a></li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane fade show active" id="editProfile">
              <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-3">
                  <div class="col-md-6"><label class="form-label fw-medium small text-ink">Full Name</label><input type="text" name="name" class="form-control" value="{{ $user->name }}"></div>
                  <div class="col-md-6"><label class="form-label fw-medium small text-ink">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}"></div>
                  <div class="col-md-6"><label class="form-label fw-medium small text-ink">Phone</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}"></div>
                  <div class="col-12"><label class="form-label fw-medium small text-ink">Bio</label><textarea name="bio" class="form-control" rows="3">{{ $user->bio }}</textarea></div>
                  <div class="col-12"><label class="form-label fw-medium small text-ink">Profile Picture</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
                  <div class="col-12"><button type="submit" class="btn btn-primary px-4">Save Changes</button></div>
                </div>
              </form>
            </div>
            <div class="tab-pane fade" id="changePassword">
              <form action="{{ route('profile.password') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3"><label class="form-label fw-medium small text-ink">Current Password</label><input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">@error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label fw-medium small text-ink">New Password</label><input type="password" name="password" class="form-control"></div>
                <div class="mb-4"><label class="form-label fw-medium small text-ink">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <button type="submit" class="btn btn-primary px-4">Update Password</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
