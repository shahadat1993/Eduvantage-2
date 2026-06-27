@extends('admin.layouts.app')
@section('title','Roles')
@section('content')
<div class="card border-0 shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center border-0">
    <h5 class="mb-0">Roles & Permissions</h5>
    @can('create roles')<a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm"><i class="bx bx-plus me-1"></i>Add Role</a>@endcan
  </div>
  <div class="card-body pt-0">
    <div class="row g-3">
      @forelse($roles as $role)
        <div class="col-md-6 col-lg-4">
          <div class="card border h-100" style="border-radius:12px">
            <div class="card-body p-4">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                  <div class="avatar avatar-sm"><span class="avatar-initial rounded" style="background:#696cff20;color:#696cff"><i class="bx bx-shield-alt-2"></i></span></div>
                  <span class="fw-bold text-capitalize">{{ $role->name }}</span>
                </div>
                <span class="badge bg-label-primary">{{ $role->users_count ?? 0 }} users</span>
              </div>
              <div class="mb-3">
                <small class="text-muted fw-medium d-block mb-2">Permissions ({{ $role->permissions->count() }})</small>
                <div style="max-height:80px;overflow:hidden">
                  @foreach($role->permissions->take(6) as $perm)
                    <span class="badge bg-light text-muted me-1 mb-1" style="font-size:.7rem">{{ $perm->name }}</span>
                  @endforeach
                  @if($role->permissions->count() > 6)<span class="text-muted" style="font-size:.78rem">+{{ $role->permissions->count()-6 }} more</span>@endif
                </div>
              </div>
              <div class="d-flex gap-2">
                @can('edit roles')<a href="{{ route('admin.roles.edit',$role) }}" class="btn btn-sm btn-outline-primary flex-grow-1">Edit</a>@endcan
                @can('delete roles')
                  @if(!in_array($role->name,['super-admin','admin']))
                    <form action="{{ route('admin.roles.destroy',$role) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                      <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete><i class="bx bx-trash"></i></button>
                    </form>
                  @endif
                @endcan
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5 text-muted">No roles found</div>
      @endforelse
    </div>
  </div>
</div>
@endsection
