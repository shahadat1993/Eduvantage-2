@extends('admin.layouts.app')
@section('title','Enrollments')
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0">
    <form method="GET" class="d-flex gap-2 flex-wrap">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search student..." style="max-width:220px">
      <select name="status" class="form-select form-select-sm" style="width:auto"><option value="">All</option><option value="active" @selected(request('status')=='active')>Active</option><option value="expired" @selected(request('status')=='expired')>Expired</option></select>
      <button class="btn btn-primary btn-sm">Filter</button>
    </form>
  </div>
  <div class="card-body pt-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Progress</th><th>Amount Paid</th><th>Status</th><th>Enrolled</th></tr></thead>
        <tbody>
        @forelse($enrollments as $e)
          <tr>
            <td><div class="fw-medium small">{{ $e->user?->name }}</div><div class="text-muted" style="font-size:11px">{{ $e->user?->email }}</div></td>
            <td><small>{{ Str::limit($e->course?->title,35) }}</small></td>
            <td><div class="d-flex align-items-center gap-2"><div class="progress flex-grow-1" style="height:6px;min-width:80px"><div class="progress-bar bg-primary" style="width:{{ $e->progress_percent }}%"></div></div><small class="text-muted">{{ $e->progress_percent }}%</small></div></td>
            <td>৳{{ number_format($e->amount_paid) }}</td>
            <td><span class="badge bg-{{ $e->status=='active'?'success':'secondary' }} text-capitalize">{{ $e->status }}</span></td>
            <td><small>{{ $e->enrolled_at?->format('d M Y') }}</small></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-5 text-muted">No enrollments found</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $enrollments->links() }}
  </div>
</div>
@endsection
