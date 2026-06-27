<!doctype html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="/assets/" data-template="vertical-menu-template-free">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>@yield('title','Dashboard') — Learnify Admin</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet"/>

  <!-- Boxicons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">

  <!-- Sneat Core -->
  <link rel="stylesheet" href="/assets/vendor/css/core.css" />
  <link rel="stylesheet" href="/assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="/assets/css/demo.css" />
  <link rel="stylesheet" href="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="/assets/vendor/libs/apex-charts/apex-charts.css" />

  <!-- Extra Vendor -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

  <style>
    :root { --bs-primary: #696cff; --bs-primary-rgb: 105,108,255; }
    #searchResults { position:absolute; top:calc(100% + 6px); left:0; right:0; background:#fff; border:1px solid #d9dee3; border-radius:10px; box-shadow:0 8px 32px rgba(0,0,0,.12); z-index:9999; max-height:380px; overflow-y:auto; display:none; }
    #searchResults .res-item { display:flex; align-items:center; gap:12px; padding:10px 16px; cursor:pointer; transition:background .15s; text-decoration:none; color:inherit; border-bottom:1px solid #f0f0f0; }
    #searchResults .res-item:last-child { border-bottom:none; }
    #searchResults .res-item:hover { background:#f5f4ff; }
    #searchResults .res-icon { width:36px; height:36px; border-radius:8px; background:#f0f0ff; display:flex; align-items:center; justify-content:center; color:#696cff; flex-shrink:0; font-size:1rem; }
    .btn-primary { background:#696cff !important; border-color:#696cff !important; }
    .btn-primary:hover { background:#5558e3 !important; border-color:#5558e3 !important; box-shadow:0 4px 16px rgba(105,108,255,.35) !important; }
    .btn-outline-primary { color:#696cff !important; border-color:#696cff !important; }
    .btn-outline-primary:hover { background:#696cff !important; color:#fff !important; }
    .form-control:focus,.form-select:focus { border-color:#696cff !important; box-shadow:0 0 0 .2rem rgba(105,108,255,.18) !important; }
    .menu-item.active > .menu-link { background-color:rgba(105,108,255,.08) !important; }
    .menu-item.active > .menu-link .menu-icon i { color:#696cff !important; }
    .menu-item.active > .menu-link .menu-text { color:#696cff !important; font-weight:600; }
    .content-wrapper { animation:fadeUp .3s ease; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
    .card { transition:all .2s; }
    .page-link { color:#696cff; border-radius:8px !important; margin:0 2px; }
    .page-item.active .page-link { background:#696cff; border-color:#696cff; }
    /* Fix select2 height in bootstrap 5 */
    .select2-container--classic .select2-selection--single { height:38px !important; display:flex !important; align-items:center !important; border:1px solid #d9dee3 !important; border-radius:6px !important; }
    .select2-container { width:100% !important; }

    /* ── Sidebar scroll fix ──────────────────────────────────────
       Sneat relies on PerfectScrollbar JS to make a long menu
       scrollable. If that JS fails to init for any reason (CDN
       hiccup, race condition, ad-blocker, etc.) the sidebar gets
       stuck with overflow:hidden and there is NO way to scroll to
       see items below the fold. These rules force native browser
       scrolling as a guaranteed fallback — and are harmless even
       when PerfectScrollbar IS working correctly. */
    #layout-menu { overflow-y: auto !important; -webkit-overflow-scrolling: touch; }
    #layout-menu .menu-inner { overflow-y: auto !important; height: auto !important; flex-direction: column; max-height: 100vh; padding-bottom: 80px; }
    #layout-menu::-webkit-scrollbar, #layout-menu .menu-inner::-webkit-scrollbar { width: 6px; }
    #layout-menu::-webkit-scrollbar-thumb, #layout-menu .menu-inner::-webkit-scrollbar-thumb { background: rgba(105,108,255,.35); border-radius: 10px; }
    #layout-menu::-webkit-scrollbar-track, #layout-menu .menu-inner::-webkit-scrollbar-track { background: transparent; }
  </style>
  @stack('styles')
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    @include('admin.partials.sidebar')
    <div class="layout-page">
      @include('admin.partials.navbar')
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          @hasSection('breadcrumb')
          <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0" style="font-size:.85rem">
              <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">Dashboard</a></li>
              @yield('breadcrumb')
            </ol>
          </nav>
          @endif

          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" style="border-radius:10px">
            <i class='bx bx-check-circle fs-5'></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
          </div>
          @endif
          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" style="border-radius:10px">
            <i class='bx bx-error-circle fs-5'></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
          </div>
          @endif

          @yield('content')
        </div>
        <div class="content-backdrop fade"></div>
      </div>
    </div>
  </div>
  <div class="layout-overlay layout-menu-toggle"></div>
</div>

<!-- Core JS — ORDER MATTERS -->
<script src="/assets/vendor/libs/jquery/jquery.js"></script>
<script src="/assets/vendor/libs/popper/popper.js"></script>
<script src="/assets/vendor/js/bootstrap.js"></script>
<script src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="/assets/vendor/js/menu.js"></script>
<script src="/assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Extra JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/assets/js/main.js"></script>

<script>
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

// ── Admin Live Search ──────────────────────────────────────────
const aSearch  = document.getElementById('adminSearchInput');
const aResults = document.getElementById('searchResults');
if (aSearch) {
  let timer;
  aSearch.addEventListener('input', function() {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { aResults.style.display = 'none'; return; }
    timer = setTimeout(() => {
      fetch(`/admin/search?q=${encodeURIComponent(q)}`, { headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
        .then(r => r.json())
        .then(data => {
          if (!data.results?.length) { aResults.style.display = 'none'; return; }
          aResults.innerHTML = data.results.map(r => `
            <a href="${r.url}" class="res-item">
              <div class="res-icon"><i class="${r.icon || 'bx bx-search'}"></i></div>
              <div><div style="font-weight:600;font-size:.875rem">${r.label}</div><div style="font-size:.75rem;color:#8592a3">${r.meta || ''}</div></div>
            </a>`).join('');
          aResults.style.display = 'block';
        });
    }, 280);
  });
  document.addEventListener('click', e => {
    if (!aSearch.contains(e.target) && !aResults.contains(e.target)) aResults.style.display = 'none';
  });
}

// ── Delete Confirm ─────────────────────────────────────────────
document.querySelectorAll('[data-confirm-delete]').forEach(btn => {
  btn.addEventListener('click', function(e) {
    e.preventDefault();
    const form = this.closest('form');
    Swal.fire({ title:'Delete?', text:'This action cannot be undone!', icon:'warning', showCancelButton:true, confirmButtonColor:'#ff3e1d', confirmButtonText:'Yes, delete!', cancelButtonText:'Cancel' })
      .then(r => { if (r.isConfirmed && form) form.submit(); });
  });
});

// ── Select2 ────────────────────────────────────────────────────
$(document).ready(() => {
  if ($.fn.select2) $('select.select2').select2({ theme: 'classic', width: '100%' });
});

// ── Sidebar submenu toggle fallback ──────────────────────────────
// Sneat's menu.js normally handles expanding/collapsing items like
// "Footer Manager" that have a .menu-sub. If that script fails to
// init (CDN issue, race condition, etc.) clicking does nothing
// because the link itself is href="javascript:void(0)". This
// listener guarantees submenus always open/close regardless.
document.querySelectorAll('#layout-menu .menu-toggle').forEach(toggle => {
  toggle.addEventListener('click', function (e) {
    e.preventDefault();
    const parentLi = this.closest('.menu-item');
    if (!parentLi) return;
    const sub = parentLi.querySelector(':scope > .menu-sub');
    if (!sub) return;

    const isOpen = parentLi.classList.contains('open');

    // Close sibling submenus for a clean accordion feel (optional but matches Sneat style)
    parentLi.parentElement.querySelectorAll(':scope > .menu-item.open').forEach(li => {
      if (li !== parentLi) {
        li.classList.remove('open');
        const s = li.querySelector(':scope > .menu-sub');
        if (s) s.style.display = 'none';
      }
    });

    parentLi.classList.toggle('open', !isOpen);
    sub.style.display = isOpen ? 'none' : 'block';
  });
});

// Ensure any submenu containing the current active page starts expanded
document.querySelectorAll('#layout-menu .menu-item.open > .menu-sub').forEach(sub => {
  sub.style.display = 'block';
});

// ── Bootstrap Tabs fallback ───────────────────────────────────────
// Pages like Settings use data-bs-toggle="tab". If Bootstrap's JS
// Tab component fails to initialize for any reason, clicking a tab
// does nothing because the href is just an anchor (#payment, etc).
// This guarantees tab switching always works, and does nothing
// harmful if Bootstrap's own Tab component is already handling it
// (we only act if the pane isn't already visible).
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tabLink => {
  tabLink.addEventListener('click', function (e) {
    const targetSelector = this.getAttribute('href');
    if (!targetSelector || !targetSelector.startsWith('#')) return;
    const targetPane = document.querySelector(targetSelector);
    if (!targetPane) return;

    // If Bootstrap's own handler already shows it, don't double-fire
    if (targetPane.classList.contains('show') && targetPane.classList.contains('active')) return;

    e.preventDefault();

    const tabList = this.closest('.nav-tabs, .nav-pills, [role="tablist"]');
    if (tabList) {
      tabList.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
    }
    this.classList.add('active');

    const paneContainer = targetPane.closest('.tab-content') || document;
    paneContainer.querySelectorAll('.tab-pane').forEach(p => {
      p.classList.remove('show', 'active');
    });
    targetPane.classList.add('show', 'active');
  });
});
</script>
@stack('scripts')
</body>
</html>
