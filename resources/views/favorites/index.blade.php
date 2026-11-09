<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: center; gap: 24px; padding: 32px 0;">
            <h1 style="font-size: 3rem; font-weight: 900; color: #111827; letter-spacing: -0.025em; display: flex; align-items: center; gap: 16px;">
                ⭐ <span>My Watchlist & Reviews</span>
            </h1>
            <a href="{{ route('movies.picker') }}" 
               style="display: inline-flex; align-items: center; gap: 12px; padding: 16px 24px; border-radius: 16px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 1.125rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);"
               class="hover:bg-amber-100 transition">
                ← Back to Picker
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-amber-50/50 min-h-screen text-gray-900">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('status'))
                <div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 16px; padding: 16px; margin-bottom: 32px; display: flex; align-items: center; gap: 12px; font-weight: 600;">
                    <span>✨</span> {{ session('status') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($favorites as $favorite)
                    <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.05); padding: 28px;" class="flex flex-col justify-between">
                        <div>
                            <!-- Movie Card Header -->
                            <div class="flex gap-5 mb-6">
                                @if(!empty($favorite->poster_path))
                                    <img src="https://image.tmdb.org/t/p/w200{{ $favorite->poster_path }}" alt="{{ $favorite->title }}" style="border-radius: 16px; border: 1px solid #fde68a;" class="w-24 h-36 object-cover shadow-md shrink-0">
                                @else
                                    <div style="background-color: #fffbeb; border-radius: 16px; border: 1px solid #fde68a;" class="w-24 h-36 flex items-center justify-center text-xs text-amber-700 font-medium shrink-0">No Image</div>
                                @endif
                                <div class="flex flex-col justify-center w-full">
                                    <h4 class="text-xl font-black text-gray-900 leading-snug mb-3">{{ $favorite->title }}</h4>
                                    <div style="background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; width: 100%; max-width: 220px; text-align: center;" class="text-xs font-extrabold py-2 rounded-full shadow-sm">
                                        @if($favorite->rating >= 5.0)
                                            ★★★★★ (5.0)
                                        @elseif($favorite->rating >= 4.0)
                                            ★★★★☆ ({{ number_format($favorite->rating, 1) }})
                                        @elseif($favorite->rating >= 3.0)
                                            ★★★☆☆ ({{ number_format($favorite->rating, 1) }})
                                        @elseif($favorite->rating >= 2.0)
                                            ★★☆☆☆ ({{ number_format($favorite->rating, 1) }})
                                        @else
                                            ★☆☆☆☆ ({{ number_format($favorite->rating, 1) }})
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Form -->
                            <form method="POST" action="{{ route('favorites.update', $favorite) }}" class="space-y-4 pt-4" style="border-top: 1px solid #fef3c7;">
                                @csrf
                                @method('PUT')
                                
                                <div>
                                    <label class="block text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-2">Update Rating</label>
                                    <select name="rating" 
                                            style="height: 46px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; border-radius: 16px; padding-left: 16px; padding-right: 40px; font-size: 0.875rem; font-weight: 800; width: 100%;"
                                            class="focus:ring-2 focus:ring-amber-500 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%23b45309%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:1.25rem] bg-[right_0.75rem_center] bg-no-repeat shadow-sm">
                                        <option value="5.0" {{ $favorite->rating == 5.0 ? 'selected' : '' }}>★★★★★ (5.0)</option>
                                        <option value="4.0" {{ $favorite->rating == 4.0 ? 'selected' : '' }}>★★★★☆ (4.0)</option>
                                        <option value="3.0" {{ $favorite->rating == 3.0 ? 'selected' : '' }}>★★★☆☆ (3.0)</option>
                                        <option value="2.0" {{ $favorite->rating == 2.0 ? 'selected' : '' }}>★★☆☆☆ (2.0)</option>
                                        <option value="1.0" {{ $favorite->rating == 1.0 ? 'selected' : '' }}>★☆☆☆☆ (1.0)</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-extrabold uppercase tracking-wider text-amber-900 mb-2">Review / Thoughts</label>
                                    <textarea name="review" rows="3" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 16px; padding: 12px 16px; font-size: 0.875rem; color: #78350f; font-weight: 500; width: 100%;" class="focus:ring-2 focus:ring-amber-500 transition shadow-sm" placeholder="Write your thoughts on this movie...">{{ $favorite->review }}</textarea>
                                </div>
                                
                                <button type="submit" style="width: 100%; height: 46px; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; font-size: 0.875rem; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-100 transition-all">
                                    Save Changes
                                </button>
                            </form>
                        </div>

                        <!-- Delete Option -->
                        <div class="mt-6 pt-4 flex justify-between items-center" style="border-top: 1px solid #fef3c7;">
                            <span class="text-xs font-medium text-amber-900/60">Added {{ $favorite->created_at->format('M d, Y') }}</span>
                            <form method="POST" action="{{ route('favorites.destroy', $favorite) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Remove this movie from your watchlist?')" class="text-xs font-bold text-red-600 hover:text-red-700 transition">
                                    Remove Movie
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 24px;" class="col-span-full text-center py-24 shadow-sm">
                        <p class="text-amber-900 font-medium text-base mb-4">Your watchlist is currently empty.</p>
                        <a href="{{ route('movies.picker') }}" style="display: inline-block; background-color: #fef3c7; border: 1px solid #fde68a; color: #b45309; font-weight: 800; padding: 12px 24px; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);" class="hover:bg-amber-100 transition">
                            Start Exploring Movies
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>