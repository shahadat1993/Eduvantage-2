@extends('frontend.layouts.app')
@section('title', $video->title . ' — ' . $course->title)

@push('styles')
    <style>
        body {
            background: #0F1020;
        }

        .lnav {
            background: #15172B !important;
            border-bottom: 1px solid #2A2C45 !important;
        }

        .l-brand,
        .l-brand .dot {
            color: #fff !important;
        }

        .lnav-link {
            color: #A9ACC4 !important;
        }

        .lfooter {
            display: none;
        }

        /* Watch layout */
        .watch-wrap {
            display: grid;
            grid-template-columns: 1fr 340px;
            min-height: calc(100vh - 64px);
        }

        @media(max-width:991px) {
            .watch-wrap {
                grid-template-columns: 1fr;
            }

            .watch-sidebar {
                max-height: 400px;
                order: 2;
            }

            .watch-main {
                order: 1;
            }
        }

        /* Player */
        .player-area {
            background: #000;
        }

        .player-container {
            width: 100%;
            background: #000;
            aspect-ratio: 16/9;
            position: relative;
        }

        .player-container iframe,
        .player-container video {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        /* Meta */
        .video-meta {
            background: #15172B;
            padding: 20px 24px;
            border-bottom: 1px solid #2A2C45;
        }

        .video-meta h4 {
            font-family: var(--font-display);
            color: #fff;
            font-weight: 600;
            margin-bottom: 4px;
        }

        /* Sidebar */
        .watch-sidebar {
            background: #100F1F;
            border-left: 1px solid #2A2C45;
            overflow-y: auto;
        }

        .sidebar-head {
            padding: 14px 16px;
            border-bottom: 1px solid #2A2C45;
            background: #15172B;
        }

        .sidebar-head h6 {
            color: #fff;
            margin: 0;
            font-weight: 700;
            font-size: .875rem;
        }

        .module-label {
            padding: 10px 16px 6px;
            font-family: var(--font-mono);
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #E8633A;
            background: #15172B;
            border-bottom: 1px solid #2A2C45;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-bottom: 1px solid #1D1E33;
            text-decoration: none;
            transition: background .15s;
        }

        .sidebar-item:hover {
            background: #1D1E33;
        }

        .sidebar-item.active {
            background: #2A1F1A;
            border-left: 3px solid #E8633A;
        }

        .sidebar-item.completed .s-check {
            color: #3AA98C;
        }

        .s-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #2A2C45;
            color: #9396AE;
            font-size: .72rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-family: var(--font-mono);
        }

        .sidebar-item.active .s-num {
            background: #E8633A;
            color: #fff;
        }

        .sidebar-item.completed .s-num {
            background: #3AA98C20;
            color: #3AA98C;
        }

        .s-thumb {
            width: 72px;
            height: 46px;
            border-radius: 6px;
            object-fit: cover;
            flex-shrink: 0;
            background: #2A2C45;
        }

        .s-title {
            font-size: .8rem;
            color: #C7C9D9;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .sidebar-item.active .s-title {
            color: #fff;
            font-weight: 600;
        }

        .s-dur {
            font-size: .7rem;
            color: #6A6D87;
            margin-top: 2px;
            font-family: var(--font-mono);
        }

        .s-check {
            font-size: .95rem;
            flex-shrink: 0;
            color: #2A2C45;
        }

        /* Progress bar */
        .watch-progress {
            height: 3px;
            background: #E8633A;
            position: absolute;
            bottom: 0;
            left: 0;
            transition: width .5s;
        }

        /* Nav buttons */
        .nav-btn {
            background: #2A2C45;
            color: #C7C9D9;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-btn:hover {
            background: #E8633A;
            color: #fff;
        }

        .nav-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        /* Completed badge */
        .completed-badge {
            background: #3AA98C20;
            color: #3AA98C;
            border-radius: 6px;
            padding: 4px 12px;
            font-size: .78rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="watch-wrap">

        {{-- ── MAIN VIDEO AREA ── --}}
        <div class="watch-main d-flex flex-column">

            {{-- Player --}}
            <div class="player-area">
                <div class="player-container">
                    @if ($video->video_type === 'youtube' && $video->youtube_id)
                        <iframe id="ytPlayer"
                            src="https://www.youtube.com/embed/{{ $video->youtube_id }}?enablejsapi=1&rel=0&modestbranding=1&autoplay=1"
                            allowfullscreen
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
                        </iframe>
                    @elseif($video->video_type === 'vimeo' && $video->vimeo_id)
                        <iframe id="vimeoPlayer"
                            src="https://player.vimeo.com/video/{{ $video->vimeo_id }}?autoplay=1&title=0&byline=0&portrait=0"
                            allowfullscreen allow="autoplay; fullscreen; picture-in-picture">
                        </iframe>
                    @elseif($video->video_type === 'upload' && $video->video_path)
                        <video id="localPlayer" controls autoplay controlsList="nodownload"
                            style="width:100%;height:100%;background:#000;display:block" oncontextmenu="return false">
                            <source src="{{ asset('uploads/videos/' . $video->video_path) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @elseif($video->video_type === 'external' && $video->video_url)
                        @php $extUrl = $video->video_url; @endphp
                        @if (Str::contains($extUrl, ['youtube.com', 'youtu.be']))
                            @php $ytId = \App\Models\Video::extractYoutubeId($extUrl); @endphp
                            <iframe
                                src="https://www.youtube.com/embed/{{ $ytId }}?rel=0&modestbranding=1&autoplay=1"
                                allowfullscreen allow="autoplay"></iframe>
                        @else
                            <video controls autoplay style="width:100%;height:100%;background:#000">
                                <source src="{{ $extUrl }}">
                            </video>
                        @endif
                    @else
                        <div
                            style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#0F1020;flex-direction:column;gap:12px">
                            <i class="bx bx-error-circle" style="font-size:3rem;color:#C94F2B"></i>
                            <p style="color:#9396AE">Video source not available</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Video meta --}}
            <div class="video-meta flex-grow-1">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div class="flex-grow-1 min-w-0">
                        <h4 class="mb-1">{{ $video->title }}</h4>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <span style="color:#9396AE;font-size:.85rem">
                                <i class="bx bx-book-open me-1" style="color:#E8633A"></i>
                                {{ $course->title }}
                            </span>
                            <span style="color:#6A6D87">›</span>
                            <span style="color:#9396AE;font-size:.85rem">{{ $module->title }}</span>
                            @if ($video->duration_seconds > 0)
                                <span style="color:#6A6D87">·</span>
                                <span style="color:#9396AE;font-size:.85rem"><i
                                        class="bx bx-time me-1"></i>{{ $video->formatted_duration }}</span>
                            @endif
                        </div>
                        @if ($video->description)
                            <p class="mt-2 mb-0" style="color:#9396AE;font-size:.875rem;line-height:1.6">
                                {{ $video->description }}</p>
                        @endif
                    </div>

                    {{-- Progress & nav --}}
                    <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                        {{-- Completion status --}}
                        <div id="completionStatus">
                            @if ($progress && $progress->completed)
                                <span class="completed-badge"><i class="bx bx-check-circle"></i> Completed</span>
                            @else
                                <span style="color:#6A6D87;font-size:.8rem" id="watchingStatus">
                                    <i class="bx bx-play-circle me-1"></i>Watching...
                                </span>
                            @endif
                        </div>
                        {{-- Nav buttons --}}
                        <div class="d-flex gap-2">
                            @if ($prevVideo)
                                <a href="{{ route('student.video', [$course->slug, $prevVideo->id]) }}" class="nav-btn">
                                    <i class="bx bx-chevron-left"></i> Prev
                                </a>
                            @endif
                            @if ($nextVideo)
                                <a href="{{ route('student.video', [$course->slug, $nextVideo->id]) }}" class="nav-btn"
                                    id="nextBtn">
                                    Next <i class="bx bx-chevron-right"></i>
                                </a>
                            @endif
                            <a href="{{ route('student.course', $course->slug) }}" class="nav-btn">
                                <i class="bx bx-list-ul"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── SIDEBAR ── --}}
        <div class="watch-sidebar">
            <div class="sidebar-head">
                <h6>Course Content</h6>
                <div style="color:#6A6D87;font-size:.75rem;margin-top:2px">
                    {{ $course->modules->count() }} modules
                    · {{ $course->total_lectures }} lessons
                </div>
            </div>

            @foreach ($course->modules as $mod)
                <div class="module-label">{{ $mod->title }}</div>
                @foreach ($mod->videos as $v)
                    @php
                        $isCompleted = in_array($v->id, $completedVideoIds ?? []);
                        $isActive = $v->id === $video->id;
                    @endphp
                    <a href="{{ route('student.video', [$course->slug, $v->id]) }}"
                        class="sidebar-item {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}">

                        {{-- Number / check --}}
                        <div class="s-num">
                            @if ($isCompleted && !$isActive)
                                <i class="bx bx-check" style="font-size:.85rem;color:#3AA98C"></i>
                            @else
                                {{ $loop->iteration }}
                            @endif
                        </div>

                        {{-- Thumbnail --}}
                        <img src="{{ $v->thumbnail_url }}" class="s-thumb"
                            onerror="this.style.background='#2A2C45';this.style.display='block'">

                        {{-- Info --}}
                        <div class="flex-grow-1 min-w-0">
                            <div class="s-title">{{ $v->title }}</div>
                            <div class="s-dur">
                                @if ($v->is_preview && !$isActive)
                                    <span style="color:#3AA98C;margin-right:4px"><i class="bx bx-lock-open"
                                            style="font-size:.8rem"></i> Preview</span>
                                @endif
                                {{ $v->formatted_duration }}
                            </div>
                        </div>

                        {{-- Check icon --}}
                        <i class="bx {{ $isCompleted ? 'bxs-check-circle' : 'bx-circle' }} s-check"></i>
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const VIDEO_ID = {{ $video->id }};
        const VIDEO_TYPE = '{{ $video->video_type }}';
        const DURATION = {{ $video->duration_seconds ?? 0 }};
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        let progressSaved = false;
        let saveTimer;

        function markCompleted() {
            if (progressSaved) return;
            progressSaved = true;
            fetch(`/video/${VIDEO_ID}/progress`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    watched_seconds: DURATION || 99999
                })
            }).then(r => r.json()).then(data => {
                if (data.completed) {
                    document.getElementById('completionStatus').innerHTML =
                        '<span class="completed-badge"><i class="bx bx-check-circle"></i> Completed!</span>';
                }
            });
        }

        function saveProgress(seconds) {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(() => {
                fetch(`/video/${VIDEO_ID}/progress`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        watched_seconds: Math.round(seconds)
                    })
                });
            }, 3000);
        }

        // ── Local video player tracking ────────────────────────────────
        const localPlayer = document.getElementById('localPlayer');
        if (localPlayer) {
            localPlayer.addEventListener('timeupdate', function() {
                saveProgress(this.currentTime);
                if (DURATION > 0 && this.currentTime >= DURATION * 0.9) markCompleted();
            });
            localPlayer.addEventListener('ended', markCompleted);
        }

        // ── YouTube API ────────────────────────────────────────────────
        if (VIDEO_TYPE === 'youtube') {
            window.onYouTubeIframeAPIReady = function() {
                const player = new YT.Player('ytPlayer', {
                    events: {
                        onStateChange: function(e) {
                            if (e.data === YT.PlayerState.ENDED) markCompleted();
                            if (e.data === YT.PlayerState.PLAYING) {
                                setInterval(() => saveProgress(player.getCurrentTime()), 10000);
                            }
                        }
                    }
                });
            };
            const tag = document.createElement('script');
            tag.src = 'https://www.youtube.com/iframe_api';
            document.head.appendChild(tag);
        }

        // ── Vimeo player ───────────────────────────────────────────────
        if (VIDEO_TYPE === 'vimeo') {
            const script = document.createElement('script');
            script.src = 'https://player.vimeo.com/api/player.js';
            script.onload = () => {
                const iframe = document.getElementById('vimeoPlayer');
                if (!iframe) return;
                const player = new Vimeo.Player(iframe);
                player.on('ended', markCompleted);
                player.on('timeupdate', data => saveProgress(data.seconds));
            };
            document.head.appendChild(script);
        }

        // ── Auto-mark complete for short/unknown videos after 30s ─────
        if (DURATION === 0) {
            setTimeout(markCompleted, 30000);
        }
    </script>
@endpush
