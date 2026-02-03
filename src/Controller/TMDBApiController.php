<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

class TMDBApiController extends AbstractController
{

    private $api_key;

    public function __construct()
    {
        $this->api_key = $_ENV['TMDB_API_KEY'];
    }

    #[Route('/api/tmdb/search', name: 'tmdbapi_fetchmovie', methods: ['GET'])]
    public function getMovieDetail(Request $request, HttpClientInterface $client): JsonResponse {
        
       $query = $request->query->get('q', '');
        if (!$query) {
            return new JsonResponse(['results' => []]);
        }

        $response = $client->request('GET', 'https://api.themoviedb.org/3/search/movie', [
            'query' => [
                'api_key' => $this->api_key,
                'query' => $query,
                'language' => 'fr-FR',
            ],
        ]);

        $fetchedData = $response->toArray();

        return new JsonResponse(['results' => $fetchedData['results'] ?? []]);
    }

    #[Route('/api/tmdb/searchmoviegenres', name: 'tmdbapi_fetchmoviegenres', methods: ['GET'])]
    public function getMovieGenresList(HttpClientInterface $client): JsonResponse {
        
        $response = $client->request('GET', 'https://api.themoviedb.org/3/genre/movie/list', [
            'query' => [
                'api_key' => $this->api_key,
                'language' => 'fr-FR',
            ],
        ]);

        $fetchedData = $response->toArray();

        return new JsonResponse(['genres' => $fetchedData['genres'] ?? []]);
    }
}