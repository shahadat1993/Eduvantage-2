@extends('admin.layouts.app')
@section('title','Payments')
@section('breadcrumb')<li class="breadcrumb-item active">Payments</li>@endsection

@section('content')
{{-- Stats --}}
<div class="row g-3 mb-4">
  @foreach([
    ['Total Revenue','৳'.number_format($stats['total']),'bx-dollar-circle','#696cff','Total completed'],
    ['Transactions',$stats['count'],'bx-credit-card','#71dd37','Completed payments'],
    ['Pending',$stats['pending'],'bx-time','#ffab00','Awaiting approval'],
    ['Refunded',$stats['refunded'],'bx-refresh','#ff3e1d','Refunded payments'],
  ] as $s)
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm" style="border-radius:14px">
      <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3">
          <div style="width:48px;height:48px;border-radius:12px;background:{{ $s[3] }}18;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bx {{ $s[0] }}" style="font-size:1.5rem;color:{{ $s[3] }}"></i>
          </div>
          <div>
            <p class="text-muted small mb-1">{{ $s[4] }}</p>
            <h4 class="fw-bold mb-0">{{ $s[1] }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>

{{-- Method breakdown --}}
<div class="row g-3 mb-4">
  @foreach([['bx-credit-card','Stripe',$stats['stripe'],'#696cff'],['bx-mobile-alt','bKash',$stats['bkash'],'#f4145f'],['bx-wallet','Nagad',$stats['nagad'],'#f7941d']] as $m)
  <div class="col-md-4">
    <div class="card border-0" style="border-radius:12px;background:{{ $m[3] }}10;border:1px solid {{ $m[3] }}20!important">
      <div class="card-body p-3 d-flex align-items-center gap-3">
        <i class="bx {{ $m[0] }}" style="font-size:1.5rem;color:{{ $m[3] }}"></i>
        <div><div class="fw-bold">{{ $m[1] }}</div><div class="text-muted small">{{ $m[2] }} transactions</div></div>
      </div>
    </div>
  </div>
  @endforeach
</div>

<div class="card border-0 shadow-sm" style="border-radius:14px">
  <div class="card-header border-0 bg-white p-4">
    <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
      <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name/transaction..." style="max-width:220px;border-radius:8px">
      <select name="status" class="form-select form-select-sm" style="width:auto;border-radius:8px">
        <option value="">All Status</option>
        <option value="completed" @selected(request('status')=='completed')>Completed</option>
        <option value="pending"   @selected(request('status')=='pending')>Pending</option>
        <option value="refunded"  @selected(request('status')=='refunded')>Refunded</option>
        <option value="failed"    @selected(request('status')=='failed')>Failed</option>
      </select>
      <select name="method" class="form-select form-select-sm" style="width:auto;border-radius:8px">
        <option value="">All Methods</option>
        <option value="stripe" @selected(request('method')=='stripe')>Stripe</option>
        <option value="bkash"  @selected(request('method')=='bkash')>bKash</option>
        <option value="nagad"  @selected(request('method')=='nagad')>Nagad</option>
        <option value="free"   @selected(request('method')=='free')>Free</option>
      </select>
      <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm" style="width:auto;border-radius:8px">
      <button class="btn btn-primary btn-sm" style="border-radius:8px">Filter</button>
      @if(request()->hasAny(['search','status','method','date']))
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius:8px">Clear</a>
      @endif
    </form>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead style="background:#fafafa">
          <tr class="text-muted" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px">
            <th class="ps-4 py-3">Student</th>
            <th class="py-3">Course</th>
            <th class="py-3">Amount</th>
            <th class="py-3">Method</th>
            <th class="py-3">Transaction</th>
            <th class="py-3">Status</th>
            <th class="py-3">Date</th>
            <th class="pe-4 py-3">Actions</th>
          </tr>
        </thead>
        <tbody>
        @forelse($payments as $p)
          <tr>
            <td class="ps-4 py-3">
              <div class="fw-semibold small">{{ $p->user?->name }}</div>
              <div class="text-muted" style="font-size:.75rem">{{ $p->user?->email }}</div>
            </td>
            <td class="py-3"><small class="text-truncate d-block" style="max-width:160px">{{ $p->course?->title }}</small></td>
            <td class="py-3"><span class="fw-bold">৳{{ number_format($p->amount) }}</span></td>
            <td class="py-3">
              @php $mColors = ['stripe'=>'#696cff','bkash'=>'#f4145f','nagad'=>'#f7941d','free'=>'#71dd37']; $mc = $mColors[$p->payment_method] ?? '#888'; @endphp
              <span class="badge text-capitalize" style="background:{{ $mc }}20;color:{{ $mc }};border-radius:20px">
                {{ $p->payment_method }}
              </span>
              @if($p->manual_number)
                <div style="font-size:.72rem;color:#aaa">{{ $p->manual_number }}</div>
              @endif
            </td>
            <td class="py-3"><code style="font-size:.75rem;background:#f5f5f5;padding:2px 6px;border-radius:4px">{{ Str::limit($p->transaction_id,16) }}</code></td>
            <td class="py-3">
              <span class="badge text-capitalize" style="border-radius:20px;padding:4px 10px;background:{{ $p->status=='completed'?'#e6f9ec':($p->status=='pending'?'#fff8e6':($p->status=='refunded'?'#f5f5f5':'#fff5f5')) }};color:{{ $p->status=='completed'?'#71dd37':($p->status=='pending'?'#ffab00':($p->status=='refunded'?'#888':'#ff3e1d')) }}">
                {{ $p->status }}
              </span>
            </td>
            <td class="py-3"><small class="text-muted">{{ $p->created_at->format('d M Y') }}<br>{{ $p->created_at->format('h:i A') }}</small></td>
            <td class="pe-4 py-3">
              <div class="d-flex gap-1 flex-wrap">
                <a href="{{ route('admin.payments.show',$p) }}" class="btn btn-sm btn-icon btn-outline-primary" style="border-radius:8px" title="View"><i class="bx bx-show"></i></a>
                @if($p->status === 'pending')
                  <form action="{{ route('admin.payments.approve',$p) }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-sm btn-success" style="border-radius:8px;font-size:.78rem" title="Approve & Enroll">
                      <i class="bx bx-check me-1"></i>Approve
                    </button>
                  </form>
                @endif
                @if($p->status === 'completed')
                  <form action="{{ route('admin.payments.refund',$p) }}" method="POST" class="d-inline">@csrf
                    <button type="button" class="btn btn-sm btn-outline-warning" style="border-radius:8px" data-confirm-delete title="Refund"><i class="bx bx-refresh"></i></button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center py-5 text-muted">
            <i class="bx bx-credit-card d-block mb-2" style="font-size:2.5rem;color:#ddd"></i>
            No payments found
          </td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card-footer border-0 bg-white px-4 py-3 d-flex justify-content-between align-items-center">
    <small class="text-muted">Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }} payments</small>
    {{ $payments->links() }}
  </div>
</div>
@endsection
