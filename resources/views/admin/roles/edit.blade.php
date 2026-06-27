@extends('admin.layouts.app')
@section('title','Edit Role')
@section('content')
<form action="{{ route('admin.roles.update',$role) }}" method="POST">
@csrf @method('PUT')
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Edit Role: {{ $role->name }}</h5></div>
  <div class="card-body">
    <div class="mb-4"><label class="form-label fw-medium">Role Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name',$role->name) }}" required {{ in_array($role->name,['super-admin','admin'])?'readonly':'' }}></div>
    <label class="form-label fw-medium mb-3">Permissions</label>
    @php $rolePermIds = $role->permissions->pluck('id')->toArray(); $grouped = $permissions->groupBy(fn($p) => explode(' ',$p->name)[1] ?? 'other'); @endphp
    <div class="row g-3">
      @foreach($grouped as $group => $perms)
        <div class="col-md-4">
          <div class="card border p-3" style="border-radius:10px">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="fw-semibold text-capitalize small">{{ $group }}</span>
              <button type="button" class="btn btn-xs btn-link p-0 text-primary small" onclick="toggleGroup(this)">All</button>
            </div>
            @foreach($perms as $perm)
              <div class="form-check py-1">
                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm->id }}" id="p{{ $perm->id }}" {{ in_array($perm->id,$rolePermIds)?'checked':'' }}>
                <label class="form-check-label small" for="p{{ $perm->id }}">{{ $perm->name }}</label>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Save</button>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>function toggleGroup(btn){const c=btn.closest('.card').querySelectorAll('input[type="checkbox"]');const a=[...c].every(x=>x.checked);c.forEach(x=>x.checked=!a);}</script>
@endpush
