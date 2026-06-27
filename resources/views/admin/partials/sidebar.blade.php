<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo">
        <svg width="26" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.2882 10.871L24.4798 0.00172773L0.00172773 0Z" fill="#7367F0"/>
          <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M7.69824 16.4364L12.5199 3.23696L16.5541 7.25596L7.69824 16.4364Z" fill="#161616"/>
          <path opacity="0.06" fill-rule="evenodd" clip-rule="evenodd" d="M8.07751 15.9175L13.9419 4.63989L16.5849 7.28475L8.07751 15.9175Z" fill="#161616"/>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17583 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z" fill="#7367F0"/>
        </svg>
      </span>
      <span class="app-brand-text demo menu-text fw-bolder ms-2" style="color:#696cff;font-size:1.2rem">Learnify</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">

    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <a href="{{ route('admin.dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div>Dashboard</div>
      </a>
    </li>

    <!-- Content -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Content</span></li>

    @canany(['view categories'])
    <li class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
      <a href="{{ route('admin.categories.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-category"></i>
        <div>Categories</div>
        <div class="badge bg-label-primary rounded-pill ms-auto" style="font-size:.68rem">{{ \App\Models\Category::where('is_active',true)->count() }}</div>
      </a>
    </li>
    @endcanany

    @canany(['view courses'])
    <li class="menu-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
      <a href="{{ route('admin.courses.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-book-open"></i>
        <div>Courses</div>
        <div class="badge bg-label-success rounded-pill ms-auto" style="font-size:.68rem">{{ \App\Models\Course::where('status','published')->count() }}</div>
      </a>
    </li>
    @endcanany

    <!-- Users -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Users & Access</span></li>

    @canany(['view users'])
    <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <a href="{{ route('admin.users.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-group"></i>
        <div>Users</div>
      </a>
    </li>
    @endcanany

    @canany(['view roles'])
    <li class="menu-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
      <a href="{{ route('admin.roles.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-shield-alt-2"></i>
        <div>Roles & Permissions</div>
      </a>
    </li>
    @endcanany

    <!-- Commerce -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Commerce</span></li>

    @canany(['view payments'])
    <li class="menu-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
      <a href="{{ route('admin.payments.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-credit-card"></i>
        <div>Payments</div>
        @php $pendingPay = \App\Models\Payment::where('status','pending')->count(); @endphp
        @if($pendingPay > 0)
          <div class="badge bg-danger rounded-pill ms-auto" style="font-size:.68rem">{{ $pendingPay }}</div>
        @endif
      </a>
    </li>
    @endcanany

    <li class="menu-item {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}">
      <a href="{{ route('admin.enrollments.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user-check"></i>
        <div>Enrollments</div>
      </a>
    </li>

    <!-- Site -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Site Customization</span></li>

    @canany(['view banners'])
    <li class="menu-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
      <a href="{{ route('admin.banners.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-image-alt"></i>
        <div>Banners</div>
        <div class="badge bg-label-info rounded-pill ms-auto" style="font-size:.68rem">4 types</div>
      </a>
    </li>
    @endcanany

    @canany(['view footer'])
    <li class="menu-item {{ request()->routeIs('admin.footer*') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-layout"></i>
        <div>Footer Manager</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ request()->routeIs('admin.footer-sections.index') ? 'active' : '' }}">
          <a href="{{ route('admin.footer-sections.index') }}" class="menu-link">
            <div>Sections & Links</div>
          </a>
        </li>
        <li class="menu-item">
          <a href="{{ route('admin.footer-links.create') }}" class="menu-link">
            <div>Add New Link</div>
          </a>
        </li>
      </ul>
    </li>
    @endcanany

    <!-- Analytics -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Analytics</span></li>

    @canany(['view reviews'])
    <li class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <a href="{{ route('admin.reviews.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-star"></i>
        <div>Reviews</div>
        @php $pendingRev = \App\Models\Review::where('is_approved',false)->count(); @endphp
        @if($pendingRev > 0)
          <div class="badge bg-warning rounded-pill ms-auto" style="font-size:.68rem">{{ $pendingRev }}</div>
        @endif
      </a>
    </li>
    @endcanany

    @canany(['view reports'])
    <li class="menu-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
      <a href="{{ route('admin.reports.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
        <div>Reports</div>
      </a>
    </li>
    @endcanany

    <!-- System -->
    @canany(['view settings'])
    <li class="menu-header small text-uppercase"><span class="menu-header-text">System</span></li>
    <li class="menu-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
      <a href="{{ route('admin.settings.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-cog"></i>
        <div>Site Settings</div>
      </a>
    </li>
    @endcanany

    <li class="menu-item">
      <a href="{{ route('home') }}" target="_blank" class="menu-link">
        <i class="menu-icon tf-icons bx bx-link-external"></i>
        <div>View Website</div>
      </a>
    </li>

  </ul>
</aside>
