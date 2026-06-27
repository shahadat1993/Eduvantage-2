@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- ── STATS CARDS ────────────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;transition:transform .2s,box-shadow .2s" onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(105,108,255,.18)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted small fw-medium mb-1">Total Students</p>
            <h3 class="fw-bold mb-1" style="color:#2b2d42">{{ number_format($stats['total_users']) }}</h3>
            <span class="badge" style="background:#e6f9ec;color:#71dd37;border-radius:20px;font-size:.75rem">
              <i class="bx bx-up-arrow-alt"></i> +{{ $stats['new_users_today'] }} today
            </span>
          </div>
          <div style="width:52px;height:52px;border-radius:14px;background:#696cff18;display:flex;align-items:center;justify-content:center">
            <i class="bx bx-group" style="font-size:1.6rem;color:#696cff"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;transition:transform .2s,box-shadow .2s" onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(3,195,236,.18)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted small fw-medium mb-1">Published Courses</p>
            <h3 class="fw-bold mb-1" style="color:#2b2d42">{{ number_format($stats['active_courses']) }}</h3>
            <span class="badge" style="background:#e3f8fd;color:#03c3ec;border-radius:20px;font-size:.75rem">
              {{ $stats['total_courses'] }} total
            </span>
          </div>
          <div style="width:52px;height:52px;border-radius:14px;background:#03c3ec18;display:flex;align-items:center;justify-content:center">
            <i class="bx bx-book-open" style="font-size:1.6rem;color:#03c3ec"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;transition:transform .2s,box-shadow .2s" onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(113,221,55,.18)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted small fw-medium mb-1">Total Enrollments</p>
            <h3 class="fw-bold mb-1" style="color:#2b2d42">{{ number_format($stats['total_enrollments']) }}</h3>
            <span class="badge" style="background:#f0fbe8;color:#71dd37;border-radius:20px;font-size:.75rem">
              <i class="bx bx-up-arrow-alt"></i> +{{ $stats['new_enrollments_today'] }} today
            </span>
          </div>
          <div style="width:52px;height:52px;border-radius:14px;background:#71dd3718;display:flex;align-items:center;justify-content:center">
            <i class="bx bx-user-check" style="font-size:1.6rem;color:#71dd37"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px;transition:transform .2s,box-shadow .2s" onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(255,171,0,.18)'" onmouseleave="this.style.transform='';this.style.boxShadow=''">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <p class="text-muted small fw-medium mb-1">Total Revenue</p>
            <h3 class="fw-bold mb-1" style="color:#2b2d42">৳{{ number_format($stats['total_revenue']) }}</h3>
            <span class="badge" style="background:#fff8e6;color:#ffab00;border-radius:20px;font-size:.75rem">
              <i class="bx bx-trending-up"></i> All time
            </span>
          </div>
          <div style="width:52px;height:52px;border-radius:14px;background:#ffab0018;display:flex;align-items:center;justify-content:center">
            <i class="bx bx-dollar-circle" style="font-size:1.6rem;color:#ffab00"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ── CHARTS ROW ─────────────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white d-flex align-items-center justify-content-between p-4" style="border-radius:14px 14px 0 0">
        <div>
          <h5 class="fw-bold mb-0">Revenue Overview</h5>
          <small class="text-muted">Last 7 days earnings</small>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span style="width:10px;height:10px;border-radius:50%;background:#696cff;display:inline-block"></span>
          <small class="text-muted">Revenue (৳)</small>
        </div>
      </div>
      <div class="card-body pt-0 px-4 pb-4">
        <div id="revenueChart"></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4" style="border-radius:14px 14px 0 0">
        <h5 class="fw-bold mb-0">Enrollments</h5>
        <small class="text-muted">Last 7 days</small>
      </div>
      <div class="card-body pt-0 px-4 pb-4">
        <div id="enrollChart"></div>
      </div>
    </div>
  </div>
</div>

