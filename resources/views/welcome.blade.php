<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NextUp — Discover Your Next Favorite Film</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #fffdf7;
            color: #451a03;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-nav {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            font-weight: 900;
            color: #451a03;
            text-decoration: none;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .nav-link {
            font-size: 14px;
            font-weight: 700;
            color: #78350f;
            text-decoration: none;
        }
        .nav-pill {
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }
        .main-wrap {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 8px 28px 24px;
            display: flex;
            align-items: center;
        }
        .split-card {
            width: 100%;
            height: calc(100vh - 100px);
            min-height: 520px;
            background-color: #ffffff;
            border: 1px solid #fde68a;
            border-radius: 32px;
            box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.08);
            display: flex;
            overflow: hidden;
        }
        /* LEFT HALF: MARQUEE */
        .left-half {
            width: 50%;
            height: 100%;
            padding: 24px;
            border-right: 1px solid #fef3c7;
            background-color: #fffbeb;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .marquee-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #78350f;
        }
        .marquee-viewport {
            flex: 1;
            overflow: hidden;
            position: relative;
            border-radius: 18px;
        }
        .marquee-track {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            animation: scrollUp 22s linear infinite;
        }
        .marquee-viewport:hover .marquee-track {
            animation-play-state: paused;
        }
        .poster-box {
            aspect-ratio: 2 / 3;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #fde68a;
            background-color: #fef3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #92400e;
        }
        .poster-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        @keyframes scrollUp {
            0% { transform: translateY(0); }
            100% { transform: translateY(-50%); }
        }

        /* RIGHT HALF: CTA & AUTH */
        .right-half {
            width: 50%;
            height: 100%;
            padding: 40px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 18px;
            background-color: #ffffff;
        }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            align-self: flex-start;
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .hero-title {
            font-size: 36px;
            line-height: 1.15;
            font-weight: 900;
            color: #451a03;
        }
        .hero-title span {
            color: #b45309;
        }
        .hero-desc {
            font-size: 15px;
            line-height: 1.6;
            color: #57534e;
        }
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 8px;
        }
        .btn-primary-amber {
            width: 100%;
            padding: 15px 24px;
            border-radius: 9999px;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease;
        }
        .btn-primary-amber:hover {
            background-color: #fde68a;
        }
        .btn-secondary-amber {
            width: 100%;
            padding: 15px 24px;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s ease;
        }
        .btn-secondary-amber:hover {
            background-color: #fffbeb;
        }

        @media (max-width: 900px) {
            .split-card {
                flex-direction: column;
                height: auto;
            }
            .left-half, .right-half {
                width: 100%;
                height: auto;
                border-right: none;
            }
            .left-half {
                height: 320px;
                border-bottom: 1px solid #fef3c7;
            }
            .right-half {
                padding: 28px 24px;
            }
        }
    </style>
</head>
<body>
<!--
    <header class="top-nav">
        <a href="{{ url('/') }}" class="brand">
            <span>🎬</span>
            <span>NextUp</span>
        </a>

        @if (Route::has('login'))
            <div class="nav-actions">
                @auth
                    <a href="{{ route('movies.picker') }}" class="nav-pill">✨ Go to Picker</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Log In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-pill">Sign Up</a>
                    @endif
                @endauth
            </div>
        @endif
    </header>
-->
    <main class="main-wrap">
        <div class="split-card">

            <!-- LEFT HALF: MARQUEE -->
            <section class="left-half">
                <div class="marquee-header">
                    <span>🍿 Explore Catalog</span>
                    <span style="text-transform: none; font-weight: 600; opacity: 0.75;">Hover to pause</span>
                </div>

                <div class="marquee-viewport">
                    <div class="marquee-track">
                       @php
                            $items = isset($movies) && count($movies) ? collect($movies) : collect();
                        @endphp

                        @if ($items->count() > 0)
                            @foreach ($items->concat($items) as $movie)
                                @php
                                    $rawPath = is_array($movie) ? ($movie['poster_path'] ?? '') : ($movie->poster_path ?? '');
                                    $title = is_array($movie) ? ($movie['title'] ?? 'Movie Poster') : ($movie->title ?? 'Movie Poster');

                                    if (\Illuminate\Support\Str::startsWith($rawPath, ['http://', 'https://'])) {
                                        $posterUrl = $rawPath;
                                    } elseif (\Illuminate\Support\Str::startsWith($rawPath, '/storage/')) {
                                        $posterUrl = asset(ltrim($rawPath, '/'));
                                    } elseif (!empty($rawPath)) {
                                        $posterUrl = 'https://image.tmdb.org/t/p/w342/' . ltrim($rawPath, '/');
                                    } else {
                                        $posterUrl = null;
                                    }
                                @endphp

                                @if ($posterUrl)
                                    <div class="poster-box">
                                        <img
                                            src="{{ $posterUrl }}"
                                            alt="{{ $title }}"
                                            loading="lazy"
                                            onerror="this.closest('.poster-box').style.display='none';"
                                        >
                                    </div>
                                @endif
                            @endforeach
                        @else
                            @for ($i = 0; $i < 12; $i++)
                                <div class="poster-box">🎬 Poster</div>
                            @endfor
                        @endif
                    </div>
                </div>
            </section>

            <!-- RIGHT HALF: CREATE ACCOUNT & LOG IN -->
            <section class="right-half">
                <div class="badge-pill">✨ Discover Your Next Favorite Film</div>

                <h1 class="hero-title">
                    Find movies you'll love, instantly with <span>NextUp</span>.
                </h1>

                <p class="hero-desc">
                    Explore trending films by genre, generate quick picks on the fly, and curate your personal watchlist with ratings and reviews.
                </p>

                <div class="btn-group">
                    @auth
                        <a href="{{ route('movies.picker') }}" class="btn-primary-amber">
                            ✨ Open Movie Picker
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary-amber">
                            ✨ Create Free Account
                        </a>
                        <a href="{{ route('login') }}" class="btn-secondary-amber">
                            🔑 Log In
                        </a>
                    @endauth
                </div>
            </section>

        </div>
    </main>

</body>
</html>