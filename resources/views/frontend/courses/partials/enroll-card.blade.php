@php
  $cardSuffix = $suffix ?? 'desktop';
@endphp
<div class="enroll-card card border-0">
  @if($course->preview_video)
    @php $ytId = \App\Models\Video::extractYoutubeId($course->preview_video); @endphp
    <div class="ratio ratio-16x9">
      @if($ytId)
        <iframe src="https://www.youtube.com/embed/{{ $ytId }}?rel=0" allowfullscreen style="border:none"></iframe>
      @else
        <img src="{{ $course->thumbnail_url }}" style="object-fit:cover;width:100%;height:100%">
      @endif
    </div>
  @else
    <div style="position:relative;overflow:hidden">
      <img src="{{ $course->thumbnail_url }}" class="w-100" style="height:200px;object-fit:cover">
      <div style="position:absolute;inset:0;background:rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center">
        <div style="width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.9);display:flex;align-items:center;justify-content:center">
          <i class="bx bx-play" style="font-size:1.8rem;color:#E8633A;margin-left:4px"></i>
        </div>
      </div>
    </div>
  @endif

  <div class="p-4">
    <div class="mb-4">
      @if($course->is_free)
        <div class="price" style="color:#0F6B5C;font-size:2rem;font-weight:800">Free</div>
      @else
        <div class="d-flex align-items-baseline gap-2">
          <div class="price">৳{{ number_format($course->effective_price) }}</div>
          @if($course->discount_price)
            <div class="old-price">৳{{ number_format($course->price) }}</div>
            <span class="badge bg-danger ms-1" style="border-radius:20px">{{ $course->discount_percent }}% OFF</span>
          @endif
        </div>
        @if($course->discount_price)
          <div class="text-muted small mt-1"><i class="bx bx-time me-1"></i>Limited time offer!</div>
        @endif
      @endif
    </div>

    @if($enrolled)
      <a href="{{ route('student.course',$course->slug) }}" class="btn btn-success w-100 py-3 fw-bold mb-3" style="border-radius:12px;font-size:1rem">
        <i class="bx bx-play-circle me-2"></i>Continue Learning
      </a>
    @elseif($course->is_free || $course->effective_price == 0)
      @auth
        <form action="{{ route('checkout.free',$course->slug) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-3" style="border-radius:12px;font-size:1rem">
            <i class="bx bx-gift me-2"></i>Enroll for Free
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3 fw-bold mb-3" style="border-radius:12px;font-size:1rem">
          <i class="bx bx-gift me-2"></i>Enroll for Free
        </a>
      @endauth
    @else
      @auth
        <button type="button" class="btn btn-primary w-100 py-3 fw-bold mb-2 open-payment-modal-btn" style="border-radius:12px;font-size:1rem">
          <i class="bx bx-credit-card me-2"></i>Enroll Now — ৳{{ number_format($course->effective_price) }}
        </button>
      @else
        <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3 fw-bold mb-2" style="border-radius:12px;font-size:1rem">
          <i class="bx bx-credit-card me-2"></i>Enroll Now — ৳{{ number_format($course->effective_price) }}
        </a>
      @endauth
    @endif

    @auth
      <button type="button" data-course-id="{{ $course->id }}"
        class="wishlist-toggle wl-toggle-btn {{ auth()->user()->isWishlisted($course->id) ? 'active' : '' }}">
        <i class="bx {{ auth()->user()->isWishlisted($course->id) ? 'bxs-heart text-danger' : 'bx-heart' }}"></i>
        <span>{{ auth()->user()->isWishlisted($course->id) ? 'Wishlisted' : 'Add to Wishlist' }}</span>
      </button>
    @endauth

    <div class="mt-4">
      <p class="fw-bold mb-2 small text-muted text-uppercase" style="letter-spacing:.5px">This course includes:</p>
      <div class="feature-item"><i class="bx bx-video text-primary"></i> {{ $course->total_lectures }} on-demand video lessons</div>
      <div class="feature-item"><i class="bx bx-time text-primary"></i> {{ $course->formatted_duration }} total content</div>
      <div class="feature-item"><i class="bx bx-infinite text-primary"></i> Full lifetime access</div>
      <div class="feature-item"><i class="bx bx-mobile-alt text-primary"></i> Access on any device</div>
      @if($course->certificate)
        <div class="feature-item"><i class="bx bx-badge-check text-success"></i> Certificate of completion</div>
      @endif
    </div>

    <div class="mt-3 pt-3 border-top text-center">
      <span class="text-muted small me-2">Share:</span>
      <a href="https://facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="text-muted me-2"><i class="bx bxl-facebook" style="font-size:1.2rem"></i></a>
      <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($course->title) }}" target="_blank" class="text-muted me-2"><i class="bx bxl-twitter" style="font-size:1.2rem"></i></a>
      <a href="https://wa.me/?text={{ urlencode($course->title . ' ' . request()->url()) }}" target="_blank" class="text-muted"><i class="bx bxl-whatsapp" style="font-size:1.2rem"></i></a>
    </div>
  </div>
</div>
