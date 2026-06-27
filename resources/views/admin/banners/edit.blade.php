@extends('admin.layouts.app')
@section('title','Edit Banner')
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
<form action="{{ route('admin.banners.update',$banner) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Edit Banner</h5></div>
  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label fw-medium">Title</label><input type="text" name="title" class="form-control" value="{{ old('title',$banner->title) }}" required></div>
      <div class="col-md-6"><label class="form-label fw-medium">Subtitle</label><input type="text" name="subtitle" class="form-control" value="{{ old('subtitle',$banner->subtitle) }}"></div>
      <div class="col-12"><label class="form-label fw-medium">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description',$banner->description) }}</textarea></div>
      <div class="col-md-6"><label class="form-label fw-medium">Button Text</label><input type="text" name="button_text" class="form-control" value="{{ old('button_text',$banner->button_text) }}"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Button Link</label><input type="text" name="button_link" class="form-control" value="{{ old('button_link',$banner->button_link) }}"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Button Color</label><input type="color" name="button_color" class="form-control form-control-color w-100" value="{{ old('button_color',$banner->button_color) }}"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Background Color</label><input type="color" name="background_color" class="form-control form-control-color w-100" value="{{ old('background_color',$banner->background_color) }}"></div>
      <div class="col-md-4"><label class="form-label fw-medium">Text Color</label><input type="color" name="text_color" class="form-control form-control-color w-100" value="{{ old('text_color',$banner->text_color) }}"></div>
      <div class="col-md-6"><label class="form-label fw-medium">Banner Type</label>
        <select name="type" class="form-select">
          @foreach(['hero'=>'Hero','side'=>'Side','promo_1'=>'Promo 1','promo_2'=>'Promo 2'] as $v=>$l)
            <option value="{{ $v }}" {{ $banner->type==$v?'selected':'' }}>{{ $l }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6"><label class="form-label fw-medium">Order</label><input type="number" name="order" class="form-control" value="{{ old('order',$banner->order) }}"></div>
      <div class="col-12">
        @if($banner->image)<img src="{{ $banner->image_url }}" class="img-thumbnail mb-2" style="max-height:100px">@endif
        <label class="form-label fw-medium">Replace Image</label><input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $banner->is_active?'checked':'' }}><label class="form-check-label">Active</label></div></div>
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Save</button>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
