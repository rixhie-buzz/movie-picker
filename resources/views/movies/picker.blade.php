<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: center; gap: 24px; padding: 32px 0;">
            <h1 style="font-size: 3rem; font-weight: 900; color: #111827; letter-spacing: -0.025em; display: flex; align-items: center; gap: 16px;">
                🎬 <span>NextUp Discover</span>
            </h1>
            <a href="{{ route('favorites.index') }}" 
               style="display: inline-flex; align-items: center; gap: 12px; padding: 16px 24px; border-radius: 16px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1.125rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                ⭐ My Watchlist & Reviews
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-amber-50/50 min-h-screen text-gray-900">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- Filter Card Container -->
           
            <div style="background-color: #ffffff; border: 1px solid #fde68a; padding: 32px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.05);">
                <form method="GET" action="{{ route('movies.picker') }}" class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 items-end">
                    <div class="space-y-2">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-2.5">Filter by Genre</label>
                        <select name="genre_id" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; padding: 14px 16px; font-size: 0.875rem; color: #78350f; font-weight: 600; width: 100%;" class="focus:ring-2 focus:ring-amber-500 transition shadow-sm">
                            <option value="">All Genres</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre['id'] }}" {{ $selectedGenre == $genre['id'] ? 'selected' : '' }}>
                                    {{ $genre['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-2.5">Category / Vibe</label>
                        <select name="type" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; padding: 14px 16px; font-size: 0.875rem; color: #78350f; font-weight: 600; width: 100%;" class="focus:ring-2 focus:ring-amber-500 transition shadow-sm">
                            <option value="trending" {{ $filterType == 'trending' ? 'selected' : '' }}>🔥 Trending This Week</option>
                            <option value="now_playing" {{ $filterType == 'now_playing' ? 'selected' : '' }}>🍿 Now Playing in Theaters</option>
                            <option value="popular" {{ $filterType == 'popular' ? 'selected' : '' }}>⭐ All-Time Popular</option>
                        </select>
                    </div>

                    <div class="pt-2 md:pt-0">
                        <button type="submit" style="width: 100%; height: 50px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                            ✨ Pick & Discover
                        </button>
                    </div>
                </form>
            </div>

            <!-- Movie Recommendation Display Card -->
            @if($suggestedMovie)
                <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); padding: 32px;" class="flex flex-col md:flex-row gap-8 items-start">
                    
                    <!-- Compact Poster Column -->
                    <div class="w-full md:w-64 shrink-0 flex justify-center">
                        @if(!empty($suggestedMovie['poster_path']))
                            <img src="https://image.tmdb.org/t/p/w500{{ $suggestedMovie['poster_path'] }}" 
                                 alt="{{ $suggestedMovie['title'] }}" 
                                 style="border-radius: 20px; border: 1px solid #fde68a;"
                                 class="w-56 md:w-full h-auto aspect-[2/3] object-cover shadow-lg">
                        @else
                            <div style="background-color: #fffbeb; border-radius: 20px; border: 1px solid #fde68a;" class="w-56 md:w-full aspect-[2/3] flex items-center justify-center text-amber-700 text-sm font-medium">
                                No Poster Available
                            </div>
                        @endif
                    </div>

                    <!-- Details & Actions Section -->
                    <div class="flex-1 flex flex-col justify-between h-full w-full">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                                <span style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309;" class="text-xs font-extrabold px-4 py-3.5 rounded-full uppercase tracking-wider">
                                    Recommended for You
                                </span>
                                <span style="background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309;" class="text-xs font-extrabold px-4 py-3.5 rounded-full flex items-center gap-1">
                                    ★ {{ number_format($suggestedMovie['vote_average'], 1) }} <span class="text-amber-800/60 font-normal">/ 10</span>
                                </span>
                            </div>

                            <h3 class="text-2xl md:text-3xl font-black text-gray-900 tracking-tight mb-2">
                                {{ $suggestedMovie['title'] }}
                            </h3>
                            
                            <p class="text-xs font-semibold text-amber-800/70 mb-6">
                                📅 Release Date: <span class="text-gray-800">{{ $suggestedMovie['release_date'] ?? 'N/A' }}</span>
                            </p>

                            <p class="text-gray-700 text-sm md:text-base leading-relaxed mb-8">
                                {{ $suggestedMovie['overview'] }}
                            </p>
                        </div>

                        <!-- Button Controls -->
                        <div style="border-top: 1px solid #fef3c7;" class="pt-6 flex flex-wrap items-center justify-between gap-4 w-full">
                            
                            <!-- Suggest Again Button -->
                            <a href="{{ route('movies.picker', ['genre_id' => $selectedGenre, 'type' => $filterType]) }}" 
                               style="height: 48px; display: inline-flex; align-items: center; justify-content: center; background-color: #ffffff; border: 1px solid #fde68a; color: #b45309; padding: 0 20px; border-radius: 16px; font-weight: 800; font-size: 0.875rem; gap: 8px;"
                               class="hover:bg-amber-50 transition shadow-sm">
                                🔄 Suggest Again
                            </a>

                            <!-- Add to Favorites Form -->
                            <form method="POST" action="{{ route('favorites.store') }}" class="flex flex-wrap items-center gap-3">
                                @csrf
                                <input type="hidden" name="tmdb_movie_id" value="{{ $suggestedMovie['id'] }}">
                                <input type="hidden" name="title" value="{{ $suggestedMovie['title'] }}">
                                <input type="hidden" name="poster_path" value="{{ $suggestedMovie['poster_path'] ?? '' }}">
                                
                                <!-- Rating Select -->
                                <select name="rating" 
                                        style="height: 48px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; border-radius: 16px; padding-left: 16px; padding-right: 40px; font-size: 0.875rem; font-weight: 800;"
                                        class="focus:ring-2 focus:ring-amber-500 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%23b45309%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:1.25rem] bg-[right_0.75rem_center] bg-no-repeat shadow-sm">
                                    <option value="5.0">★★★★★ (5.0)</option>
                                    <option value="4.0">★★★★☆ (4.0)</option>
                                    <option value="3.0">★★★☆☆ (3.0)</option>
                                    <option value="2.0">★★☆☆☆ (2.0)</option>
                                    <option value="1.0">★☆☆☆☆ (1.0)</option>
                                </select>

                                <!-- Save Button -->
                                <button type="submit" 
                                        style="height: 48px; display: inline-flex; align-items: center; justify-content: center; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; padding: 0 24px; border-radius: 16px; font-weight: 800; font-size: 0.875rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" 
                                        class="hover:bg-amber-100 transition">
                                    ❤️ Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 24px;" class="text-center py-24 shadow-sm">
                    <p class="text-amber-900 font-medium text-base">No movies found with this filter combination. Try another genre!</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>