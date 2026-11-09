<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Http;

class MovieService
{
    protected string $baseUrl = 'https://api.themoviedb.org/3';
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.tmdb.key', env('TMDB_API_KEY'));
    }

    public function getGenres()
    {
        $response = Http::get("{$this->baseUrl}/genre/movie/list", [
            'api_key' => $this->apiKey,
        ]);

        return $response->json()['genres'] ?? [];
    }

    public function getRandomMovie(?string $genreId = null, string $type = 'trending')
    {
        // 1. If no specific genre filter is selected, pick randomly straight from your local database
        if (empty($genreId) && $type === 'trending') {
            $localMovie = Movie::inRandomOrder()->first();

            if ($localMovie) {
                return [
                    'id'           => $localMovie->tmdb_id,
                    'title'        => $localMovie->title,
                    'poster_path'  => $localMovie->poster_path,
                    'overview'     => $localMovie->overview,
                    'release_date' => $localMovie->release_date,
                    'vote_average' => $localMovie->vote_average,
                ];
            }
        }

        // 2. Fallback to TMDB API for live genre filtering or if local DB is empty
        $endpoint = match ($type) {
            'now_playing' => "{$this->baseUrl}/movie/now_playing",
            'popular'     => "{$this->baseUrl}/movie/popular",
            default       => "{$this->baseUrl}/trending/movie/week",
        };

        $params = ['api_key' => $this->apiKey];

        if (!empty($genreId)) {
            $endpoint = "{$this->baseUrl}/discover/movie";
            $params['with_genres'] = $genreId;
            $params['sort_by'] = 'popularity.desc';
        }

        $response = Http::get($endpoint, $params)->json();
        $movies = $response['results'] ?? [];

        if (empty($movies)) {
            return null;
        }

        return $movies[array_rand($movies)];
    }
}