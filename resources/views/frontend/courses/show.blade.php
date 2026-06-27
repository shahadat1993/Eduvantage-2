@extends('frontend.layouts.app')
@section('title', $course->title)
@section('meta_description', $course->short_description)

@push('styles')
    <style>
        .course-hero {
            background: var(--ink);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }

        .course-hero::before {
            content: '';
            position: absolute;
            left: -100px;
            bottom: -140px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232, 99, 58, .14), transparent 70%);
        }

        .course-hero h1 {
            font-family: var(--font-display);
            color: #fff;
            font-size: clamp(1.6rem, 3vw, 2.3rem);
            font-weight: 600;
            line-height: 1.25;
        }

        .course-hero p {
            color: #A9ACC4;
            font-size: 1rem;
            line-height: 1.7;
        }

        .sticky-card {
            position: sticky;
            top: 90px;
        }

        .enroll-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(21, 23, 43, .16);
            border: 1px solid var(--line);
        }

        .enroll-card .price {
            font-family: var(--font-display);
            font-size: 2.1rem;
            font-weight: 600;
            color: var(--ink);
        }

        .enroll-card .old-price {
            font-size: 1.05rem;
            text-decoration: line-through;
            color: #B8B0A0;
        }

        .tab-nav {
            border-bottom: 1px solid var(--line);
            margin-bottom: 28px;
        }

        .tab-nav .tab-btn {
            background: none;
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            color: var(--ink-soft);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            transition: all .2s;
            font-size: .92rem;
        }

        .tab-nav .tab-btn.active {
            color: var(--terracotta-dark);
            border-bottom-color: var(--terracotta);
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Curriculum — numbered chapters, genuinely sequential content */
        .module-header {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 16px 20px;
            cursor: pointer;
            transition: all .2s;
            margin-bottom: 8px;
        }

        .module-header:hover {
            border-color: var(--terracotta);
        }

        .module-header.open {
            border-color: var(--terracotta);
            background: #FFF8F5;
        }

        .module-num {
            font-family: var(--font-mono);
            font-size: .78rem;
            color: var(--terracotta-dark);
            font-weight: 700;
            flex-shrink: 0;
        }

        .module-videos {
            border: 1px solid var(--line);
            border-top: none;
            border-radius: 0 0 10px 10px;
            margin-top: -8px;
            margin-bottom: 8px;
            overflow: hidden;
        }

        .video-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            border-bottom: 1px solid var(--paper-dim);
            transition: background .15s;
        }

        .video-row:last-child {
            border-bottom: none;
        }

        .video-row:hover {
            background: var(--paper-dim);
        }

        .preview-tag {
            background: var(--teal-light);
            color: var(--teal);
            border-radius: 6px;
            padding: 2px 10px;
            font-size: .7rem;
            font-weight: 700;
        }

        .lock-icon {
            color: #C9C1AE;
            font-size: 1.1rem;
        }

        /* Features list */
        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid var(--paper-dim);
            font-size: .9rem;
            color: var(--ink-soft);
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        /* Rating bars */
        .rating-bar {
            height: 8px;
            border-radius: 10px;
            background: var(--paper-dim);
            flex: 1;
            overflow: hidden;
        }

        .rating-bar-fill {
            height: 100%;
            border-radius: 10px;
            background: var(--gold);
        }

        /* Instructor card */
        .instructor-card {
            background: var(--paper-dim);
            border-radius: 14px;
            padding: 24px;
        }

        /* Wishlist btn */
        .wishlist-toggle {
            background: none;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            color: var(--ink-soft);
            width: 100%;
        }

        .wishlist-toggle:hover,
        .wishlist-toggle.active {
            border-color: var(--terracotta);
            color: var(--terracotta-dark);
            background: #FFF5F1;
        }
    </style>
@endpush

