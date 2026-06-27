@extends('frontend.layouts.app')
@section('title','Learn Without Limits')

@push('styles')
<style>
  /* ── Hero ──────────────────────────────────────────────────── */
  .hero-section { background:var(--paper); padding:80px 0 64px; overflow:hidden; position:relative; }
  .hero-title { font-family:var(--font-display); font-size:clamp(2.2rem,5vw,3.6rem); font-weight:600; line-height:1.08; color:var(--ink); letter-spacing:-.015em; }
  .hero-title em { font-style:italic; color:var(--terracotta); }
  .hero-stat-n { font-family:var(--font-mono); font-size:1.5rem; font-weight:700; color:var(--ink); }
  .hero-stat-l { font-size:.78rem; color:var(--ink-soft); }

  /* Signature element: a "lesson card" mockup standing in for decorative banners */
  .lesson-mock { background:var(--ink); border-radius:18px; padding:28px; color:#fff; position:relative; box-shadow:0 30px 60px -20px rgba(21,23,43,.35); }
  .lesson-mock .chapter-tag { font-family:var(--font-mono); font-size:.7rem; color:var(--terracotta); letter-spacing:.06em; text-transform:uppercase; margin-bottom:10px; display:block; }
  .lesson-mock h4 { font-family:var(--font-display); color:#fff; font-size:1.3rem; margin-bottom:14px; }
  .lesson-mock .bar-track { height:6px; border-radius:6px; background:rgba(255,255,255,.12); overflow:hidden; margin-bottom:8px; }
  .lesson-mock .bar-fill { height:100%; background:var(--terracotta); border-radius:6px; }
  .lesson-row { display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px solid rgba(255,255,255,.08); font-size:.84rem; }
  .lesson-row:last-child { border-bottom:none; }
  .lesson-row .num { font-family:var(--font-mono); font-size:.72rem; color:#75788F; width:22px; flex-shrink:0; }
  .lesson-row.done .num { color:var(--terracotta); }
  .lesson-row.done i { color:var(--terracotta); }
  .float-card { position:absolute; background:#fff; border-radius:14px; padding:14px 18px; box-shadow:0 16px 36px rgba(21,23,43,.16); animation:floatY 4s ease-in-out infinite; }
  @keyframes floatY { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }

  /* ── Section scaffolding ──────────────────────────────────── */
  .sec-title { font-family:var(--font-display); font-size:2rem; font-weight:600; color:var(--ink); margin-bottom:6px; letter-spacing:-.01em; }
  .sec-sub { color:var(--ink-soft); font-size:.95rem; }

  /* ── Category cards ───────────────────────────────────────── */
  .cat-card { border-radius:12px; padding:22px 18px; text-align:center; cursor:pointer; transition:all .22s; border:1px solid var(--line); text-decoration:none; display:block; background:#fff; }
  .cat-card:hover { transform:translateY(-4px); border-color:var(--terracotta); box-shadow:0 14px 30px rgba(21,23,43,.08); }
  .cat-icon { width:50px; height:50px; border-radius:11px; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:1.35rem; transition:transform .2s; }
  .cat-card:hover .cat-icon { transform:scale(1.1) rotate(-4deg); }

  /* ── Stat band ─────────────────────────────────────────────── */
  .stat-band { background:var(--ink); padding:64px 0; position:relative; }
  .stat-band .num { font-family:var(--font-display); font-size:2.2rem; font-weight:600; color:#fff; }
  .stat-band .lbl { font-size:.82rem; color:#9396AE; margin-top:4px; }

  /* ── Why-choose cards ──────────────────────────────────────── */
  .why-card { background:#fff; border:1px solid var(--line); border-radius:14px; padding:28px 24px; height:100%; transition:all .2s; }
  .why-card:hover { border-color:transparent; box-shadow:0 16px 32px rgba(21,23,43,.08); transform:translateY(-3px); }

  /* ── CTA ───────────────────────────────────────────────────── */
  .cta-section { background:var(--ink); padding:80px 0; position:relative; overflow:hidden; }
  .cta-section::before { content:''; position:absolute; right:-80px; top:-80px; width:320px; height:320px; border-radius:50%; background:radial-gradient(circle,rgba(232,99,58,.16),transparent 70%); }

  @media(max-width:991px){ .lesson-mock-wrap { margin-top:40px; } }
</style>
@endpush

@section('content')

{{-- ── HERO ────────────────────────────────────────────────────────── --}}
<section class="hero-section">
  <div class="container-xl">
    <div class="row align-items-center g-5">

      {{-- Left: Text --}}
      <div class="col-lg-6">
        <div class="eyebrow mb-3"><span class="ln"></span>{{ $heroBanner?->subtitle ?? 'Bangladesh\'s learning platform' }}</div>
        <h1 class="hero-title mb-4">
          @if($heroBanner)
            {!! nl2br(e($heroBanner->title)) !!}
          @else
            Learn a skill.<br>Teach yourself <em>everything</em>.
          @endif
        </h1>
        <p class="text-soft mb-4" style="font-size:1.08rem;line-height:1.7;max-width:480px">
          {{ $heroBanner?->description ?? 'Real instructors, real chapters, real progress. Pay by card, bKash, or Nagad — start the first lesson free.' }}
        </p>
        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="{{ $heroBanner?->button_link ?? route('courses.index') }}" class="btn btn-primary btn-lg px-5 py-3">
            {{ $heroBanner?->button_text ?? 'Browse courses' }} <i class="bx bx-right-arrow-alt ms-1"></i>
          </a>
          @guest
          <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4 py-3">
            <i class="bx bx-user-plus me-2 text-terracotta"></i>Join free
          </a>
          @endguest
        </div>
        <div class="row g-4" style="max-width:420px">
          @foreach([[$totalStats['courses'].'+','Courses'],[$totalStats['students'].'+','Students'],['4.8','Avg. rating']] as $s)
          <div class="col-4">
            <div class="hero-stat-n">{{ $s[0] }}</div>
            <div class="hero-stat-l">{{ $s[1] }}</div>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Right: signature lesson-card mockup, or admin's hero image/banners if uploaded --}}
      <div class="col-lg-6">
        <div class="position-relative lesson-mock-wrap" style="max-width:440px;margin-left:auto">

          @if($heroBanner?->image)
            {{-- Admin uploaded a custom hero image — respect it over the mockup --}}
            <img src="{{ $heroBanner->image_url }}" alt="{{ $heroBanner->title }}"
              class="w-100" style="border-radius:18px;max-height:340px;object-fit:cover;box-shadow:0 30px 60px -20px rgba(21,23,43,.3)">
          @else
            <div class="lesson-mock">
              <span class="chapter-tag">Chapter 02 — In progress</span>
              <h4>Building Your First API</h4>
              <div class="bar-track"><div class="bar-fill" style="width:64%"></div></div>
              <div class="d-flex justify-content-between mb-3" style="font-size:.74rem;color:#9396AE">
                <span>4 of 7 lessons</span><span>64%</span>
              </div>
              <div class="lesson-row done"><span class="num">01</span><i class="bx bx-check-circle"></i><span>Setting up routes</span></div>
              <div class="lesson-row done"><span class="num">02</span><i class="bx bx-check-circle"></i><span>Handling requests</span></div>
              <div class="lesson-row"><span class="num">03</span><i class="bx bx-play-circle" style="color:var(--terracotta)"></i><span>Authentication &amp; tokens</span></div>
              <div class="lesson-row"><span class="num">04</span><i class="bx bx-circle" style="color:#52546B"></i><span>Testing the endpoints</span></div>
            </div>
            <div class="float-card d-none d-md-flex align-items-center gap-2" style="top:-18px;right:-24px;animation-delay:.3s">
              <div style="width:34px;height:34px;border-radius:50%;background:var(--teal-light);color:var(--teal);display:flex;align-items:center;justify-content:center;font-size:1rem"><i class="bx bx-trophy"></i></div>
              <div>
                <div style="font-size:.78rem;font-weight:700;color:var(--ink)">Certificate ready</div>
                <div style="font-size:.68rem;color:var(--ink-soft)">After chapter 7</div>
              </div>
            </div>
            <div class="float-card d-none d-md-block" style="bottom:-16px;left:-28px;animation-delay:1.1s">
              <div class="d-flex align-items-center gap-2">
                <div style="width:26px;height:26px;border-radius:50%;background:var(--terracotta);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700">+5</div>
                <span style="font-size:.76rem;color:var(--ink-soft)">classmates online</span>
              </div>
            </div>
          @endif

        </div>

        {{-- Admin-controlled side/promo banners, shown beneath the mockup when present --}}
        @if($sideBanner || $promoBanner1 || $promoBanner2)
        <div class="row g-3 mt-4">
          @if($sideBanner)
          <div class="col-12">
            <div class="rounded-3 p-3 d-flex align-items-center justify-content-between gap-3" style="background:{{ $sideBanner->background_color ?? '#FBE7DE' }}">
              <div>
                <span class="badge mb-1" style="background:{{ $sideBanner->button_color ?? 'var(--terracotta)' }};color:#fff;border-radius:20px;font-size:.68rem">{{ $sideBanner->subtitle }}</span>
                <div class="fw-semibold" style="color:{{ $sideBanner->text_color ?? 'var(--ink)' }};font-size:1rem">{{ $sideBanner->title }}</div>
              </div>
              @if($sideBanner->button_text)
                <a href="{{ $sideBanner->button_link ?? '#' }}" class="btn btn-sm btn-dark-ink flex-shrink-0">{{ $sideBanner->button_text }}</a>
              @endif
            </div>
          </div>
          @endif
          @if($promoBanner1)
          <div class="col-6">
            <div class="rounded-3 p-3 h-100" style="background:{{ $promoBanner1->background_color ?? '#fff' }};border:1px solid var(--line)">
              <div class="fw-semibold small">{{ $promoBanner1->title }}</div>
              <div class="text-soft" style="font-size:.76rem">{{ Str::limit($promoBanner1->description,40) }}</div>
            </div>
          </div>
          @endif
          @if($promoBanner2)
          <div class="col-6">
            <div class="rounded-3 p-3 h-100" style="background:{{ $promoBanner2->background_color ?? '#fff' }};border:1px solid var(--line)">
              <div class="fw-semibold small">{{ $promoBanner2->title }}</div>
              <div class="text-soft" style="font-size:.76rem">{{ Str::limit($promoBanner2->description,40) }}</div>
            </div>
          </div>
          @endif
        </div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- ── CATEGORIES ───────────────────────────────────────────────────── --}}
<section class="py-5" style="background:var(--paper-dim)">
  <div class="container-xl">
    <div class="text-center mb-5 reveal">
      <div class="eyebrow justify-content-center mb-2"><span class="ln"></span>Browse topics<span class="ln"></span></div>
      <h2 class="sec-title">Where will you start?</h2>
      <p class="sec-sub">{{ $categories->count() }} categories, hundreds of chapters inside</p>
    </div>
    <div class="row g-3">
      @foreach($categories as $cat)
      <div class="col-6 col-md-3 reveal" style="transition-delay:{{ $loop->index*55 }}ms">
        <a href="{{ route('category.courses',$cat->slug) }}" class="cat-card">
          <div class="cat-icon" style="background:{{ $cat->color ?? '#E8633A' }}1a;color:{{ $cat->color ?? '#E8633A' }}">
            <i class="{{ $cat->icon ?? 'bx bx-book' }}"></i>
          </div>
          <div class="fw-semibold text-ink small mb-1">{{ $cat->name }}</div>
          <div class="text-soft" style="font-size:.75rem">{{ $cat->courses_count }} courses</div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── FEATURED COURSES ─────────────────────────────────────────────── --}}
@if($featuredCourses->count())
<section class="py-5">
  <div class="container-xl">
    <div class="d-flex align-items-end justify-content-between mb-4 reveal">
      <div>
        <div class="eyebrow mb-2"><span class="ln"></span>Top picks</div>
        <h2 class="sec-title mb-0">Featured courses</h2>
      </div>
      <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm">All courses <i class="bx bx-right-arrow-alt ms-1"></i></a>
    </div>
    <div class="row g-4">
      @foreach($featuredCourses as $course)
        @include('frontend.partials.course-card',compact('course'))
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ── STATS BAND ───────────────────────────────────────────────────── --}}
<section class="stat-band">
  <div class="container-xl">
    <div class="row g-4 text-center">
      @foreach([[$totalStats['courses'].'+','Expert courses'],[$totalStats['students'].'+','Students learning'],['4.8 / 5','Average rating'],['100%','Certificates verified']] as $s)
      <div class="col-6 col-md-3 reveal" style="transition-delay:{{ $loop->index*80 }}ms">
        <div class="num">{{ $s[0] }}</div>
        <div class="lbl">{{ $s[1] }}</div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── LATEST COURSES ───────────────────────────────────────────────── --}}
