<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
      <i class="bx bx-menu bx-sm"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">
    <!-- Search -->
    <div class="navbar-nav align-items-center flex-grow-1 position-relative" style="max-width:380px;">
      <div class="nav-item d-flex align-items-center w-100">
        <i class="bx bx-search fs-4 lh-0 me-2" style="color:#aaa"></i>
        <input id="adminSearchInput" type="text" class="form-control border-0 shadow-none px-0 ps-1"
          placeholder="Search courses, users, categories..." autocomplete="off"
          style="background:transparent;font-size:.9rem">
      </div>
      <div id="searchResults"></div>
    </div>

    <ul class="navbar-nav flex-row align-items-center ms-auto">

      <!-- Quick links -->
      <li class="nav-item d-none d-md-block me-2">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm" style="border-radius:8px">
          <i class="bx bx-plus me-1"></i>New Course
        </a>
      </li>

      <!-- Notifications -->
      <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-2">
        <a class="nav-link dropdown-toggle hide-arrow px-2" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside">
          <div class="position-relative">
            <i class="bx bx-bell" style="font-size:1.3rem"></i>
            @php
              $totalNotifs = \App\Models\Review::where('is_approved',false)->count() + \App\Models\Payment::where('status','pending')->count();
            @endphp
            @if($totalNotifs > 0)
              <span class="badge bg-danger position-absolute" style="top:-6px;right:-6px;font-size:.6rem;min-width:16px;height:16px;border-radius:50%;padding:2px">{{ $totalNotifs }}</span>
            @endif
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end py-0 shadow" style="min-width:280px;border-radius:12px;border:none">
          <li class="border-bottom px-3 py-3">
            <h6 class="fw-bold mb-0">Notifications <span class="badge bg-label-primary ms-1">{{ $totalNotifs }}</span></h6>
          </li>
          @php $pendingPay = \App\Models\Payment::where('status','pending')->count(); @endphp
          @if($pendingPay > 0)
          <li>
            <a href="{{ route('admin.payments.index') }}?status=pending" class="dropdown-item d-flex align-items-center gap-3 py-3">
              <div class="avatar flex-shrink-0">
                <span class="avatar-initial rounded-circle" style="background:#ffab0018;color:#ffab00"><i class="bx bx-credit-card"></i></span>
              </div>
              <div>
                <div class="fw-semibold small">{{ $pendingPay }} pending payment(s)</div>
                <div class="text-muted" style="font-size:.75rem">Awaiting your approval</div>
              </div>
            </a>
          </li>
          @endif
          @php $pendingRev = \App\Models\Review::where('is_approved',false)->count(); @endphp
          @if($pendingRev > 0)
          <li>
            <a href="{{ route('admin.reviews.index') }}?status=pending" class="dropdown-item d-flex align-items-center gap-3 py-3">
              <div class="avatar flex-shrink-0">
                <span class="avatar-initial rounded-circle" style="background:#696cff18;color:#696cff"><i class="bx bx-star"></i></span>
              </div>
              <div>
                <div class="fw-semibold small">{{ $pendingRev }} review(s) pending</div>
                <div class="text-muted" style="font-size:.75rem">Need approval</div>
              </div>
            </a>
          </li>
          @endif
          @if($totalNotifs === 0)
          <li class="py-4 text-center text-muted small">All clear! No new notifications.</li>
          @endif
        </ul>
      </li>

      <!-- User Menu -->
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center gap-2" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="avatar avatar-online">
            <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="36" height="36" style="object-fit:cover">
          </div>
          <div class="d-none d-md-block">
            <div class="fw-semibold" style="font-size:.85rem;line-height:1.2">{{ auth()->user()->name }}</div>
            <div class="text-muted" style="font-size:.72rem;text-transform:capitalize">{{ auth()->user()->roles->first()?->name }}</div>
          </div>
          <i class="bx bx-chevron-down text-muted d-none d-md-block" style="font-size:.9rem"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-1" style="min-width:210px;border-radius:12px;margin-top:8px">
          <li class="px-3 py-2 border-bottom">
            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
            <div class="text-muted" style="font-size:.72rem">{{ auth()->user()->email }}</div>
          </li>
          <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i class="bx bx-user me-2 text-primary"></i>My Profile</a></li>
          <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="bx bx-cog me-2 text-primary"></i>Settings</a></li>
          <li><a class="dropdown-item py-2" href="{{ route('home') }}" target="_blank"><i class="bx bx-link-external me-2 text-primary"></i>View Website</a></li>
          <li><hr class="dropdown-divider my-1 mx-3"></li>
          <li>
            <form action="{{ route('logout') }}" method="POST">@csrf
              <button class="dropdown-item py-2 text-danger"><i class="bx bx-power-off me-2"></i>Logout</button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
