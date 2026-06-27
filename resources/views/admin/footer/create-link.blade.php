@extends('admin.layouts.app')
@section('title','Add Footer Link')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<form action="{{ route('admin.footer-links.store') }}" method="POST">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Add Footer Link</h5></div>
  <div class="card-body">
    <div class="mb-3"><label class="form-label fw-medium">Section</label>
    <select name="footer_section_id" class="form-select select2" required>
      @foreach($sections as $s)<option value="{{ $s->id }}" {{ (request('section')==$s->id||old('footer_section_id')==$s->id)?'selected':'' }}>{{ $s->title }}</option>@endforeach
    </select></div>
    <div class="mb-3"><label class="form-label fw-medium">Label</label><input type="text" name="label" class="form-control" value="{{ old('label') }}" required placeholder="e.g. About Us"></div>
    <div class="mb-3"><label class="form-label fw-medium">URL</label><input type="text" name="url" class="form-control" value="{{ old('url') }}" required placeholder="/about or https://..."></div>
    <div class="mb-3"><label class="form-label fw-medium">Order</label><input type="number" name="order" class="form-control" value="{{ old('order',0) }}"></div>
    <div class="d-flex gap-4">
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="open_new_tab" value="1"><label class="form-check-label">Open in new tab</label></div>
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary">Add Link</button>
    <a href="{{ route('admin.footer-sections.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
</div></div>
@endsection