{{-- ── MIDDLE ROW ─────────────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
  {{-- Recent Enrollments --}}
  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-header border-0 bg-white d-flex align-items-center justify-content-between p-4">
        <div>
          <h5 class="fw-bold mb-0">Recent Enrollments</h5>
          <small class="text-muted">Latest student sign-ups</small>
        </div>
        <a href="{{ route('admin.enrollments.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px">View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead style="background:#fafafa">
              <tr class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px">
                <th class="ps-4 py-3">Student</th>
                <th class="py-3">Course</th>
                <th class="py-3">Amount</th>
                <th class="py-3">Status</th>
                <th class="pe-4 py-3">Date</th>
              </tr>
            </thead>
            <tbody>
            @forelse($recentEnrollments as $en)
              <tr style="transition:background .15s">
                <td class="ps-4 py-3">
                  <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($en->user?->name ?? 'U') }}&size=36&color=696cff&background=e7e7ff&bold=true"
                      class="rounded-circle" width="36" height="36">
                    <div>
                      <div class="fw-semibold" style="font-size:.875rem">{{ $en->user?->name }}</div>
                      <div class="text-muted" style="font-size:.75rem">{{ $en->user?->email }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3">
                  <span class="text-truncate d-block" style="max-width:180px;font-size:.875rem">{{ $en->course?->title }}</span>
                </td>
                <td class="py-3">
                  <span class="badge fw-semibold" style="background:#e6f9ec;color:#71dd37;border-radius:8px;font-size:.78rem;padding:5px 10px">
                    ৳{{ number_format($en->amount_paid) }}
                  </span>
                </td>
                <td class="py-3">
                  <span class="badge text-capitalize" style="background:{{ $en->status=='active' ? '#e6f9ec' : '#f5f5f5' }};color:{{ $en->status=='active' ? '#71dd37' : '#aaa' }};border-radius:8px">
                    {{ $en->status }}
                  </span>
                </td>
                <td class="pe-4 py-3">
                  <span class="text-muted" style="font-size:.78rem">{{ $en->created_at->diffForHumans() }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bx bx-user-check d-block mb-2" style="font-size:2rem"></i>No enrollments yet</td></tr>
            @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  {{-- Top Courses --}}
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white d-flex align-items-center justify-content-between p-4">
        <div>
          <h5 class="fw-bold mb-0">Top Courses</h5>
          <small class="text-muted">By enrollments</small>
        </div>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px">All</a>
      </div>
      <div class="card-body px-4 pt-0">
        @forelse($topCourses as $course)
          <div class="d-flex align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <img src="{{ $course->thumbnail_url }}" class="rounded-2 flex-shrink-0 me-3"
              width="48" height="36" style="object-fit:cover">
            <div class="flex-grow-1 min-w-0">
              <a href="{{ route('admin.courses.edit',$course) }}" class="text-dark text-decoration-none fw-medium"
                style="font-size:.85rem;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden">
                {{ $course->title }}
              </a>
              <div class="mt-1 d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height:4px;border-radius:10px;background:#f0f0f0">
                  <div class="progress-bar" style="width:{{ min(100,($course->enrollments_count/max(1,$topCourses->max('enrollments_count')))*100) }}%;background:#696cff;border-radius:10px"></div>
                </div>
                <span class="text-muted flex-shrink-0" style="font-size:.75rem">{{ $course->enrollments_count }}</span>
              </div>
            </div>
          </div>
        @empty
          <p class="text-muted text-center py-4">No courses yet</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

{{-- ── BOTTOM ROW ─────────────────────────────────────────────────── --}}
<div class="row g-4">
  {{-- Category Distribution --}}
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h5 class="fw-bold mb-0">Category Distribution</h5>
        <small class="text-muted">Courses per category</small>
      </div>
      <div class="card-body px-4 pt-0">
        @foreach($categoryStats as $cat)
          <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="d-flex align-items-center gap-2">
              <div style="width:34px;height:34px;border-radius:9px;background:{{ $cat->color ?? '#696cff' }}18;display:flex;align-items:center;justify-content:center;color:{{ $cat->color ?? '#696cff' }};font-size:1rem;flex-shrink:0">
                <i class="{{ $cat->icon ?? 'bx bx-book' }}"></i>
              </div>
              <span class="fw-medium" style="font-size:.875rem">{{ $cat->name }}</span>
            </div>
            <span class="badge fw-semibold" style="background:{{ $cat->color ?? '#696cff' }}18;color:{{ $cat->color ?? '#696cff' }};border-radius:8px">
              {{ $cat->courses_count }}
            </span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Recent Payments --}}
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center p-4">
        <div>
          <h5 class="fw-bold mb-0">Recent Payments</h5>
          <small class="text-muted">Latest transactions</small>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius:8px">All</a>
      </div>
      <div class="card-body px-4 pt-0">
        @forelse($recentPayments as $p)
          <div class="d-flex align-items-center py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div style="width:36px;height:36px;border-radius:10px;background:#696cff18;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-right:12px">
              <i class="bx bx-credit-card" style="color:#696cff"></i>
            </div>
            <div class="flex-grow-1 min-w-0">
              <div class="fw-semibold" style="font-size:.85rem">{{ $p->user?->name }}</div>
              <div class="text-muted text-truncate" style="font-size:.75rem">{{ Str::limit($p->course?->title,28) }}</div>
            </div>
            <div class="text-end flex-shrink-0">
              <div class="fw-bold" style="font-size:.875rem;color:#71dd37">৳{{ number_format($p->amount) }}</div>
              <div class="text-muted" style="font-size:.72rem">{{ $p->created_at->diffForHumans() }}</div>
            </div>
          </div>
        @empty
          <p class="text-muted text-center py-4">No payments yet</p>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius:14px">
      <div class="card-header border-0 bg-white p-4">
        <h5 class="fw-bold mb-0">Quick Actions</h5>
        <small class="text-muted">Shortcuts to common tasks</small>
      </div>
      <div class="card-body px-4 pt-0">
        <div class="row g-3">
          @foreach([
            ['route'=>'admin.courses.create','label'=>'New Course','icon'=>'bx-plus-circle','color'=>'#696cff','bg'=>'#696cff18'],
            ['route'=>'admin.categories.create','label'=>'New Category','icon'=>'bx-category-alt','color'=>'#71dd37','bg'=>'#71dd3718'],
            ['route'=>'admin.users.create','label'=>'New User','icon'=>'bx-user-plus','color'=>'#03c3ec','bg'=>'#03c3ec18'],
            ['route'=>'admin.banners.create','label'=>'New Banner','icon'=>'bx-image-add','color'=>'#ffab00','bg'=>'#ffab0018'],
            ['route'=>'admin.reports.index','label'=>'Reports','icon'=>'bx-bar-chart-alt-2','color'=>'#ff3e1d','bg'=>'#ff3e1d18'],
            ['route'=>'admin.settings.index','label'=>'Settings','icon'=>'bx-cog','color'=>'#8592a3','bg'=>'#8592a318'],
          ] as $action)
          @can('view dashboard')
          <div class="col-6">
            <a href="{{ route($action['route']) }}" class="d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none rounded-3"
              style="background:{{ $action['bg'] }};transition:all .2s;min-height:80px"
              onmouseenter="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px {{ $action['bg'] }}'"
              onmouseleave="this.style.transform='';this.style.boxShadow=''">
              <i class="bx {{ $action['icon'] }} mb-1" style="font-size:1.5rem;color:{{ $action['color'] }}"></i>
              <span class="fw-semibold" style="font-size:.78rem;color:{{ $action['color'] }}">{{ $action['label'] }}</span>
            </a>
          </div>
          @endcan
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// Revenue Chart
new ApexCharts(document.querySelector('#revenueChart'), {
  chart: { type: 'area', height: 220, toolbar: { show: false }, sparkline: { enabled: false } },
  series: [{ name: 'Revenue (৳)', data: @json($chartData) }],
  xaxis: { categories: @json($chartLabels), labels: { style: { fontSize: '11px', colors: '#8592a3' } }, axisBorder: { show: false }, axisTicks: { show: false } },
  yaxis: { labels: { formatter: v => '৳' + v.toLocaleString(), style: { fontSize: '11px', colors: '#8592a3' } } },
  colors: ['#696cff'],
  fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.02, stops: [0, 90, 100] } },
  stroke: { curve: 'smooth', width: 2.5 },
  grid: { borderColor: '#f0f0f5', strokeDashArray: 5, padding: { left: 0, right: 0 } },
  dataLabels: { enabled: false },
  tooltip: { y: { formatter: v => '৳' + v.toLocaleString() }, theme: 'light' },
  markers: { size: 4, colors: ['#696cff'], strokeColors: '#fff', strokeWidth: 2, hover: { size: 6 } }
}).render();

// Enrollment Bar Chart
new ApexCharts(document.querySelector('#enrollChart'), {
  chart: { type: 'bar', height: 220, toolbar: { show: false } },
  series: [{ name: 'Enrollments', data: @json($enrollData) }],
  xaxis: { categories: @json($chartLabels), labels: { style: { fontSize: '10px', colors: '#8592a3' }, rotate: -30 }, axisBorder: { show: false }, axisTicks: { show: false } },
  colors: ['#03c3ec'],
  plotOptions: { bar: { borderRadius: 5, columnWidth: '55%' } },
  grid: { borderColor: '#f0f0f5', strokeDashArray: 5 },
  dataLabels: { enabled: false },
  tooltip: { theme: 'light' }
}).render();
</script>
@endpush
