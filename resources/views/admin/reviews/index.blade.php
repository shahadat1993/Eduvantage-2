@extends('admin.layouts.app')
@section('title','Reviews')
@section('breadcrumb')<li class="breadcrumb-item active">Reviews</li>@endsection
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Reviews</h5>
    <form method="GET" class="d-flex gap-2">
      <select name="status" class="form-select form-select-sm"><option value="">All</option><option value="approved" @selected(request('status')=='approved')>Approved</option><option value="pending" @selected(request('status')=='pending')>Pending</option></select>
      <button class="btn btn-sm btn-primary">Filter</button>
    </form>
  </div>
  <div class="card-body pt-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Rating</th><th>Comment</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($reviews as $review)
          <tr>
            <td><div class="fw-medium">{{ $review->user?->name }}</div></td>
            <td><small>{{ Str::limit($review->course?->title,40) }}</small></td>
            <td><div class="text-warning">@for($i=1;$i<=5;$i++)<i class="bx bx{{ $i<=$review->rating?'s':'' }}-star"></i>@endfor</div></td>
            <td><small>{{ Str::limit($review->comment,60) }}</small></td>
            <td><span class="badge bg-{{ $review->is_approved?'success':'warning' }}">{{ $review->is_approved?'Approved':'Pending' }}</span></td>
            <td>
              <div class="d-flex gap-1">
                <form action="{{ route('admin.reviews.approve',$review) }}" method="POST" class="d-inline">@csrf
                  <button class="btn btn-sm btn-{{ $review->is_approved?'warning':'success' }}">{{ $review->is_approved?'Reject':'Approve' }}</button>
                </form>
                <form action="{{ route('admin.reviews.destroy',$review) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete><i class="bx bx-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-5 text-muted">No reviews yet</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $reviews->links() }}
  </div>
</div>
@endsection
