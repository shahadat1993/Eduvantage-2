<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $seoTitle = \App\Models\Setting::get('seo_title');
        $seoDescription = \App\Models\Setting::get('seo_description');
        $seoKeywords = \App\Models\Setting::get('seo_keywords');
        $seoIndex = \App\Models\Setting::get('seo_index', '1');
        $favicon = \App\Models\Setting::get('favicon');
        $ogImage = \App\Models\Setting::get('og_image');
        $gaId = \App\Models\Setting::get('google_analytics_id');
        $gscCode = \App\Models\Setting::get('google_search_console');
    @endphp
    <title>
        @hasSection('title')
            @yield('title')@else{{ $seoTitle ?: 'Learn Online' }}
        @endif — {{ \App\Models\Setting::get('site_name', 'Learnify') }}
    </title>
    <meta name="description" content="@yield('meta_description', $seoDescription ?: 'Learn without limits. 500+ expert courses online.')">
    @if ($seoKeywords)
        <meta name="keywords" content="{{ $seoKeywords }}">
    @endif
    <meta name="robots" content="{{ $seoIndex === '1' ? 'index, follow' : 'noindex, nofollow' }}">

    {{-- Open Graph / social share --}}
    <meta property="og:title" content="@yield('title', $seoTitle ?: \App\Models\Setting::get('site_name', 'Learnify'))">
    <meta property="og:description" content="@yield('meta_description', $seoDescription ?: 'Learn without limits. 500+ expert courses online.')">
    @if ($ogImage)
        <meta property="og:image" content="{{ asset('uploads/settings/' . $ogImage) }}">
    @endif
    <meta property="og:type" content="website">

    @if ($favicon)
        <link rel="icon" type="image/png" href="{{ asset('uploads/settings/' . $favicon) }}">
    @endif
    @if ($gscCode)
        <meta name="google-site-verification" content="{{ $gscCode }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">

    @if ($gaId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    <style>
        /* ── Design tokens ──────────────────────────────────────────
       Subject: a Bangladeshi online learning platform — courses,
       chapters, instructors. Identity built around warm paper +
       deep ink, a confident editorial serif for headings, and a
       terracotta accent (tile/sun) with a teal "progress" accent. */
        :root {
            --ink: #15172B;
            --ink-soft: #4A4D63;
            --paper: #FBF8F2;
            --paper-dim: #F1ECE1;
            --line: #E4DDCC;
            --terracotta: #E8633A;
            --terracotta-dark: #C94F2B;
            --teal: #0F6B5C;
            --teal-light: #E4F1ED;
            --gold: #C99A3B;
            --white: #FFFFFF;
            --font-display: 'Fraunces', serif;
            --font-body: 'Inter', sans-serif;
            --font-mono: 'JetBrains Mono', monospace;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-body);
            color: var(--ink-soft);
            background: var(--paper);
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .font-display {
            font-family: var(--font-display);
            color: var(--ink);
            letter-spacing: -.01em;
        }

        a {
            color: inherit;
        }

        ::selection {
            background: var(--terracotta);
            color: #fff;
        }

        /* Focus visibility (accessibility) */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        textarea:focus-visible {
            outline: 2px solid var(--terracotta);
            outline-offset: 2px;
        }

        /* ── Navbar ─────────────────────────────────────────────── */
        .lnav {
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: box-shadow .3s, background .3s;
        }

        .lnav.scrolled {
            box-shadow: 0 4px 24px rgba(21, 23, 43, .08);
            background: rgba(251, 248, 242, .97);
            backdrop-filter: blur(6px);
        }

        .l-brand {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            letter-spacing: -.01em;
            white-space: nowrap;
        }

        .l-brand .dot {
            color: var(--terracotta);
        }

        .lnav-link {
            color: var(--ink-soft);
            font-weight: 500;
            padding: 7px 14px;
            border-radius: 7px;
            transition: all .18s;
            text-decoration: none;
            font-size: .92rem;
            white-space: nowrap;
        }

        .lnav-link:hover {
            color: var(--ink);
            background: var(--paper-dim);
        }

        .lnav-link.active {
            color: var(--terracotta-dark);
            background: #FBE7DE;
        }

        /* Search */
        .srch-wrap {
            position: relative;
            flex: 1;
            max-width: 320px;
        }

        .srch-in {
            border: 1.5px solid var(--line);
            border-radius: 9px;
            padding: 9px 16px 9px 38px;
            font-size: .875rem;
            width: 100%;
            transition: all .2s;
            background: #fff;
            outline: none;
            font-family: var(--font-body);
            color: var(--ink);
        }

        .srch-in:focus {
            border-color: var(--terracotta);
            box-shadow: 0 0 0 3px rgba(232, 99, 58, .12);
        }

        .srch-ic {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #A39C89;
            font-size: 15px;
            pointer-events: none;
        }

        .srch-drop {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 16px 40px rgba(21, 23, 43, .14);
            z-index: 4000;
            display: none;
            overflow: hidden;
            border: 1px solid var(--line);
        }

        .srch-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            cursor: pointer;
            transition: background .12s;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid var(--paper-dim);
        }

        .srch-row:last-child {
            border-bottom: none;
        }

        .srch-row:hover {
            background: var(--paper-dim);
        }

        .srch-thumb {
            width: 44px;
            height: 30px;
            border-radius: 5px;
            object-fit: cover;
            flex-shrink: 0;
            background: var(--paper-dim);
        }

        .srch-ic2 {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            flex-shrink: 0;
            background: var(--teal-light);
            color: var(--teal);
        }

        /* ── Buttons ────────────────────────────────────────────── */
        .btn {
            transition: all .2s;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-primary {
            background: var(--terracotta) !important;
            border-color: var(--terracotta) !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: var(--terracotta-dark) !important;
            border-color: var(--terracotta-dark) !important;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(232, 99, 58, .3) !important;
        }

        .btn-outline-primary {
            color: var(--terracotta-dark) !important;
            border-color: var(--terracotta) !important;
        }

        .btn-outline-primary:hover {
            background: var(--terracotta) !important;
            color: #fff !important;
        }

        .btn-outline-secondary {
            border-color: var(--line) !important;
            color: var(--ink-soft) !important;
        }

        .btn-outline-secondary:hover {
            background: var(--paper-dim) !important;
            border-color: var(--ink-soft) !important;
            color: var(--ink) !important;
        }

        .btn-dark-ink {
            background: var(--ink) !important;
            color: #fff !important;
            border: none !important;
        }

        .btn-dark-ink:hover {
            background: #23253f !important;
        }

        /* ── Course cards (signature: chapter-style numbering + progress ring) ── */
        .c-card {
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: all .25s;
        }

        .c-card:hover {
            box-shadow: 0 16px 36px rgba(21, 23, 43, .1);
            transform: translateY(-4px);
            border-color: transparent;
        }

        .c-img-wrap {
            overflow: hidden;
            position: relative;
        }

        .c-img {
            height: 178px;
            width: 100%;
            object-fit: cover;
            display: block;
            transition: transform .4s;
        }

        .c-card:hover .c-img {
            transform: scale(1.05);
        }

        .rating-s {
            color: var(--gold);
            font-size: .8rem;
        }

        /* ── Footer ─────────────────────────────────────────────── */
        .lfooter {
            background: var(--ink);
            color: #A9ACC4;
            padding: 64px 0 24px;
        }

        .f-brand {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 10px;
        }

        .f-brand .dot {
            color: var(--terracotta);
        }

        .f-lk {
            color: #A9ACC4;
            text-decoration: none;
            display: block;
            padding: 4px 0;
            transition: color .15s;
            font-size: .875rem;
        }

        .f-lk:hover {
            color: #fff;
        }

        .f-soc {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .07);
            color: #fff;
            font-size: 1.05rem;
            transition: all .2s;
            text-decoration: none;
        }

        .f-soc:hover {
            background: var(--terracotta);
            transform: translateY(-2px);
        }

        /* ── Reveal-on-scroll ───────────────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity .6s ease, transform .6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: none;
        }

        /* ── Page transition overlay ────────────────────────────── */
        #pgOverlay {
            position: fixed;
            inset: 0;
            background: var(--ink);
            z-index: 99999;
            transform: translateX(-100%);
            transition: transform .3s cubic-bezier(.4, 0, .2, 1);
            pointer-events: none;
        }

        #pgOverlay.in {
            transform: none;
        }

        /* ── Flash messages ─────────────────────────────────────── */
        .flash {
            border: none;
            border-radius: 0;
            margin: 0;
            animation: slideD .3s ease;
        }

        @keyframes slideD {
            from {
                opacity: 0;
                transform: translateY(-6px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        /* ── Page hero (used by listing/instructor/etc pages) ──── */
        .page-hero {
            background: var(--paper-dim);
            padding: 56px 0;
            border-bottom: 1px solid var(--line);
        }

        /* ── Eyebrow label (used throughout for section labels) ─── */
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-family: var(--font-mono);
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--terracotta-dark);
        }

        .eyebrow .ln {
            width: 18px;
            height: 1.5px;
            background: var(--terracotta);
            display: inline-block;
        }

        /* ── Bootstrap utility color overrides (site-wide consistency) ──
       Many existing views use Bootstrap's default .text-primary,
       .text-success, .btn-outline-success, etc. Rather than touch
       every file, we override Bootstrap's own CSS variables here so
       the whole site picks up the new brand palette automatically. */
        :root {
            --bs-primary: 232, 99, 58;
            --bs-success: 15, 107, 92;
            --bs-warning: 201, 154, 59;
            --bs-danger: 201, 79, 43;
        }

        .text-primary {
            color: var(--terracotta) !important;
        }

        .text-success {
            color: var(--teal) !important;
        }

        .text-warning {
            color: var(--gold) !important;
        }

        .text-danger {
            color: var(--terracotta-dark) !important;
        }

        .bg-primary {
            background-color: var(--terracotta) !important;
        }

        .bg-success {
            background-color: var(--teal) !important;
        }

        .btn-success {
            background-color: var(--teal) !important;
            border-color: var(--teal) !important;
        }

        .btn-outline-success {
            color: var(--teal) !important;
            border-color: var(--teal) !important;
        }

        .btn-outline-success:hover {
            background: var(--teal) !important;
            color: #fff !important;
        }

        .badge.bg-danger {
            background-color: var(--terracotta) !important;
        }

        /* ── Utility text colors ────────────────────────────────── */
        .text-ink {
            color: var(--ink) !important;
        }

        .text-soft {
            color: var(--ink-soft) !important;
        }

        .text-terracotta {
            color: var(--terracotta-dark) !important;
        }

        .text-teal {
            color: var(--teal) !important;
        }

        @media(max-width:991px) {
            .srch-wrap {
                display: none !important;
            }
        }

        @media(max-width:575px) {
            .c-img {
                height: 150px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div id="pgOverlay"></div>

    <!-- NAVBAR -->
    <nav class="lnav" id="mainNav">
        <div class="container-xl">
            <div class="d-flex align-items-center gap-3 py-3">

                <!-- Brand -->
                @php
                    $siteLogo = \App\Models\Setting::get('logo');
                    $siteName = \App\Models\Setting::get('site_name', 'Learnify');
                @endphp
                <a href="{{ route('home') }}" class="l-brand flex-shrink-0 d-flex align-items-center gap-2">
                    @if ($siteLogo)
                        <img src="{{ asset('uploads/settings/' . $siteLogo) }}" alt="{{ $siteName }}"
                            style="height:32px;width:auto;object-fit:contain">
                    @else
                        {{ $siteName }}<span class="dot">.</span>
                    @endif
                </a>

                <!-- Search desktop -->
                <div class="srch-wrap d-none d-lg-flex ms-2">
                    <i class="bx bx-search srch-ic"></i>
                    <input type="text" id="gSearch" class="srch-in" placeholder="Search courses, topics...">
                    <div class="srch-drop" id="gDrop"></div>
                </div>

                <!-- Nav links -->
                <div class="d-none d-lg-flex align-items-center gap-1 ms-auto">
                    <a href="{{ route('home') }}"
                        class="lnav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('courses.index') }}"
                        class="lnav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
                    @if (\App\Models\Setting::get('show_instructor_page', '1') === '1')
                        <a href="{{ route('instructors.index') }}"
                            class="lnav-link {{ request()->routeIs('instructors.*') ? 'active' : '' }}">Instructors</a>
                    @endif
                    @auth<a href="{{ route('student.dashboard') }}"
                        class="lnav-link {{ request()->routeIs('student.*') ? 'active' : '' }}">My Learning</a>@endauth
                </div>

                <!-- Auth -->
                <div
                    class="d-flex align-items-center gap-2 {{ Request()->routeIs('home') ? '' : 'ms-auto' }} ms-lg-3 flex-shrink-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm d-none d-sm-inline-flex"
                            style="border-radius:8px">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="border-radius:8px">Get
                            Started</a>
                    @else
                        <a href="{{ route('wishlist.index') }}"
                            class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex position-relative align-items-center"
                            style="border-radius: 8px; padding: 6px 12px; transition: all 0.2s ease;" title="Wishlist">

                            <i class="bx bx-heart fs-5"></i>


                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="wishlist-count" style="font-size: 0.65rem; padding: 0.35em 0.5em; min-width: 18px;">
                                {{ auth()->check() ? auth()->user()->wishlists()->count() : 0 }}
                            </span>
                        </a>
                        <div class="dropdown">
                            <button class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2"
                                data-bs-toggle="dropdown">
                                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle" width="34"
                                    height="34" style="object-fit:cover;border:2px solid var(--paper-dim)">
                                <i class="bx bx-chevron-down text-muted d-none d-sm-block" style="font-size:.9rem"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-1"
                                style="min-width:210px;border-radius:12px;margin-top:8px">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                    <div class="text-muted" style="font-size:.72rem">{{ auth()->user()->email }}</div>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('student.dashboard') }}"><i
                                            class="bx bx-book-open me-2 text-primary"></i>My Learning</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('profile.show') }}"><i
                                            class="bx bx-user me-2 text-primary"></i>Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('wishlist.index') }}"><i
                                            class="bx bx-heart me-2 text-danger"></i>Wishlist</a></li>
                                @if (auth()->user()->hasAnyRole(['super-admin', 'admin', 'instructor', 'moderator']))
                                    <li>
                                        <hr class="dropdown-divider my-1 mx-3">
                                    </li>
                                    <li><a class="dropdown-item py-2 fw-medium" href="{{ route('admin.dashboard') }}"
                                            style="color:var(--gold)"><i class="bx bx-dashboard me-2"></i>Admin Panel</a>
                                    </li>
                                @endif
                                <li>
                                    <hr class="dropdown-divider my-1 mx-3">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">@csrf
                                        <button class="dropdown-item py-2 text-danger"><i
                                                class="bx bx-log-out me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                    <button class="btn btn-sm btn-outline-secondary d-lg-none"
                        style="border-radius:8px;padding:6px 10px" data-bs-toggle="collapse"
                        data-bs-target="#mNav"><i class="bx bx-menu"></i></button>
                </div>
            </div>

            <!-- Mobile Nav -->
            <div class="collapse pb-3" id="mNav">
                <div class="border-top pt-3">
                    <div class="mb-2 position-relative">
                        <i class="bx bx-search srch-ic"></i>
                        <input type="text" id="mSearch" class="srch-in w-100" placeholder="Search courses...">
                        <div class="srch-drop" id="mDrop"></div>
                    </div>
                    <a href="{{ route('home') }}" class="lnav-link d-block py-2">Home</a>
                    <a href="{{ route('courses.index') }}" class="lnav-link d-block py-2">Courses</a>
                    @if (\App\Models\Setting::get('show_instructor_page', '1') === '1')
                        <a href="{{ route('instructors.index') }}" class="lnav-link d-block py-2">Instructors</a>
                    @endif
                    @auth
                        <a href="{{ route('student.dashboard') }}" class="lnav-link d-block py-2">My Learning</a>
                        <a href="{{ route('profile.show') }}" class="lnav-link d-block py-2">Profile</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @foreach (['success' => ['#E4F1ED', '#0F6B5C', 'bx-check-circle', '#0a4a40'], 'error' => ['#FBE7DE', '#C94F2B', 'bx-error-circle', '#8a3015'], 'info' => ['#EFF1F6', '#4A4D63', 'bx-info-circle', '#2c2e42']] as $type => $cfg)
        @if (session($type))
            <div class="alert flash d-flex align-items-center"
                style="background:{{ $cfg[0] }};border-left:4px solid {{ $cfg[1] }};padding:12px 0">
                <div class="container-xl d-flex align-items-center gap-2">
                    <i class="bx {{ $cfg[2] }}"
                        style="color:{{ $cfg[1] }};font-size:1.1rem;flex-shrink:0"></i>
                    <span class="fw-medium" style="color:{{ $cfg[3] }}">{{ session($type) }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                        style="font-size:.7rem"></button>
                </div>
            </div>
        @endif
    @endforeach

    <!-- CONTENT -->
    <main>@yield('content')</main>

    <!-- FOOTER -->
    @include('frontend.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll
        window.addEventListener('scroll', () => document.getElementById('mainNav').classList.toggle('scrolled', scrollY >
            30));

        // Page transition
        const pgO = document.getElementById('pgOverlay');
        document.querySelectorAll('a[href]').forEach(a => {
            const h = a.getAttribute('href') || '';
            if (h.startsWith('#') || h.startsWith('http') || h.startsWith('javascript') || h === '' || a.target ===
                '_blank' || a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-bs-target') || a.hasAttribute(
                    'onclick')) return;
            a.addEventListener('click', e => {
                e.preventDefault();
                pgO.classList.add('in');
                setTimeout(() => location.href = h, 220);
            });
        });
        window.addEventListener('pageshow', () => pgO.classList.remove('in'));

        // Live search function
        function initLiveSearch(inputId, dropId) {
            const inp = document.getElementById(inputId);
            const drop = document.getElementById(dropId);
            if (!inp || !drop) return;
            let t;
            inp.addEventListener('input', function() {
                clearTimeout(t);
                const q = this.value.trim();
                if (q.length < 2) {
                    drop.style.display = 'none';
                    return;
                }
                drop.innerHTML =
                    '<div style="padding:14px;text-align:center;color:#aaa;font-size:.85rem"><i class="bx bx-loader-alt bx-spin me-1"></i>Searching...</div>';
                drop.style.display = 'block';
                t = setTimeout(() => {
                    fetch(`/api/search?q=${encodeURIComponent(q)}`)
                        .then(r => r.json())
                        .then(data => {
                            if (!data.results?.length) {
                                drop.innerHTML =
                                    '<div style="padding:16px;text-align:center;color:#aaa;font-size:.85rem">No results for "' +
                                    q + '"</div>';
                                return;
                            }
                            drop.innerHTML = data.results.map(r => `
            <a href="${r.url}" class="srch-row">
              ${r.image ? `<img src="${r.image}" class="srch-thumb" onerror="this.style.background='#eee'">` : `<div class="srch-ic2"><i class="${r.icon||'bx bx-search'}"></i></div>`}
              <div class="flex-grow-1 min-w-0">
                <div style="font-weight:600;font-size:.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${r.title}</div>
                <div style="font-size:.75rem;color:#aaa">${r.subtitle||''} ${r.price?`<span style="color:#C94F2B;font-weight:700;margin-left:4px">${r.price}</span>`:''}</div>
              </div>
            </a>`).join('') +
                                `<a href="/courses?search=${encodeURIComponent(q)}" class="srch-row" style="background:#f8f8ff;justify-content:center;color:#C94F2B;font-weight:600;font-size:.83rem"><i class="bx bx-search me-2"></i>See all results for "${q}"</a>`;
                        });
                }, 280);
            });
            document.addEventListener('click', e => {
                if (!inp.contains(e.target) && !drop.contains(e.target)) drop.style.display = 'none';
            });
        }
        initLiveSearch('gSearch', 'gDrop');
        initLiveSearch('mSearch', 'mDrop');

        // Scroll reveal
        const ro = new IntersectionObserver(entries => entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                ro.unobserve(e.target);
            }
        }), {
            threshold: .07
        });
        document.querySelectorAll('.reveal').forEach(el => ro.observe(el));

        // Wishlist AJAX
        document.querySelectorAll('.wl-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                fetch(`/wishlist/${this.dataset.id}/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                }).then(r => r.json()).then(d => {
                    const i = this.querySelector('i');
                    if (i) i.className = d.status === 'added' ? 'bx bxs-heart text-danger' :
                        'bx bx-heart';
                });
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
