<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Movie;

class FetchMoviesCommand extends Command
{
    protected $signature = 'movies:fetch';
    protected $description = 'Populate database with trending, popular, and classic old movies from TMDB';

    public function handle()
    {
        $apiKey = env('TMDB_API_KEY');

        if (!$apiKey) {
            $this->error('TMDB_API_KEY is not set in your .env file!');
            return Command::FAILURE;
        }

        $this->info('Starting movie import...');

        // 1. Fetch Trending Movies (Multiple Pages)
        $this->fetchFromEndpoint("https://api.themoviedb.org/3/trending/movie/week", ['api_key' => $apiKey], pages: 3);

        // 2. Fetch Popular Movies
        $this->fetchFromEndpoint("https://api.themoviedb.org/3/movie/popular", ['api_key' => $apiKey], pages: 3);

        // 3. Fetch Classics/Old Movies (Released between 1970 and 2005)
        $this->fetchFromEndpoint("https://api.themoviedb.org/3/discover/movie", [
            'api_key' => $apiKey,
            'sort_by' => 'vote_count.desc',
            'primary_release_date.gte' => '1970-01-01',
            'primary_release_date.lte' => '2005-12-31',
        ], pages: 5);

        $this->info('Movie database populated successfully!');
        return Command::SUCCESS;
    }

    private function fetchFromEndpoint(string $url, array $params, int $pages = 1)
    {
        for ($page = 1; $page <= $pages; $page++) {
            $params['page'] = $page;
            $response = Http::get($url, $params);

            if ($response->successful()) {
                $movies = $response->json()['results'] ?? [];

                foreach ($movies as $movieData) {
                    Movie::updateOrCreate(
                        ['tmdb_id' => $movieData['id']],
                        [
                            'title'        => $movieData['title'] ?? 'Untitled',
                            'poster_path'  => $movieData['poster_path'] ?? null,
                            'overview'     => $movieData['overview'] ?? '',
                            'release_date' => $movieData['release_date'] ?? null,
                            'vote_average' => $movieData['vote_average'] ?? 0.0,
                        ]
                    );
                }
            }
        }
    }
}