@section('content')
    {{-- ── HERO ────────────────────────────────────────────────────────── --}}
    <div class="course-hero">
        <div class="container">
            <div class="row align-items-start g-4">
                <div class="col-lg-8">
                    {{-- Category breadcrumb --}}
                    <nav class="mb-3">
                        <a href="{{ route('courses.index') }}"
                            style="color:#9396AE;text-decoration:none;font-size:.85rem">Courses</a>
                        <span style="color:#52546B;margin:0 8px">›</span>
                        <a href="{{ route('category.courses', $course->category->slug) }}"
                            style="color:#E8633A;text-decoration:none;font-size:.85rem">{{ $course->category->name }}</a>
                    </nav>

                    <h1>{{ $course->title }}</h1>

                    @if ($course->short_description)
                        <p class="mt-3 mb-4">{{ $course->short_description }}</p>
                    @endif

                    {{-- Rating & Meta --}}
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        @if ($course->rating > 0)
                            <div class="d-flex align-items-center gap-1">
                                <span style="color:#C99A3B;font-weight:800">{{ number_format($course->rating, 1) }}</span>
                                <div style="color:#C99A3B">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bx bx{{ $i <= $course->rating ? 's' : '' }}-star" style="font-size:.9rem"></i>
                                    @endfor
                                </div>
                                <span style="color:#9396AE;font-size:.85rem">({{ number_format($course->reviews_count) }}
                                    reviews)</span>
                            </div>
                        @endif
                        <span style="color:#9396AE;font-size:.85rem"><i
                                class="bx bx-group me-1"></i>{{ number_format($course->enrolled_count) }} students</span>
                        <span style="color:#9396AE;font-size:.85rem"><i
                                class="bx bx-time me-1"></i>{{ $course->formatted_duration }}</span>
                        <span style="color:#9396AE;font-size:.85rem"><i
                                class="bx bx-play-circle me-1"></i>{{ $course->total_lectures }} lessons</span>
                        <span style="color:#9396AE;font-size:.85rem;text-transform:capitalize"><i
                                class="bx bx-bar-chart-alt me-1"></i>{{ str_replace('_', ' ', $course->level) }}</span>
                    </div>

                    {{-- Instructor --}}
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $course->instructor?->avatar_url }}" class="rounded-circle" width="36"
                            height="36" style="object-fit:cover;border:2px solid #E8633A">
                        <div>
                            <span style="color:#9396AE;font-size:.85rem">Instructor: </span>
                            <span
                                style="color:#fff;font-weight:600;font-size:.9rem">{{ $course->instructor?->name }}</span>
                        </div>
                    </div>

                    {{-- Badges --}}
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        @if ($course->is_featured)
                            <span class="badge"
                                style="background:#C99A3B20;color:#C99A3B;border-radius:6px;padding:5px 14px"><i
                                    class="bx bx-star me-1"></i>Bestseller</span>
                        @endif
                        @if ($course->certificate)
                            <span class="badge"
                                style="background:#0F6B5C20;color:#0F6B5C;border-radius:6px;padding:5px 14px"><i
                                    class="bx bx-badge-check me-1"></i>Certificate</span>
                        @endif
                        @if ($course->is_free)
                            <span class="badge"
                                style="background:#0F6B5C20;color:#0F6B5C;border-radius:6px;padding:5px 14px"><i
                                    class="bx bx-gift me-1"></i>Free Course</span>
                        @endif
                        <span class="badge"
                            style="background:#15172B12;color:#15172B;border-radius:6px;padding:5px 14px"><i
                                class="bx bx-globe me-1"></i>{{ $course->language }}</span>
                    </div>
                </div>

                {{-- Desktop enroll card --}}
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="sticky-card">
                        @include('frontend.courses.partials.enroll-card')
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── CONTENT ──────────────────────────────────────────────────────── --}}
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">

                {{-- Tab Navigation --}}
                <div class="tab-nav d-flex gap-0">
                    <button class="tab-btn active" onclick="switchTab('overview',this)">Overview</button>
                    <button class="tab-btn" onclick="switchTab('curriculum',this)">Curriculum</button>
                    <button class="tab-btn" onclick="switchTab('instructor',this)">Instructor</button>
                    @if ($course->reviews->count() > 0)
                        <button class="tab-btn" onclick="switchTab('reviews',this)">Reviews
                            ({{ $course->reviews->count() }})</button>
                    @endif
                </div>

                {{-- OVERVIEW TAB --}}
                <div id="tab-overview" class="tab-pane active">
                    {{-- What you'll learn --}}
                    @if ($course->what_you_learn && count($course->what_you_learn) > 0)
                        <div class="card border-0 shadow-sm mb-4"
                            style="border-radius:14px;background:#f8f8ff;border:1px solid #e8e8f5!important">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-4"><i class="bx bx-target-lock me-2 text-primary"></i>What You'll
                                    Learn</h4>
                                <div class="row g-2">
                                    @foreach ($course->what_you_learn as $item)
                                        <div class="col-sm-6">
                                            <div class="d-flex align-items-start gap-2">
                                                <i class="bx bx-check-circle text-success mt-1 flex-shrink-0"
                                                    style="font-size:1.1rem"></i>
                                                <span style="font-size:.9rem">{{ $item }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Description --}}
                    @if ($course->description)
                        <div class="mb-4">
                            <h4 class="fw-bold mb-3">Course Description</h4>
                            <div style="font-size:.95rem;line-height:1.8;color:#555">{!! $course->description !!}</div>
                        </div>
                    @endif

                    {{-- Requirements --}}
                    @if ($course->requirements && count($course->requirements) > 0)
                        <div class="mb-4">
                            <h4 class="fw-bold mb-3">Requirements</h4>
                            <ul class="mb-0" style="padding-left:20px">
                                @foreach ($course->requirements as $req)
                                    <li class="mb-2" style="font-size:.95rem;color:#555">{{ $req }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                {{-- CURRICULUM TAB --}}
                <div id="tab-curriculum" class="tab-pane">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h4 class="fw-bold mb-1">Course Curriculum</h4>
                            <p class="text-muted small mb-0">{{ $course->modules->count() }} sections ·
                                {{ $course->total_lectures }} lessons · {{ $course->formatted_duration }} total</p>
                        </div>
                        <button onclick="expandAll()" class="btn btn-sm btn-outline-primary"
                            style="border-radius:8px">Expand All</button>
                    </div>

                    @foreach ($course->modules as $module)
                        <div class="module-header d-flex align-items-center justify-content-between"
                            onclick="toggleModule({{ $module->id }},this)">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bx bx-chevron-right module-arrow"
                                    style="font-size:1.2rem;color:#E8633A;transition:transform .2s"></i>
                                <div>
                                    <div class="fw-bold">{{ $module->title }}</div>
                                    @if ($module->description)
                                        <div class="text-muted small">{{ $module->description }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="text-muted small text-end flex-shrink-0">
                                <div>{{ $module->videos->count() }} lessons</div>
                                <div>{{ $module->formatted_duration }}</div>
                            </div>
                        </div>

                        <div id="module-{{ $module->id }}" class="module-videos" style="display:none">
                            @foreach ($module->videos as $video)
                                <div class="video-row">
                                    {{-- Play/Lock icon --}}
                                    <div class="flex-shrink-0">
                                        @if ($video->is_preview || $enrolled)
                                            <i class="bx bx-play-circle" style="font-size:1.3rem;color:#E8633A"></i>
                                        @else
                                            <i class="bx bx-lock-alt lock-icon"></i>
                                        @endif
                                    </div>

                                    {{-- Info --}}
                                    <div class="flex-grow-1 min-w-0">
                                        <div
                                            style="font-size:.9rem;font-weight:{{ $video->is_preview || $enrolled ? '500' : '400' }};color:{{ $video->is_preview || $enrolled ? '#15172B' : '#A39C89' }}">
                                            {{ $video->title }}
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <span class="text-muted" style="font-size:.75rem"><i
                                                    class="bx bx-{{ $video->video_type === 'youtube' ? 'logo-youtube' : ($video->video_type === 'vimeo' ? 'logo-vimeo' : ($video->video_type === 'upload' ? 'cloud-upload' : 'link')) }} me-1"></i>{{ ucfirst($video->video_type) }}</span>
                                            @if ($video->is_preview)
                                                <span class="preview-tag">Free Preview</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Duration & action --}}
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        @if ($video->is_preview && !$enrolled)
                                            <a href="{{ route('courses.show', $course->slug) }}#preview-{{ $video->id }}"
                                                onclick="playPreview({{ $video->id }},'{{ $video->embed_url }}','{{ $video->video_type }}')"
                                                class="btn btn-sm"
                                                style="border-radius:8px;font-size:.75rem;padding:3px 10px;border:1.5px solid var(--teal);color:var(--teal)">Preview</a>
                                        @elseif($enrolled)
                                            <a href="{{ route('student.video', [$course->slug, $video->id]) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                style="border-radius:8px;font-size:.75rem;padding:3px 10px">Watch</a>
                                        @endif
                                        <span class="text-muted"
                                            style="font-size:.8rem">{{ $video->formatted_duration }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- Preview Modal --}}
                    <div class="modal fade" id="previewModal" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none">
                                <div class="modal-header border-0" style="background:#1a1c2e">
                                    <h5 class="modal-title text-white fw-bold" id="previewModalTitle">Preview</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        onclick="stopPreview()"></button>
                                </div>
                                <div class="modal-body p-0" style="background:#000">
                                    <div class="ratio ratio-16x9">
                                        <iframe id="previewFrame" src="" allowfullscreen
                                            style="border:none"></iframe>
                                        <video id="previewVideo" controls style="width:100%;display:none"></video>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- INSTRUCTOR TAB --}}
                <div id="tab-instructor" class="tab-pane">
                    @if ($course->instructor)
                        <div class="instructor-card">
                            <div class="d-flex align-items-start gap-4 mb-4">
                                <img src="{{ $course->instructor->avatar_url }}" class="rounded-circle flex-shrink-0"
                                    width="80" height="80" style="object-fit:cover;border:3px solid #f0f0ff">
                                <div>
                                    <h4 class="fw-bold mb-1">{{ $course->instructor->name }}</h4>
                                    @if ($course->instructor->bio)
                                        <p class="text-muted mb-2" style="font-size:.9rem">{{ $course->instructor->bio }}
                                        </p>
                                    @endif
                                    <div class="d-flex flex-wrap gap-3 text-muted small">
                                        <span><i
                                                class="bx bx-book-open me-1 text-primary"></i>{{ $course->instructor->courses()->count() }}
                                            Courses</span>
                                        <span><i
                                                class="bx bx-user me-1 text-primary"></i>{{ $course->instructor->enrollments()->count() ?? 0 }}
                                            Students</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- REVIEWS TAB --}}
                <div id="tab-reviews" class="tab-pane">
                    @if ($course->reviews->count() > 0)
                        {{-- Rating summary --}}
                        <div class="d-flex align-items-center gap-4 mb-5 p-4 rounded-3" style="background:#fafafa">
                            <div class="text-center flex-shrink-0">
                                <div style="font-size:4rem;font-weight:800;color:#C99A3B;line-height:1">
                                    {{ number_format($course->rating, 1) }}</div>
                                <div style="color:#C99A3B">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bx bx{{ $i <= $course->rating ? 's' : '' }}-star"></i>
                                    @endfor
                                </div>
                                <div class="text-muted small mt-1">Course Rating</div>
                            </div>
                            <div class="flex-grow-1">
                                @for ($stars = 5; $stars >= 1; $stars--)
                                    @php
                                        $cnt = $course->reviews->where('rating', $stars)->count();
                                        $pct = $course->reviews->count() > 0 ? ($cnt / $course->reviews->count()) * 100 : 0;
                                    @endphp
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="rating-bar">
                                            <div class="rating-bar-fill" style="width:{{ $pct }}%"></div>
                                        </div>
                                        <div style="color:#C99A3B;font-size:.8rem;flex-shrink:0">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bx bx{{ $i <= $stars ? 's' : '' }}-star"></i>
                                            @endfor
                                        </div>
                                        <span class="text-muted flex-shrink-0"
                                            style="font-size:.8rem;min-width:28px">{{ round($pct) }}%</span>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        {{-- Review list --}}
                        @foreach ($course->reviews->take(10) as $review)
                            <div class="d-flex gap-3 mb-4 pb-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <img src="{{ $review->user?->avatar_url }}" class="rounded-circle flex-shrink-0"
                                    width="48" height="48" style="object-fit:cover">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="fw-bold">{{ $review->user?->name }}</span>
                                        <div style="color:#C99A3B;font-size:.85rem">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bx bx{{ $i <= $review->rating ? 's' : '' }}-star"></i>
                                            @endfor
                                        </div>
                                        <span class="text-muted small">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if ($review->comment)
                                        <p class="text-muted mb-0" style="font-size:.9rem;line-height:1.6">
                                            {{ $review->comment }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bx bx-star d-block mb-2" style="font-size:3rem;color:#ddd"></i>
                            <p>No reviews yet. Be the first to review!</p>
                        </div>
                    @endif

                    {{-- Leave review --}}
                    @if ($enrolled)
                        <div class="card border-0 shadow-sm mt-4" style="border-radius:14px">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Share Your Experience</h5>
                                <form action="{{ route('review.store', $course->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Rating</label>
                                        <div class="d-flex gap-2 flex-wrap">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="rating"
                                                        value="{{ $i }}" id="rate{{ $i }}"
                                                        required>
                                                    <label class="form-check-label" for="rate{{ $i }}">
                                                        <span style="color:#C99A3B">{{ str_repeat('⭐', $i) }}</span>
                                                    </label>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Comment</label>
                                        <textarea name="comment" class="form-control" rows="4"
                                            placeholder="Share what you learned and how it helped you..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary px-5" style="border-radius:10px">Submit
                                        Review</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Mobile enroll card --}}
            <div class="col-lg-4 d-lg-none">
                @include('frontend.courses.partials.enroll-card')
            </div>

            {{-- Related courses --}}
            @if ($related->count() > 0)
                <div class="col-12">
                    <h4 class="fw-bold mb-4">Related Courses</h4>
                    <div class="row g-4">
                        @foreach ($related as $rc)
                            @include('frontend.partials.course-card', ['course' => $rc])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

