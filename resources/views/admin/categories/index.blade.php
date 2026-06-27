@extends('admin.layouts.app')
@section('title','Categories')
@section('breadcrumb')<li class="breadcrumb-item active">Categories</li>@endsection
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header d-flex align-items-center justify-content-between border-0">
    <h5 class="mb-0">Categories</h5>
    @can('create categories')<a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm"><i class="bx bx-plus me-1"></i>Add Category</a>@endcan
  </div>
  <div class="card-body pt-0">
    <form method="GET" class="d-flex gap-2 mb-3">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search..." style="max-width:240px">
      <button class="btn btn-sm btn-primary"><i class="bx bx-search"></i></button>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>#</th><th>Category</th><th>Courses</th><th>Status</th><th>Featured</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($categories as $cat)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="avatar avatar-sm"><span class="avatar-initial rounded" style="background:{{ $cat->color }}20;color:{{ $cat->color }}"><i class="{{ $cat->icon ?? 'bx bx-category' }} fs-5"></i></span></div>
                <div><div class="fw-medium">{{ $cat->name }}</div><small class="text-muted">{{ $cat->slug }}</small></div>
              </div>
            </td>
            <td><span class="badge bg-label-primary">{{ $cat->courses_count }}</span></td>
            <td>
              <form action="{{ route('admin.categories.toggle',$cat) }}" method="POST" class="d-inline">@csrf
                <button class="btn btn-sm btn-{{ $cat->is_active?'success':'secondary' }}" style="min-width:70px">{{ $cat->is_active?'Active':'Inactive' }}</button>
              </form>
            </td>
            <td>@if($cat->is_featured)<span class="badge bg-warning">Featured</span>@else<span class="badge bg-secondary">No</span>@endif</td>
            <td>
              <div class="d-flex gap-1">
                <a href="{{ route('admin.categories.edit',$cat) }}" class="btn btn-sm btn-icon btn-outline-primary"><i class="bx bx-edit"></i></a>
                <form action="{{ route('admin.categories.destroy',$cat) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete><i class="bx bx-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-5">No categories yet</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $categories->links() }}
  </div>
</div>
@endsection
