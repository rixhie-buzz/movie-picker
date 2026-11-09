<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Auth::user()->favorites()->latest()->get();
        return view('favorites.index', compact('favorites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tmdb_movie_id' => 'required|integer',
            'title' => 'required|string',
            'poster_path' => 'nullable|string',
            'rating' => 'required|numeric|min:0.5|max:5.0',
            'review' => 'nullable|string|max:1000',
        ]);

        Auth::user()->favorites()->updateOrCreate(
            ['tmdb_movie_id' => $validated['tmdb_movie_id']],
            $validated
        );

        return redirect()->back()->with('status', 'Movie added to your Letterboxd list!');
    }

    public function update(Request $request, Favorite $favorite)
    {
        if ($favorite->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => 'required|numeric|min:0.5|max:5.0',
            'review' => 'nullable|string|max:1000',
        ]);

        $favorite->update($validated);

        return redirect()->back()->with('status', 'Rating and review updated successfully!');
    }

    public function destroy(Favorite $favorite)
    {
        if ($favorite->user_id !== Auth::id()) {
            abort(403);
        }

        $favorite->delete();

        return redirect()->back()->with('status', 'Movie removed from your list.');
    }
}
