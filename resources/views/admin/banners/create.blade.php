@extends('admin.layouts.app')
@section('title','Create Banner')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.banners.index') }}">Banners</a></li><li class="breadcrumb-item active">Create</li>@endsection
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
<form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">New Banner</h5></div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label fw-medium">Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required></div>
      <div class="col-md-6"><label class="form-label fw-medium">Subtitle</label><input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}"></div>
      <div class="col-12"><label class="form-label fw-medium">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea></div>
      <div class="col-md-6"><label class="form-label fw-medium">Button Text</label><input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" placeholder="Get Started"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Button Link</label><input type="text" name="button_link" class="form-control" value="{{ old('button_link') }}" placeholder="/courses"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Button Color</label><input type="color" name="button_color" class="form-control form-control-color w-100" value="{{ old('button_color','#696cff') }}"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Background Color</label><input type="color" name="background_color" class="form-control form-control-color w-100" value="{{ old('background_color','#f5f4ff') }}"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Text Color</label><input type="color" name="text_color" class="form-control form-control-color w-100" value="{{ old('text_color','#2b2d42') }}"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Banner Type <span class="text-danger">*</span></label>
        <select name="type" class="form-select" required>
          <option value="hero">Hero Banner (Main)</option>
          <option value="side">Side Banner</option>
          <option value="promo_1">Promo Banner 1</option>
          <option value="promo_2">Promo Banner 2</option>
        </select>
      </div>
      <div class="col-md-6"><label class="form-label fw-medium">Order</label><input type="number" name="order" class="form-control" value="{{ old('order',1) }}"></div>
      <div class="col-12"><label class="form-label fw-medium">Banner Image</label><input type="file" name="image" class="form-control" accept="image/*" onchange="previewImg(this,'imgPreview')">
        <img id="imgPreview" src="" class="img-fluid rounded mt-2 d-none" style="max-height:150px"></div>
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div></div>
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Create Banner</button>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
@push('scripts')
<script>function previewImg(i,pid){const r=new FileReader();r.onload=e=>{const p=document.getElementById(pid);p.src=e.target.result;p.classList.remove('d-none');};r.readAsDataURL(i.files[0]);}</script>
@endpush
