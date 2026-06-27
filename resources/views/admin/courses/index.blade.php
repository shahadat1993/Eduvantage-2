@extends('admin.layouts.app')
@section('title','Courses')
@section('breadcrumb')<li class="breadcrumb-item active">Courses</li>@endsection
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header d-flex align-items-center justify-content-between border-0">
    <h5 class="mb-0">All Courses</h5>
    @can('create courses')<a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm"><i class="bx bx-plus me-1"></i>Add Course</a>@endcan
  </div>
  <div class="card-body pt-0">
    <!-- Filters -->
    <form method="GET" class="row g-2 mb-3">
      <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search courses..."></div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">All Status</option>
          <option value="published" @selected(request('status')=='published')>Published</option>
          <option value="draft" @selected(request('status')=='draft')>Draft</option>
          <option value="archived" @selected(request('status')=='archived')>Archived</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select form-select-sm">
          <option value="">All Categories</option>
          @foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category')==$cat->id)>{{ $cat->name }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="level" class="form-select form-select-sm">
          <option value="">All Levels</option>
          <option value="beginner" @selected(request('level')=='beginner')>Beginner</option>
          <option value="intermediate" @selected(request('level')=='intermediate')>Intermediate</option>
          <option value="advanced" @selected(request('level')=='advanced')>Advanced</option>
        </select>
      </div>
      <div class="col-md-1"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bx bx-search"></i></button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr>
          <th style="width:50px">#</th><th>Course</th><th>Category</th><th>Price</th><th>Level</th><th>Enrolled</th><th>Status</th><th>Actions</th>
        </tr></thead>
        <tbody>
        @forelse($courses as $c)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $c->thumbnail_url }}" class="rounded" width="44" height="44" style="object-fit:cover">
                <div>
                  <div class="fw-medium">{{ Str::limit($c->title,40) }}</div>
                  <small class="text-muted">{{ $c->instructor?->name }}</small>
                </div>
              </div>
            </td>
            <td><span class="badge bg-label-info">{{ $c->category?->name }}</span></td>
            <td>
              @if($c->is_free) <span class="badge bg-success">Free</span>
              @else
                <div class="fw-medium">৳{{ number_format($c->effective_price) }}</div>
                @if($c->discount_price)<small class="text-muted text-decoration-line-through">৳{{ number_format($c->price) }}</small>@endif
              @endif
            </td>
            <td><span class="badge bg-label-secondary text-capitalize">{{ str_replace('_',' ',$c->level) }}</span></td>
            <td><span class="fw-medium">{{ $c->enrollments_count }}</span></td>
            <td>
              <span class="badge {{ $c->status=='published'?'bg-success':($c->status=='draft'?'bg-warning':'bg-secondary') }} text-capitalize">
                {{ $c->status }}
              </span>
              @if($c->is_featured)<span class="badge bg-label-warning ms-1">Featured</span>@endif
            </td>
            <td>
              <div class="d-flex gap-1">
                <a href="{{ route('admin.courses.edit',$c) }}" class="btn btn-sm btn-icon btn-outline-primary" title="Edit"><i class="bx bx-edit"></i></a>
                <a href="{{ route('admin.courses.modules.index',$c) }}" class="btn btn-sm btn-icon btn-outline-info" title="Modules"><i class="bx bx-list-ul"></i></a>
                @can('edit courses')
                <form action="{{ route('admin.courses.toggle-status',$c) }}" method="POST" class="d-inline">@csrf
                  <button class="btn btn-sm btn-icon btn-outline-{{ $c->status=='published'?'warning':'success' }}" title="{{ $c->status=='published'?'Unpublish':'Publish' }}">
                    <i class="bx bx-{{ $c->status=='published'?'hide':'show' }}"></i>
                  </button>
                </form>
                @endcan
                @can('delete courses')
                <form action="{{ route('admin.courses.destroy',$c) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete title="Delete"><i class="bx bx-trash"></i></button>
                </form>
                @endcan
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted py-5"><i class="bx bx-book-open fs-1 d-block mb-2"></i>No courses found</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <small class="text-muted">Showing {{ $courses->firstItem() }}-{{ $courses->lastItem() }} of {{ $courses->total() }}</small>
      {{ $courses->links() }}
    </div>
  </div>
</div>
@endsection
