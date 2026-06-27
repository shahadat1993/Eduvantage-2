@extends('admin.layouts.app')
@section('title','New Footer Section')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<form action="{{ route('admin.footer-sections.store') }}" method="POST">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">New Footer Section</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Section Title</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Quick Links"></div>
    <div class="mb-3"><label class="form-label fw-medium">Order</label><input type="number" name="order" class="form-control" value="{{ old('order',0) }}"></div>
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary">Create Section</button>
    <a href="{{ route('admin.footer-sections.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
