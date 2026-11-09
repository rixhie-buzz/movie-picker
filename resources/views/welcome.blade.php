<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CinePick</title>
    <!-- Fonts & Tailwind -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Marquee Animation Styles -->
    <style>
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 30s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
    </style>
</head>
<body class="bg-amber-50/50 text-gray-900 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-amber-500 selection:text-white overflow-x-hidden">

    <!-- Top Navigation Bar -->
    <header class="w-full max-w-6xl mx-auto px-6 py-8 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="text-3xl">🎬</span>
            <span class="font-black text-2xl tracking-wider text-amber-900 ">NextUp</span>
        </div>
        <!--
        <div>
            @if (Route::has('login'))
                <nav class="flex items-center gap-3">
                    @auth
                        
                    @else
                        <a href="{{ route('login') }}" style="background-color: #ffffff; border: 1px solid #fde68a; color: #b45309;" class="px-6 py-3 rounded-2xl font-extrabold text-sm shadow-sm hover:bg-amber-50 transition">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309;" class="px-6 py-3 rounded-2xl font-extrabold text-sm shadow-sm hover:bg-amber-100 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
-->
    </header>

    <!-- welcome Section -->
    <main class="w-full max-w-4xl mx-auto px-6 py-8 text-center flex-1 flex flex-col justify-center items-center">
        <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(245, 158, 11, 0.05); padding: 48px 32px;" class="w-full flex flex-col items-center">
            
            <span style="background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309;" class="text-xs font-extrabold px-4 py-2 rounded-full uppercase tracking-wider mb-6 shadow-sm">
                ✨ Discover Your Next Favorite Film
            </span>

            <h1 class="text-4xl sm:text-6xl font-black text-gray-900 tracking-tight mb-6 leading-tight">
                Find movies you'll love, <br>instantly with <span style="color: #b45309;">NextUp</span>.
            </h1>
            
            <p class="text-gray-600 text-base sm:text-lg leading-relaxed mb-8 max-w-xl mx-auto">
                Explore trending films by genre, generate random selections on the fly, and curate your personal Letterboxd-style watchlist with ratings and reviews.
            </p>

            <!-- Register and Sign In Buttons with explicit bottom margin space -->
            <div style="margin-bottom: 40px;" class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full max-w-md">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" style="width: 100%; height: 52px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                        ✨ Create Free Account
                    </a>
                @endif
                <a href="{{ route('login') }}" style="width: 100%; height: 52px; background-color: #ffffff; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-50 transition-all flex items-center justify-center gap-2">
                    🔑 Log In
                </a>
            </div>

            <!-- Rotating Database Movie Posters Card Container -->
            <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 24px;" class="w-full overflow-hidden relative p-6 shadow-sm">
                <p class="text-xs font-extrabold uppercase tracking-widest text-amber-900/70 mb-5 text-center">
                    🍿 Explore Catalog
                </p>
                
                <div class="w-full overflow-hidden relative">
                    <div class="animate-marquee flex gap-4 items-center">
                        @php
                            $displayPosters = count($posters ?? []) > 0 
                                ? $posters 
                                : collect(['/pB8BM7pdSp6B6Ih7QZ4DrQ3PmJK.jpg', '/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg']);
                        @endphp

                        {{-- Loop twice for smooth infinite marquee looping --}}
                        @foreach($displayPosters as $poster)
                            <div style="border: 1px solid #fde68a; background-color: #ffffff;" class="w-28 h-40 sm:w-32 sm:h-44 shrink-0 rounded-2xl overflow-hidden shadow-sm p-1">
                                <img src="https://image.tmdb.org/t/p/w300{{ $poster }}" alt="Movie Poster" style="border-radius: 12px;" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                        @foreach($displayPosters as $poster)
                            <div style="border: 1px solid #fde68a; background-color: #ffffff;" class="w-28 h-40 sm:w-32 sm:h-44 shrink-0 rounded-2xl overflow-hidden shadow-sm p-1">
                                <img src="https://image.tmdb.org/t/p/w300{{ $poster }}" alt="Movie Poster" style="border-radius: 12px;" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-6xl mx-auto px-6 py-6 text-center text-xs font-semibold text-amber-900/60">
        &copy; 2026 NextUp. Built with Laravel & TMDB.
    </footer>

</body>
</html>