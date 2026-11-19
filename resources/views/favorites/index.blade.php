<x-app-layout>
    <style>
        .watchlist-header-wrap {
            width: 96%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 28px 16px 14px;
            text-align: center;
            box-sizing: border-box;
        }
        .watchlist-main-title {
            font-size: 38px;
            font-weight: 900;
            color: #111827;
            letter-spacing: -0.025em;
            margin: 0 0 14px 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .back-picker-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 20px;
            border-radius: 9999px;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.12);
        }
        .back-picker-btn:hover {
            background-color: #fde68a;
        }
        .watchlist-page-wrap {
            width: 96%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 14px 16px 64px;
            box-sizing: border-box;
        }
        .watchlist-alert {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 13px 20px;
            border-radius: 16px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 24px;
        }
        .watchlist-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 32px;
            align-items: stretch;
        }
        .watchlist-card {
            background-color: #ffffff;
            border: 1px solid #fde68a;
            border-radius: 26px;
            padding: 30px;
            min-height: 430px;
            box-shadow: 0 12px 24px -8px rgba(245, 158, 11, 0.09);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 20px;
            box-sizing: border-box;
        }
        .watchlist-card-top {
            display: flex;
            gap: 22px;
            align-items: flex-start;
        }
        .watchlist-poster {
            width: 135px;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            border-radius: 16px;
            border: 1px solid #fde68a;
            flex-shrink: 0;
            display: block;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
        }
        .watchlist-meta {
            flex: 1;
            min-width: 0;
        }
        .watchlist-title {
            font-size: 21px;
            font-weight: 800;
            color: #111827;
            margin: 0 0 10px 0;
            line-height: 1.3;
        }
        .watchlist-rating-badge {
            display: inline-block;
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
            padding: 5px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
        }
        .watchlist-field-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #78350f;
            margin-bottom: 7px;
        }
        .watchlist-select,
        .watchlist-textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #fde68a;
            border-radius: 14px;
            background-color: #fffdf7;
            color: #1f2937;
            font-size: 14px;
            padding: 11px 14px;
            outline: none;
        }
        .watchlist-textarea {
            min-height: 105px;
            resize: vertical;
        }
        .watchlist-save-btn {
            width: 100%;
            margin-top: 14px;
            padding: 12px 18px;
            border-radius: 9999px;
            background-color: #fef3c7;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }
        .watchlist-save-btn:hover {
            background-color: #fde68a;
        }
        .watchlist-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid #fef3c7;
            font-size: 12px;
            color: #6b7280;
        }
        .watchlist-remove-btn {
            background: none;
            border: none;
            color: #dc2626;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
        }
        @media (max-width: 900px) {
            .watchlist-grid {
                grid-template-columns: 1fr;
            }
            .watchlist-card {
                min-height: auto;
            }
        }
    </style>

    <!-- Top Header -->
    <div class="watchlist-header-wrap">
        <h1 class="watchlist-main-title">
            <span>⭐</span>
            <span>My Watchlist &amp; Reviews</span>
        </h1>
        <div>
            <a href="{{ route('movies.picker') }}" class="back-picker-btn">← Back to Picker</a>
        </div>
    </div>

    <!-- Watchlist Content -->
    <div class="watchlist-page-wrap">
        @if (session('status'))
            <div class="watchlist-alert">
                ✨ {{ session('status') }}
            </div>
        @endif

        <div class="watchlist-grid">
            @foreach ($favorites as $favorite)
                <div class="watchlist-card">
                    <div>
                        <div class="watchlist-card-top">
                            @if (!empty($favorite->poster_path))
                                <img
                                    src="https://image.tmdb.org/t/p/w342{{ $favorite->poster_path }}"
                                    alt="{{ $favorite->title }}"
                                    class="watchlist-poster"
                                >
                            @endif

                            <div class="watchlist-meta">
                                <h3 class="watchlist-title">{{ $favorite->title }}</h3>
                                <span class="watchlist-rating-badge">
                                    {{ str_repeat('★', (int) round($favorite->rating)) }}{{ str_repeat('☆', 5 - (int) round($favorite->rating)) }}
                                    ({{ number_format($favorite->rating, 1) }})
                                </span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('favorites.update', $favorite->id) }}" style="margin-top: 18px;">
                            @csrf
                            @method('PATCH')

                            <div style="margin-bottom: 14px;">
                                <label class="watchlist-field-label">Update Rating</label>
                                <select name="rating" class="watchlist-select">
                                    @foreach (['5.0', '4.0', '3.0', '2.0', '1.0'] as $val)
                                        <option value="{{ $val }}" {{ (string) $favorite->rating === $val ? 'selected' : '' }}>
                                            {{ str_repeat('★', (int) $val) }}{{ str_repeat('☆', 5 - (int) $val) }} ({{ $val }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="watchlist-field-label">Review / Thoughts</label>
                                <textarea name="review" class="watchlist-textarea" placeholder="Write your review...">{{ $favorite->review }}</textarea>
                            </div>

                            <button type="submit" class="watchlist-save-btn">Save Changes</button>
                        </form>
                    </div>

                    <div class="watchlist-card-footer">
                        <span>Added {{ $favorite->created_at?->format('M d, Y') }}</span>

                        <form method="POST" action="{{ route('favorites.destroy', $favorite->id) }}" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="watchlist-remove-btn">Remove Movie</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>