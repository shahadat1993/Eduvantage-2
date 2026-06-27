@extends('admin.layouts.app')
@section('title','Footer Manager')
@section('breadcrumb')<li class="breadcrumb-item active">Footer</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Footer Manager</h4>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.footer-sections.create') }}" class="btn btn-outline-primary btn-sm"><i class="bx bx-plus me-1"></i>New Section</a>
    <a href="{{ route('admin.footer-links.create') }}" class="btn btn-primary btn-sm"><i class="bx bx-link me-1"></i>Add Link</a>
  </div>
</div>
<div class="row g-4">
@foreach($sections as $section)
<div class="col-md-6 col-lg-4">
  <div class="card border-0 shadow-sm h-100">
    <div class="card-header border-0 d-flex align-items-center justify-content-between">
      <h6 class="mb-0 fw-bold">{{ $section->title }}</h6>
      <div class="d-flex gap-1">
        <form action="{{ route('admin.footer-sections.toggle',$section) }}" method="POST">@csrf
          <button class="btn btn-sm py-0 text-{{ $section->is_active?'success':'secondary' }}"><i class="bx bx-{{ $section->is_active?'check':'x' }}"></i></button>
        </form>
        <a href="{{ route('admin.footer-sections.edit',$section) }}" class="btn btn-sm btn-icon btn-outline-primary"><i class="bx bx-edit" style="font-size:14px"></i></a>
        <form action="{{ route('admin.footer-sections.destroy',$section) }}" method="POST">@csrf @method('DELETE')
          <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete><i class="bx bx-trash" style="font-size:14px"></i></button>
        </form>
      </div>
    </div>
    <div class="card-body pt-0">
      @forelse($section->links as $link)
        <div class="d-flex align-items-center justify-content-between py-1 border-bottom">
          <div><a href="{{ $link->url }}" class="text-body small" target="{{ $link->open_new_tab?'_blank':'_self' }}"><i class="bx bx-link-alt me-1 text-muted"></i>{{ $link->label }}</a></div>
          <div class="d-flex gap-1">
            <a href="{{ route('admin.footer-links.edit',$link) }}" class="text-primary" style="font-size:12px"><i class="bx bx-edit"></i></a>
            <form action="{{ route('admin.footer-links.destroy',$link) }}" method="POST" class="d-inline">@csrf @method('DELETE')
              <button type="button" class="text-danger btn btn-sm p-0" style="font-size:12px" data-confirm-delete><i class="bx bx-trash"></i></button>
            </form>
          </div>
        </div>
      @empty
        <p class="text-muted small text-center py-2">No links yet</p>
      @endforelse
      <a href="{{ route('admin.footer-links.create') }}?section={{ $section->id }}" class="btn btn-sm btn-outline-success w-100 mt-2"><i class="bx bx-plus me-1"></i>Add Link</a>
    </div>
  </div>
</div>
@endforeach
</div>
@endsection
