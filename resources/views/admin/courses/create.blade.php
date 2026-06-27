@extends('admin.layouts.app')
@section('title','Create Course')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-4">
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Course Details</h5></div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Complete Laravel 11 Course" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Slug</label>
          <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="auto-generated from title">
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Short Description</label>
          <textarea name="short_description" class="form-control" rows="2" maxlength="500" placeholder="Brief course overview...">{{ old('short_description') }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Full Description</label>
          <textarea name="description" id="courseDescription" class="form-control" rows="6">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Preview Video URL</label>
          <input type="text" name="preview_video" class="form-control" value="{{ old('preview_video') }}" placeholder="YouTube or Vimeo URL">
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Tags</label>
          <input type="text" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="laravel, php, backend (comma separated)">
        </div>
      </div>
    </div>
    <!-- Requirements & Learning Outcomes -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Requirements & Outcomes</h5></div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-medium">Requirements</label>
          <div id="requirementsList">
            <div class="input-group mb-2">
              <input type="text" name="requirements[]" class="form-control" placeholder="e.g. Basic PHP knowledge">
              <button type="button" class="btn btn-outline-success" onclick="addItem('requirementsList','requirements[]','Add requirement')"><i class="bx bx-plus"></i></button>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">What Students Will Learn</label>
          <div id="outcomesList">
            <div class="input-group mb-2">
              <input type="text" name="what_you_learn[]" class="form-control" placeholder="e.g. Build full-stack web apps">
              <button type="button" class="btn btn-outline-success" onclick="addItem('outcomesList','what_you_learn[]','Add learning outcome')"><i class="bx bx-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <!-- Thumbnail -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Thumbnail</h5></div>
      <div class="card-body text-center">
        <div class="border rounded-2 p-3 mb-3 bg-light" id="thumbnailPreviewBox" style="min-height:140px;display:flex;align-items:center;justify-content:center;">
          <img id="thumbnailPreview" src="" class="img-fluid rounded d-none" style="max-height:130px">
          <div id="thumbnailPlaceholder"><i class="bx bx-image-alt fs-1 text-muted"></i><p class="text-muted small mt-1">Preview here</p></div>
        </div>
        <input type="file" name="thumbnail" id="thumbnail" class="form-control form-control-sm" accept="image/*">
      </div>
    </div>
    <!-- Pricing -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Pricing</h5></div>
      <div class="card-body">
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" name="is_free" id="isFree" value="1" {{ old('is_free') ? 'checked' : '' }}>
          <label class="form-check-label" for="isFree">Free Course</label>
        </div>
        <div id="priceFields">
          <div class="mb-3">
            <label class="form-label fw-medium">Regular Price (৳) <span class="text-danger">*</span></label>
            <input type="number" name="price" class="form-control" value="{{ old('price',0) }}" min="0" step="0.01">
          </div>
          <div class="mb-3">
            <label class="form-label fw-medium">Discount Price (৳)</label>
            <input type="number" name="discount_price" class="form-control" value="{{ old('discount_price') }}" min="0" step="0.01">
          </div>
        </div>
      </div>
    </div>
    <!-- Settings -->
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Settings</h5></div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-medium">Category <span class="text-danger">*</span></label>
          <select name="category_id" class="form-select select2" required>
            <option value="">Select Category</option>
            @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Instructor <span class="text-danger">*</span></label>
          <select name="instructor_id" class="form-select select2" required>
            <option value="">Select Instructor</option>
            @foreach($instructors as $i)<option value="{{ $i->id }}" {{ old('instructor_id')==$i->id?'selected':'' }}>{{ $i->name }}</option>@endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Level</label>
          <select name="level" class="form-select">
            @foreach(['beginner','intermediate','advanced','all_levels'] as $lvl)
              <option value="{{ $lvl }}" {{ old('level',$lvl=='all_levels'?'all_levels':'') == $lvl ? 'selected':'' }}>{{ ucfirst(str_replace('_',' ',$lvl)) }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Language</label>
          <input type="text" name="language" class="form-control" value="{{ old('language','Bengali') }}">
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Status</label>
          <select name="status" class="form-select">
            <option value="draft" {{ old('status','draft')=='draft'?'selected':'' }}>Draft</option>
            <option value="published" {{ old('status')=='published'?'selected':'' }}>Published</option>
          </select>
        </div>
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" value="1" {{ old('is_featured') ? 'checked':'' }}>
          <label class="form-check-label" for="isFeatured">Featured Course</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="certificate" id="certificate" value="1" {{ old('certificate') ? 'checked':'' }}>
          <label class="form-check-label" for="certificate">Certificate on completion</label>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100"><i class="bx bx-save me-1"></i>Create Course</button>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>
// Thumbnail preview
document.getElementById('thumbnail').addEventListener('change',function(){
  const file=this.files[0]; if(!file) return;
  const reader=new FileReader();
  reader.onload=e=>{ document.getElementById('thumbnailPreview').src=e.target.result; document.getElementById('thumbnailPreview').classList.remove('d-none'); document.getElementById('thumbnailPlaceholder').classList.add('d-none'); };
  reader.readAsDataURL(file);
});
// Free toggle
document.getElementById('isFree').addEventListener('change',function(){
  document.getElementById('priceFields').style.display=this.checked?'none':'block';
});
// Dynamic list items
function addItem(containerId, name, placeholder) {
  const div=document.createElement('div'); div.className='input-group mb-2';
  div.innerHTML=`<input type="text" name="${name}" class="form-control" placeholder="${placeholder}"><button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bx bx-minus"></i></button>`;
  document.getElementById(containerId).appendChild(div);
}
</script>
@endpush
