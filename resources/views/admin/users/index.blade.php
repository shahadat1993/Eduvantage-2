@extends('admin.layouts.app')
@section('title','Users')
@section('breadcrumb')<li class="breadcrumb-item active">Users</li>@endsection
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center border-0">
    <h5 class="mb-0">Users</h5>
    @can('create users')<a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bx bx-user-plus me-1"></i>Add User</a>@endcan
  </div>
  <div class="card-body pt-0">
    <form method="GET" class="row g-2 mb-3">
      <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name/email..."></div>
      <div class="col-md-2"><select name="role" class="form-select form-select-sm"><option value="">All Roles</option>@foreach($roles as $role)<option value="{{ $role->name }}" @selected(request('role')==$role->name)>{{ ucfirst($role->name) }}</option>@endforeach</select></div>
      <div class="col-md-2"><select name="status" class="form-select form-select-sm"><option value="">All Status</option><option value="1" @selected(request('status')=='1')>Active</option><option value="0" @selected(request('status')=='0')>Inactive</option></select></div>
      <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>#</th><th>User</th><th>Role</th><th>Enrolled</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($users as $user)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $user->avatar_url }}" class="rounded-circle" width="36" height="36" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=36&color=696cff&background=e7e7ff'">
                <div><div class="fw-medium">{{ $user->name }}</div><small class="text-muted">{{ $user->email }}</small></div>
              </div>
            </td>
            <td>@foreach($user->roles as $r)<span class="badge bg-label-primary me-1">{{ $r->name }}</span>@endforeach</td>
            <td>{{ $user->enrollments_count ?? 0 }}</td>
            <td>
              <form action="{{ route('admin.users.toggle-status',$user) }}" method="POST" class="d-inline">@csrf
                <button class="btn btn-sm btn-{{ $user->is_active?'success':'danger' }}" style="min-width:70px">{{ $user->is_active?'Active':'Blocked' }}</button>
              </form>
            </td>
            <td><small>{{ $user->created_at->format('d M Y') }}</small></td>
            <td>
              <div class="d-flex gap-1">
                <a href="{{ route('admin.users.edit',$user) }}" class="btn btn-sm btn-icon btn-outline-primary"><i class="bx bx-edit"></i></a>
                @if($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy',$user) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                  <button type="button" class="btn btn-sm btn-icon btn-outline-danger" data-confirm-delete><i class="bx bx-trash"></i></button>
                </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-5 text-muted">No users found</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
      <small class="text-muted">Total: {{ $users->total() }} users</small>
      {{ $users->links() }}
    </div>
  </div>
</div>
@endsection
