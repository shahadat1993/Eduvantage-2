@extends('admin.layouts.app')
@section('title','Edit Category')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Categories</a></li><li class="breadcrumb-item active">Edit</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<form action="{{ route('admin.categories.update',$category) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Edit: {{ $category->name }}</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Name</label><input type="text" name="name" class="form-control" value="{{ old('name',$category->name) }}" required></div>
    <div class="mb-3"><label class="form-label fw-medium">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description',$category->description) }}</textarea></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label fw-medium">Icon Class</label><input type="text" name="icon" class="form-control" value="{{ old('icon',$category->icon) }}"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Color</label><input type="color" name="color" class="form-control form-control-color w-100" value="{{ old('color',$category->color) }}"></div>
    </div>
    <div class="mb-3"><label class="form-label fw-medium">Parent Category</label>
    <select name="parent_id" class="form-select select2"><option value="">None</option>
    @foreach($parents as $p)<option value="{{ $p->id }}" {{ $category->parent_id==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach
    </select></div>
    <div class="mb-3"><label class="form-label fw-medium">Image</label>
    @if($category->image)<img src="{{ asset('uploads/categories/'.$category->image) }}" class="img-thumbnail mb-2" style="max-height:80px">@endif
    <input type="file" name="image" class="form-control" accept="image/*"></div>
    <div class="d-flex gap-4">
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $category->is_active?'checked':'' }}><label class="form-check-label">Active</label></div>
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $category->is_featured?'checked':'' }}><label class="form-check-label">Featured</label></div>
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Save</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
