@extends('admin.layouts.app')
@section('title','Create Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">New Category</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Name <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
    <div class="mb-3"><label class="form-label fw-medium">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label fw-medium">Icon Class (Boxicons)</label>
      <input type="text" name="icon" class="form-control" value="{{ old('icon','bx bx-category') }}" placeholder="bx bx-code-alt"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Color</label>
      <input type="color" name="color" class="form-control form-control-color w-100" value="{{ old('color','#696cff') }}"></div>
    </div>
    <div class="mb-3"><label class="form-label fw-medium">Parent Category</label>
    <select name="parent_id" class="form-select select2"><option value="">None (Top Level)</option>
    @foreach($parents as $p)<option value="{{ $p->id }}" {{ old('parent_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach
    </select></div>
    <div class="mb-3"><label class="form-label fw-medium">Image</label>
    <input type="file" name="image" class="form-control" accept="image/*"></div>
    <div class="d-flex gap-4">
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_featured" value="1"><label class="form-check-label">Featured</label></div>
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Create Category</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
