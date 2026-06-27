@extends('admin.layouts.app')
@section('title','Add Module')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.courses.modules.index',$course) }}">Modules</a></li>
<li class="breadcrumb-item active">Add</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<form action="{{ route('admin.courses.modules.store',$course) }}" method="POST">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">New Module — {{ Str::limit($course->title,40) }}</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Module Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Getting Started"></div>
    <div class="mb-3"><label class="form-label fw-medium">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
    <div class="mb-3"><label class="form-label fw-medium">Order</label>
    <input type="number" name="order" class="form-control" value="{{ old('order') }}" placeholder="Auto-assigned"></div>
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Create Module</button>
    <a href="{{ route('admin.courses.modules.index',$course) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
