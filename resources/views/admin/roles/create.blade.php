@extends('admin.layouts.app')
@section('title','Create Role')
@section('content')
<form action="{{ route('admin.roles.store') }}" method="POST">
@csrf
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Create New Role</h5></div>
  <div class="card-body">
    <div class="mb-4"><label class="form-label fw-medium">Role Name</label><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. moderator">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <label class="form-label fw-medium mb-3">Permissions</label>
    @php $grouped = $permissions->groupBy(fn($p) => explode(' ',$p->name)[1] ?? 'other'); @endphp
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
                <input class="form-check-input perm-{{ Str::slug($group) }}" type="checkbox" name="permissions[]" value="{{ $perm->id }}" id="perm_{{ $perm->id }}" {{ in_array($perm->id, old('permissions',[])) ? 'checked' : '' }}>
                <label class="form-check-label small" for="perm_{{ $perm->id }}">{{ $perm->name }}</label>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
  <div class="card-footer border-0 pt-0">
    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i>Create Role</button>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>
function toggleGroup(btn) {
  const card = btn.closest('.card');
  const checks = card.querySelectorAll('input[type="checkbox"]');
  const allChecked = [...checks].every(c=>c.checked);
  checks.forEach(c=>c.checked=!allChecked);
}
</script>
@endpush