@if($latestCourses->count())
<section class="py-5" style="background:var(--paper-dim)">
  <div class="container-xl">
    <div class="d-flex align-items-end justify-content-between mb-4 reveal">
      <div>
        <div class="eyebrow mb-2"><span class="ln"></span>Just added</div>
        <h2 class="sec-title mb-0">Latest courses</h2>
      </div>
      <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm">See all <i class="bx bx-right-arrow-alt ms-1"></i></a>
    </div>
    <div class="row g-4">
      @foreach($latestCourses as $course)
        @include('frontend.partials.course-card',compact('course'))
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ── FREE COURSES ─────────────────────────────────────────────────── --}}
@if($freeCourses->count())
<section class="py-5">
  <div class="container-xl">
    <div class="d-flex align-items-end justify-content-between mb-4 reveal">
      <div>
        <div class="eyebrow mb-2" style="color:var(--teal)"><span class="ln" style="background:var(--teal)"></span>No cost</div>
        <h2 class="sec-title mb-0">Free courses</h2>
      </div>
      <a href="{{ route('courses.index','price=free') }}" class="btn btn-outline-primary btn-sm" style="color:var(--teal)!important;border-color:var(--teal)!important">All free <i class="bx bx-right-arrow-alt ms-1"></i></a>
    </div>
    <div class="row g-4">
      @foreach($freeCourses as $course)
        @include('frontend.partials.course-card',compact('course'))
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ── WHY CHOOSE US ─────────────────────────────────────────────────── --}}
<section class="py-5" style="background:var(--paper-dim)">
  <div class="container-xl">
    <div class="text-center mb-5 reveal">
      <div class="eyebrow justify-content-center mb-2"><span class="ln"></span>Why learn here<span class="ln"></span></div>
      <h2 class="sec-title">Built for finishing, not just starting</h2>
    </div>
    <div class="row g-4">
      @foreach([
        ['bx-video','HD video, any device','Every lesson streams from YouTube, Vimeo, or our own player — pick up exactly where you left off.','#E8633A'],
        ['bx-credit-card','Pay your way','Card, bKash, or Nagad. No hidden fees, instant access the moment payment clears.','#0F6B5C'],
        ['bx-badge-check','Real certificates','Finish every chapter and get a certificate that names the course and your instructor.','#C99A3B'],
        ['bx-support','Instructors who answer','Ask questions on any lesson — our instructors actually reply.','#15172B'],
      ] as $f)
      <div class="col-sm-6 col-lg-3 reveal" style="transition-delay:{{ $loop->index*80 }}ms">
        <div class="why-card">
          <div class="mb-3 d-flex align-items-center justify-content-center" style="width:54px;height:54px;border-radius:13px;background:{{ $f[3] }}18;color:{{ $f[3] }};font-size:1.5rem">
            <i class="bx {{ $f[0] }}"></i>
          </div>
          <h5 class="fw-semibold mb-2 text-ink" style="font-size:1.05rem">{{ $f[1] }}</h5>
          <p class="text-soft small mb-0" style="line-height:1.6">{{ $f[2] }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ── CTA ──────────────────────────────────────────────────────────── --}}
<section class="cta-section">
  <div class="container-xl text-center reveal position-relative">
    <h2 class="font-display" style="font-size:clamp(1.9rem,4vw,2.6rem);font-weight:600;color:#fff;margin-bottom:14px">Your first chapter is free.</h2>
    <p style="color:#9396AE;font-size:1.02rem;max-width:460px;margin:0 auto 32px;line-height:1.7">Join {{ number_format($totalStats['students']) }}+ students already learning on {{ \App\Models\Setting::get('site_name','Learnify') }}.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 py-3">Start for free</a>
      <a href="{{ route('courses.index') }}" class="btn btn-lg px-5 py-3" style="border:1.5px solid rgba(255,255,255,.25);color:#fff;background:transparent">Browse courses</a>
    </div>
  </div>
</section>

@endsection
