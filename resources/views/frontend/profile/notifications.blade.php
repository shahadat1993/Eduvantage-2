@extends('frontend.layouts.app')
@section('title','Notifications')
@section('content')
<div class="page-hero"><div class="container">
  <div class="eyebrow mb-2"><span class="ln"></span>Inbox</div>
  <h2 class="font-display fw-normal mb-0" style="font-weight:600">Notifications</h2>
</div></div>
<div class="container py-5" style="max-width:700px">
  @if($notifications->count())
    <div class="card border" style="border-radius:14px;overflow:hidden;border-color:var(--line)!important">
      @foreach($notifications as $n)
        <a href="{{ $n->data['url'] ?? '#' }}"
          class="d-flex align-items-start gap-3 p-4 text-decoration-none"
          style="background:{{ $n->read_at ? '#fff' : 'var(--paper-dim)' }};border-bottom:1px solid var(--line)">
          <div style="width:42px;height:42px;border-radius:12px;background:{{ $n->data['color'] ?? '#E8633A' }}18;color:{{ $n->data['color'] ?? '#E8633A' }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="{{ $n->data['icon'] ?? 'bx bx-bell' }}" style="font-size:1.1rem"></i>
          </div>
          <div class="flex-grow-1">
            <div class="fw-semibold text-ink">{{ $n->data['title'] ?? 'Notification' }}</div>
            <div class="text-soft mt-1" style="font-size:.9rem">{{ $n->data['message'] ?? '' }}</div>
            <div class="text-soft mt-2" style="font-size:.78rem;font-family:var(--font-mono)">{{ $n->created_at->diffForHumans() }}</div>
          </div>
          @if(!$n->read_at)
            <span style="width:9px;height:9px;border-radius:50%;background:var(--terracotta);flex-shrink:0;margin-top:4px"></span>
          @endif
        </a>
      @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $notifications->links() }}</div>
  @else
    <div class="text-center py-5">
      <div style="font-size:3.5rem;color:var(--line)"><i class="bx bx-bell"></i></div>
      <h4 class="font-display fw-normal mt-3" style="font-weight:600">No notifications yet</h4>
      <p class="text-soft">We'll let you know when something important happens.</p>
    </div>
  @endif
</div>
@endsection
