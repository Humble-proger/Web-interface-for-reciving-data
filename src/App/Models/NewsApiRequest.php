<?php

namespace App\Models;

use App\Models\Env;
use App\Models\CurlRequest;

class NewsApiRequest
{
    private $apiKey;

    public function __construct()
    {
        if (Env::has('NEWS_API_KEY') === false) {
            throw new \Exception('NEWS_API_KEY is not set in the environment variables.');
        }
        $this->apiKey = Env::get('NEWS_API_KEY');
    }

    public function getTopHeadlines(string $country = 'us'): array
    {
        $response = CurlRequest::sendGetRequest("https://newsapi.org/v2/top-headlines", [
            'country' => $country,
            'apiKey' => $this->apiKey
        ]);

        return json_decode($response, true);
    }
}