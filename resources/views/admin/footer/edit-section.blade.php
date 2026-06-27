@extends('admin.layouts.app')
@section('title','Edit Section')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<form action="{{ route('admin.footer-sections.update',$section) }}" method="POST">
@csrf @method('PUT')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Edit Section</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Title</label><input type="text" name="title" class="form-control" value="{{ old('title',$section->title) }}" required></div>
    <div class="mb-3"><label class="form-label fw-medium">Order</label><input type="number" name="order" class="form-control" value="{{ old('order',$section->order) }}"></div>
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $section->is_active?'checked':'' }}><label class="form-check-label">Active</label></div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('admin.footer-sections.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