{{-- Single shared payment modal — rendered ONCE regardless of how many
     enroll-card includes are on the page (desktop sidebar + mobile section) --}}
@include('frontend.courses.partials.payment-modal')

@push('scripts')
    <script>
        // ── Tab switching ──────────────────────────────────────────────
        function switchTab(id, btn) {
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + id).classList.add('active');
            btn.classList.add('active');
        }

        // ── Curriculum accordion ───────────────────────────────────────
        function toggleModule(id, header) {
            const panel = document.getElementById('module-' + id);
            const arrow = header.querySelector('.module-arrow');
            const isOpen = panel.style.display !== 'none';
            panel.style.display = isOpen ? 'none' : 'block';
            header.classList.toggle('open', !isOpen);
            arrow.style.transform = isOpen ? '' : 'rotate(90deg)';
        }

        function expandAll() {
            document.querySelectorAll('[id^="module-"]').forEach(p => p.style.display = 'block');
            document.querySelectorAll('.module-header').forEach(h => {
                h.classList.add('open');
                h.querySelector('.module-arrow').style.transform = 'rotate(90deg)';
            });
        }

        // Auto-open first module
        document.addEventListener('DOMContentLoaded', () => {
            const first = document.querySelector('.module-header');
            if (first) first.click();
        });

        // ── Preview modal ──────────────────────────────────────────────
        function playPreview(videoId, embedUrl, type) {
            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            const frame = document.getElementById('previewFrame');
            const vid = document.getElementById('previewVideo');

            if (type === 'upload') {
                frame.style.display = 'none';
                vid.style.display = 'block';
                vid.src = embedUrl;
                vid.play();
            } else {
                vid.style.display = 'none';
                frame.style.display = 'block';
                frame.src = embedUrl;
            }
            modal.show();
        }

        function stopPreview() {
            document.getElementById('previewFrame').src = '';
            const vid = document.getElementById('previewVideo');
            vid.pause();
            vid.src = '';
        }

        // Wishlist toggle + payment modal logic now live in payment-modal.blade.php
        // (included once below, shared by both desktop and mobile enroll cards)
    </script>
@endpush
