<?php

namespace App\Services;

use GuzzleHttp\Client;

class OmdbService
{
    protected $client;
    public function __construct(Client $client)
    {
        $this->client = new Client([
            'base_uri' => 'http://www.omdbapi.com/',
        ]);
    }

    public function search($query, $page = 1){
            $response = $this->client->get('', [
                'query' => [
                    's' => $query,
                    'page' => $page,
                    'apikey' => env('OMDB_API_KEY'),
                ]
            ]);
            return json_decode($response->getBody(), true);
    }

    public function detail($id) {
        $response = $this->client->get('', [
            'query' => [
                'i' => $id,
                'apikey' => env('OMDB_API_KEY'),
            ]
        ]);
        return json_decode($response->getBody(), true);
    }
}