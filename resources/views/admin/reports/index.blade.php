@extends('admin.layouts.app')
@section('title','Reports')
@section('content')
<div class="row g-4 mb-4">
  @foreach([['Total Revenue','৳'.number_format($totalRevenue),'bx-dollar','success'],['This Month','৳'.number_format($monthRevenue),'bx-calendar','info'],['Total Students',number_format($totalStudents),'bx-group','primary'],['Enrollments',number_format($totalEnrollments),'bx-user-check','warning']] as $s)
    <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm stats-card"><div class="card-body"><p class="small text-muted mb-1">{{ $s[0] }}</p><h4 class="fw-bold mb-0">{{ $s[1] }}</h4></div></div></div>
  @endforeach
</div>
<div class="row g-4 mb-4">
  <div class="col-lg-6"><div class="card border-0 shadow-sm"><div class="card-header border-0"><h5 class="mb-0">Revenue Trend</h5></div><div class="card-body"><div id="revenueChart"></div></div></div></div>
  <div class="col-lg-6"><div class="card border-0 shadow-sm"><div class="card-header border-0"><h5 class="mb-0">Top Courses</h5></div><div class="card-body pt-0">
    @foreach($topCourses as $c)
      <div class="d-flex align-items-center py-2 {{ !$loop->last?'border-bottom':'' }}">
        <img src="{{ $c->thumbnail_url }}" class="rounded me-2" width="36" height="28" style="object-fit:cover">
        <div class="flex-grow-1 min-w-0"><div class="small fw-medium text-truncate">{{ $c->title }}</div></div>
        <span class="badge bg-label-primary ms-2">{{ $c->enrollments_count }}</span>
      </div>
    @endforeach
  </div></div></div>
</div>
<div class="card border-0 shadow-sm">
  <div class="card-header border-0"><h5 class="mb-0">Recent Payments</h5></div>
  <div class="card-body pt-0">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light"><tr><th>Student</th><th>Course</th><th>Amount</th><th>Date</th></tr></thead>
        <tbody>
        @foreach($recentPayments as $p)
          <tr><td><div class="fw-medium small">{{ $p->user?->name }}</div></td><td><small>{{ Str::limit($p->course?->title,35) }}</small></td><td class="fw-bold text-success">৳{{ number_format($p->amount) }}</td><td><small>{{ $p->created_at->format('d M Y') }}</small></td></tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
fetch('/admin/reports/revenue?period=30').then(r=>r.json()).then(data=>{
  new ApexCharts(document.querySelector('#revenueChart'),{
    chart:{type:'area',height:220,toolbar:{show:false}},
    series:[{name:'Revenue',data:data.map(d=>parseFloat(d.total))}],
    xaxis:{categories:data.map(d=>d.date),labels:{style:{fontSize:'10px'}}},
    colors:['#696cff'],fill:{type:'gradient',gradient:{shadeIntensity:1,opacityFrom:.4,opacityTo:.05}},
    stroke:{curve:'smooth',width:2},grid:{borderColor:'#f0f0f0'},dataLabels:{enabled:false}
  }).render();
});
</script>
@endpush
