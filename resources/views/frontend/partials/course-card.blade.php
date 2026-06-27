<div class="col-6 col-lg-3">
    <div class="c-card reveal">
        <div class="c-img-wrap">
            <a href="{{ route('courses.show', $course->slug) }}" class="d-block">
                <img src="{{ $course->thumbnail_url }}" class="c-img" alt="{{ $course->title }}" loading="lazy">
            </a>
            {{-- Badges --}}
            @if ($course->is_free)
                <span class="badge position-absolute"
                    style="top:8px;right:8px;background:var(--teal);color:#fff;border-radius:6px;font-size:.66rem;padding:4px 9px;font-weight:600">Free</span>
            @elseif($course->discount_price)
                <span class="badge position-absolute"
                    style="top:8px;right:8px;background:var(--terracotta);color:#fff;border-radius:6px;font-size:.66rem;padding:4px 9px;font-weight:600">-{{ $course->discount_percent }}%</span>
            @endif
            <span class="badge position-absolute text-capitalize"
                style="top:8px;left:8px;background:rgba(21,23,43,.78);color:#fff;border-radius:6px;font-size:.66rem;padding:4px 9px;font-weight:500">
                {{ str_replace('_', ' ', $course->level) }}
            </span>
            {{-- Wishlist btn — class/data-id kept exactly as the layout's JS expects --}}
            @auth
                <button class="wl-btn position-absolute" data-id="{{ $course->id }}"
                    style="bottom:8px;right:8px;background:rgba(255,255,255,.95);border:none;border-radius:50%;width:30px;height:30px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(21,23,43,.18)">
                    <i class="bx {{ auth()->user()->isWishlisted($course->id) ? 'bxs-heart' : 'bx-heart' }}"
                        style="font-size:.9rem;color:{{ auth()->user()->isWishlisted($course->id) ? '#E8633A' : '#A39C89' }}"></i>

                </button>
            @endauth
        </div>

        <div class="p-3 d-flex flex-column flex-grow-1">
            {{-- Category badge --}}
            @if ($course->category)
                <a href="{{ route('category.courses', $course->category->slug) }}"
                    class="text-decoration-none d-block mb-2">
                    <span class="badge"
                        style="background:{{ $course->category->color ?? '#E8633A' }}16;color:{{ $course->category->color ?? '#E8633A' }};border-radius:6px;font-size:.66rem;padding:3px 8px;font-weight:600">{{ $course->category->name }}</span>
                </a>
            @endif

            {{-- Title --}}
            <h6 class="fw-semibold mb-2 flex-grow-1 text-ink"
                style="font-size:.9rem;line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
                <a href="{{ route('courses.show', $course->slug) }}"
                    class="text-ink text-decoration-none">{{ $course->title }}</a>
            </h6>

            {{-- Instructor --}}
            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="{{ $course->instructor?->avatar_url }}" class="rounded-circle" width="18" height="18"
                    style="object-fit:cover"
                    onerror="this.src='https://ui-avatars.com/api/?name=I&size=18&color=E8633A&background=FBE7DE'">
                <small class="text-soft"
                    style="font-size:.72rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $course->instructor?->name }}</small>
            </div>

            {{-- Rating --}}
            @if ($course->rating > 0)
                <div class="d-flex align-items-center gap-1 mb-2">
                    <span class="fw-bold"
                        style="font-size:.78rem;color:var(--gold)">{{ number_format($course->rating, 1) }}</span>
                    <div class="rating-s">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bx bx{{ $i <= $course->rating ? 's' : '' }}-star"></i>
                        @endfor
                    </div>
                    <small class="text-soft" style="font-size:.7rem">({{ $course->reviews_count }})</small>
                    <small class="text-soft ms-auto" style="font-size:.7rem"><i class="bx bx-user"
                            style="font-size:.75rem"></i> {{ number_format($course->enrollments_count) }}</small>
                </div>
            @endif

            {{-- Price + Duration --}}
            <div class="d-flex align-items-center justify-content-between mt-auto pt-2"
                style="border-top:1px solid var(--line)">
                <div>
                    @if ($course->is_free)
                        <span class="fw-bold" style="font-size:.9rem;color:var(--teal)">Free</span>
                    @else
                        <span class="fw-bold font-display"
                            style="font-size:.95rem;color:var(--ink)">৳{{ number_format($course->effective_price) }}</span>
                        @if ($course->discount_price)
                            <small class="text-soft text-decoration-line-through ms-1"
                                style="font-size:.75rem">৳{{ number_format($course->price) }}</small>
                        @endif
                    @endif
                </div>
                <small class="text-soft" style="font-size:.72rem"><i class="bx bx-time" style="font-size:.8rem"></i>
                    {{ $course->formatted_duration }}</small>
            </div>
        </div>
    </div>
</div>
