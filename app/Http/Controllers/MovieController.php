<?php

namespace App\Http\Controllers;

use App\Services\MovieService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected MovieService $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index(Request $request)
    {
        $genres = $this->movieService->getGenres();
        $selectedGenre = $request->query('genre_id');
        $filterType = $request->query('type', 'trending');

        $suggestedMovie = $this->movieService->getRandomMovie($selectedGenre, $filterType);

        return view('movies.picker', compact('suggestedMovie', 'genres', 'selectedGenre', 'filterType'));
    }
}
