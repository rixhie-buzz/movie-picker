<x-app-layout>
    <style>
        .movie-split-card {
            display: flex;
            flex-direction: row;
            gap: 40px;
            align-items: stretch;
            min-height: 490px;
        }
        .movie-poster-col {
            flex: 0 0 320px;
            max-width: 320px;
        }
        .movie-details-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 8px 0;
        }
        @media (max-width: 768px) {
            .movie-split-card {
                flex-direction: column;
                min-height: auto;
            }
            .movie-poster-col {
                flex: none;
                max-width: 240px;
                margin: 0 auto;
            }
        }
    </style>

    <x-slot name="header">
        <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: center; gap: 20px; padding: 24px 20;">
            <h1 style="font-size: 3rem; font-weight: 900; color: #111827; letter-spacing: -0.025em; display: flex; align-items: center; gap: 16px;">
                🎬 <span>NextUp Discover</span>
            </h1>
            <a href="{{ route('favorites.index') }}" 
               style="display: inline-flex; align-items: center; gap: 12px; padding: 14px 24px; border-radius: 16px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1.0625rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); text-decoration: none;">
                ⭐ My Watchlist & Reviews
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-amber-50/50 min-h-screen text-gray-900">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Filter Card Container -->
            <div style="background-color: #ffffff; border: 1px solid #fde68a; padding: 40px 32px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.05);">
                <form method="GET" action="{{ route('movies.picker') }}" class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 items-end">
                    <div class="space-y-2">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-2.5">Filter by Genre</label>
                        <select name="genre_id" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; padding: 14px 16px; font-size: 0.9rem; color: #78350f; font-weight: 600; width: 100%;" class="focus:ring-2 focus:ring-amber-500 transition shadow-sm">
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
                        <select name="type" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; padding: 14px 16px; font-size: 0.9rem; color: #78350f; font-weight: 600; width: 100%;" class="focus:ring-2 focus:ring-amber-500 transition shadow-sm">
                            <option value="trending" {{ $filterType == 'trending' ? 'selected' : '' }}>🔥 Trending This Week</option>
                            <option value="now_playing" {{ $filterType == 'now_playing' ? 'selected' : '' }}>🍿 Now Playing in Theaters</option>
                            <option value="popular" {{ $filterType == 'popular' ? 'selected' : '' }}>⭐ All-Time Popular</option>
                        </select>
                    </div>

                    <div class="pt-2 md:pt-0">
                        <button type="submit" style="width: 100%; height: 52px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-100 transition-all flex items-center justify-center gap-2">
                            ✨ Pick & Discover
                        </button>
                    </div>
                </form>
            </div>

            <!-- Larger Movie Recommendation Display Card -->
            @if($suggestedMovie)
                <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 28px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.06); padding: 40px; margin-top: 40px;" class="movie-split-card">
                    
                    <!-- LEFT: Larger Poster Column -->
                    <div class="movie-poster-col">
                        @if(!empty($suggestedMovie['poster_path']))
                            <img src="https://image.tmdb.org/t/p/w500{{ $suggestedMovie['poster_path'] }}" 
                                 alt="{{ $suggestedMovie['title'] }}" 
                                 style="width: 100%; height: 100%; aspect-ratio: 2/3; object-fit: cover; border-radius: 22px; border: 1px solid #fde68a; box-shadow: 0 14px 24px -4px rgba(0, 0, 0, 0.14); display: block;">
                        @else
                            <div style="width: 100%; height: 100%; aspect-ratio: 2/3; background-color: #fffbeb; border-radius: 22px; border: 1px solid #fde68a; display: flex; align-items: center; justify-content: center; color: #b45309; font-size: 1rem; font-weight: 700;">
                                No Poster Available
                            </div>
                        @endif
                    </div>

                    <!-- RIGHT: Expanded Details & Actions Section -->
                    <div class="movie-details-col">
                        <div>
                            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px;">
                                <span style="background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-size: 0.8125rem; font-weight: 800; padding: 9px 18px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.05em;">
                                    ✨ Recommended for You
                                </span>
                                <span style="background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; font-size: 0.875rem; font-weight: 800; padding: 9px 18px; border-radius: 9999px; display: inline-flex; align-items: center; gap: 6px;">
                                    ★ {{ number_format($suggestedMovie['vote_average'], 1) }} <span style="opacity: 0.65; font-weight: 500;">/ 10</span>
                                </span>
                            </div>

                            <h3 style="font-size: 2.35rem; font-weight: 900; color: #111827; letter-spacing: -0.025em; margin: 0 0 12px 0; line-height: 1.15;">
                                {{ $suggestedMovie['title'] }}
                            </h3>
                            
                            <p style="font-size: 0.9375rem; font-weight: 700; color: rgba(146, 64, 14, 0.85); margin: 0 0 24px 0;">
                                📅 Release Date: <span style="color: #1f2937;">{{ $suggestedMovie['release_date'] ?? 'N/A' }}</span>
                            </p>

                            <p style="color: #374151; font-size: 1.0625rem; line-height: 1.8; margin: 0 0 32px 0;">
                                {{ $suggestedMovie['overview'] }}
                            </p>
                        </div>

                        <!-- Larger Button Controls -->
                        <div style="border-top: 1px solid #fef3c7; padding-top: 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; width: 100%;">
                            
                            <!-- Suggest Again Button -->
                            <a href="{{ route('movies.picker', ['genre_id' => $selectedGenre, 'type' => $filterType]) }}" 
                               style="height: 54px; display: inline-flex; align-items: center; justify-content: center; background-color: #ffffff; border: 1px solid #fde68a; color: #b45309; padding: 0 24px; border-radius: 16px; font-weight: 800; font-size: 0.95rem; gap: 8px; text-decoration: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05);"
                               class="hover:bg-amber-50 transition">
                                🔄 Suggest Again
                            </a>

                            <!-- Add to Favorites Form -->
                            <form method="POST" action="{{ route('favorites.store') }}" style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin: 0;">
                                @csrf
                                <input type="hidden" name="tmdb_movie_id" value="{{ $suggestedMovie['id'] }}">
                                <input type="hidden" name="title" value="{{ $suggestedMovie['title'] }}">
                                <input type="hidden" name="poster_path" value="{{ $suggestedMovie['poster_path'] ?? '' }}">
                                
                                <!-- Rating Select -->
                                <select name="rating" 
                                        style="height: 54px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; border-radius: 16px; padding-left: 18px; padding-right: 44px; font-size: 0.95rem; font-weight: 800; cursor: pointer;"
                                        class="focus:ring-2 focus:ring-amber-500 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%23b45309%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:1.25rem] bg-[right_0.85rem_center] bg-no-repeat shadow-sm">
                                    <option value="5.0">★★★★★ (5.0)</option>
                                    <option value="4.0">★★★★☆ (4.0)</option>
                                    <option value="3.0">★★★☆☆ (3.0)</option>
                                    <option value="2.0">★★☆☆☆ (2.0)</option>
                                    <option value="1.0">★☆☆☆☆ (1.0)</option>
                                </select>

                                <!-- Save Button -->
                                <button type="submit" 
                                        style="height: 54px; display: inline-flex; align-items: center; justify-content: center; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; padding: 0 28px; border-radius: 16px; font-weight: 800; font-size: 0.95rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); cursor: pointer;" 
                                        class="hover:bg-amber-100 transition">
                                    ❤️ Save
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 24px;" class="text-center py-28 shadow-sm">
                    <p class="text-amber-900 font-medium text-lg">No movies found with this filter combination. Try another genre!</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>