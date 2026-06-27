@extends('admin.layouts.app')
@section('title','Edit Course')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Courses</a></li>
<li class="breadcrumb-item active">Edit: {{ Str::limit($course->title,30) }}</li>
@endsection
@section('content')
<ul class="nav nav-tabs mb-4" id="courseTab">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#details"><i class="bx bx-edit me-1"></i>Details</a></li>
  <li class="nav-item"><a class="nav-link" href="{{ route('admin.courses.modules.index',$course) }}"><i class="bx bx-list-ul me-1"></i>Modules ({{ $course->modules->count() }})</a></li>
  <li class="nav-item"><span class="nav-link text-muted"><i class="bx bx-user-check me-1"></i>{{ $course->enrollments_count ?? 0 }} Enrolled</span></li>
</ul>
<form action="{{ route('admin.courses.update',$course) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-4">
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Course Details</h5></div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title',$course->title) }}" required>
          @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Short Description</label>
          <textarea name="short_description" class="form-control" rows="2">{{ old('short_description',$course->short_description) }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Full Description</label>
          <textarea name="description" class="form-control" rows="6">{{ old('description',$course->description) }}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Preview Video URL</label>
          <input type="text" name="preview_video" class="form-control" value="{{ old('preview_video',$course->preview_video) }}">
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">Tags</label>
          <input type="text" name="tags" class="form-control" value="{{ old('tags', is_array($course->tags) ? implode(', ',$course->tags) : $course->tags) }}">
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Requirements & Outcomes</h5></div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label fw-medium">Requirements</label>
          <div id="requirementsList">
            @foreach(old('requirements',$course->requirements??[]) as $req)
            <div class="input-group mb-2">
              <input type="text" name="requirements[]" class="form-control" value="{{ $req }}">
              <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bx bx-minus"></i></button>
            </div>
            @endforeach
            <button type="button" class="btn btn-sm btn-outline-success" onclick="addItem('requirementsList','requirements[]','Add requirement')"><i class="bx bx-plus me-1"></i>Add</button>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-medium">What Students Will Learn</label>
          <div id="outcomesList">
            @foreach(old('what_you_learn',$course->what_you_learn??[]) as $o)
            <div class="input-group mb-2">
              <input type="text" name="what_you_learn[]" class="form-control" value="{{ $o }}">
              <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bx bx-minus"></i></button>
            </div>
            @endforeach
            <button type="button" class="btn btn-sm btn-outline-success" onclick="addItem('outcomesList','what_you_learn[]','Add outcome')"><i class="bx bx-plus me-1"></i>Add</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Thumbnail</h5></div>
      <div class="card-body text-center">
        <img id="thumbnailPreview" src="{{ $course->thumbnail_url }}" class="img-fluid rounded mb-2" style="max-height:130px">
        <input type="file" name="thumbnail" class="form-control form-control-sm" accept="image/*" onchange="previewThumb(this)">
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Pricing</h5></div>
      <div class="card-body">
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" name="is_free" id="isFree" value="1" {{ $course->is_free ? 'checked':'' }}>
          <label class="form-check-label" for="isFree">Free Course</label>
        </div>
        <div id="priceFields" style="{{ $course->is_free ? 'display:none' : '' }}">
          <div class="mb-2"><label class="form-label small fw-medium">Regular Price (৳)</label>
          <input type="number" name="price" class="form-control form-control-sm" value="{{ $course->price }}" min="0" step="0.01"></div>
          <div><label class="form-label small fw-medium">Discount Price (৳)</label>
          <input type="number" name="discount_price" class="form-control form-control-sm" value="{{ $course->discount_price }}" min="0" step="0.01"></div>
        </div>
      </div>
    </div>
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header border-0"><h5 class="mb-0">Settings</h5></div>
      <div class="card-body">
        <div class="mb-2"><label class="form-label small fw-medium">Category</label>
        <select name="category_id" class="form-select form-select-sm select2" required>
          @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ $course->category_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach
        </select></div>
        <div class="mb-2"><label class="form-label small fw-medium">Instructor</label>
        <select name="instructor_id" class="form-select form-select-sm select2" required>
          @foreach($instructors as $i)<option value="{{ $i->id }}" {{ $course->instructor_id==$i->id?'selected':'' }}>{{ $i->name }}</option>@endforeach
        </select></div>
        <div class="mb-2"><label class="form-label small fw-medium">Level</label>
        <select name="level" class="form-select form-select-sm">
          @foreach(['beginner','intermediate','advanced','all_levels'] as $lvl)
            <option value="{{ $lvl }}" {{ $course->level==$lvl?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$lvl)) }}</option>
          @endforeach
        </select></div>
        <div class="mb-2"><label class="form-label small fw-medium">Language</label>
        <input type="text" name="language" class="form-control form-control-sm" value="{{ $course->language }}"></div>
        <div class="mb-2"><label class="form-label small fw-medium">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="draft" {{ $course->status=='draft'?'selected':'' }}>Draft</option>
          <option value="published" {{ $course->status=='published'?'selected':'' }}>Published</option>
          <option value="archived" {{ $course->status=='archived'?'selected':'' }}>Archived</option>
        </select></div>
        <div class="form-check form-switch mb-1">
          <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ $course->is_featured?'checked':'' }}>
          <label class="form-check-label small">Featured</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="certificate" value="1" {{ $course->certificate?'checked':'' }}>
          <label class="form-check-label small">Certificate</label>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 mb-2"><i class="bx bx-save me-1"></i>Save Changes</button>
    <a href="{{ route('admin.courses.modules.index',$course) }}" class="btn btn-outline-info w-100"><i class="bx bx-list-ul me-1"></i>Manage Modules</a>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>
function previewThumb(input){ const r=new FileReader(); r.onload=e=>document.getElementById('thumbnailPreview').src=e.target.result; r.readAsDataURL(input.files[0]); }
document.getElementById('isFree').addEventListener('change',function(){ document.getElementById('priceFields').style.display=this.checked?'none':'block'; });
function addItem(cid,name,ph){ const d=document.createElement('div'); d.className='input-group mb-2'; d.innerHTML=`<input type="text" name="${name}" class="form-control" placeholder="${ph}"><button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()"><i class="bx bx-minus"></i></button>`; const btn=document.querySelector('#'+cid+' button.btn-outline-success'); if(btn) document.getElementById(cid).insertBefore(d,btn); else document.getElementById(cid).appendChild(d); }
</script>
@endpush
