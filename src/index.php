<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Router;
use App\Models\Env;
use App\Models\GNewsPrepareData;
use App\Models\NewsApiPrepareData;
use App\Models\OpenMeteoPrepareData;
use App\Models\VisualCrossingPrepareData;

Env::load();

$requiredEnvVars = ['NEWS_API_KEY'];

foreach ($requiredEnvVars as $var) {
    if (!Env::has($var)) {
        http_response_code(500);
        echo "Error: Required environment variable '$var' is not set.";
        exit;
    }
}

// TODO: Implement a way to load services from a configuration file
define('SERVICES', [
    'newsApi' => [
        'name' => 'News API',
        'url' => 'https://newsapi.org/v2/everything',
        //'url' => 'https://newsapi.org/v2/top-headlines',
        'params' => [
            'q' => 'tesla',
            //'country' => 'us',
            'apiKey' => Env::get('NEWS_API_KEY'),
            'pageSize' => 100
        ],
        'ttl' => 600,
        'validator' => NewsApiPrepareData::class
    ],
    'openMeteo' => [
        'name' => 'Open-Meteo',
        'url' => 'https://api.open-meteo.com/v1/forecast',
        'params' => [
            'latitude' => '55.7558,51.5074,40.7128,35.6762,39.9042,48.8566,52.5200,41.9028,40.4168,25.2048,-33.8688,-22.9068,30.0444,28.6139,31.2304,19.0760,34.0522,41.8781,29.7604,43.6532,49.2827,1.3521,13.7563,37.5665,22.3193,41.0082,50.4501,53.9045,43.2383,41.2995',
            'longitude' => '55.7558,51.5074,40.7128,35.6762,39.9042,48.8566,52.5200,41.9028,40.4168,25.2048,-33.8688,-22.9068,30.0444,28.6139,31.2304,19.0760,34.0522,41.8781,29.7604,43.6532,49.2827,1.3521,13.7563,37.5665,22.3193,41.0082,50.4501,53.9045,43.2383,41.2995',
            'current_weather' => true
        ],
        'ttl' => 900,
        'points' => [
            ['city' => 'Moscow', 'country' => 'Russia'],
            ['city' => 'London', 'country' => 'United Kingdom'],
            ['city' => 'New York', 'country' => 'USA'],
            ['city' => 'Tokyo', 'country' => 'Japan'],
            ['city' => 'Beijing', 'country' => 'China'],
            ['city' => 'Paris', 'country' => 'France'],
            ['city' => 'Berlin', 'country' => 'Germany'],
            ['city' => 'Rome', 'country' => 'Italy'],
            ['city' => 'Madrid', 'country' => 'Spain'],
            ['city' => 'Dubai', 'country' => 'UAE'],
            ['city' => 'Sydney', 'country' => 'Australia'],
            ['city' => 'Rio de Janeiro', 'country' => 'Brazil'],
            ['city' => 'Cairo', 'country' => 'Egypt'],
            ['city' => 'Delhi', 'country' => 'India'],
            ['city' => 'Shanghai', 'country' => 'China'],
            ['city' => 'Mexico City', 'country' => 'Mexico'],
            ['city' => 'Los Angeles', 'country' => 'USA'],
            ['city' => 'Chicago', 'country' => 'USA'],
            ['city' => 'Houston', 'country' => 'USA'],
            ['city' => 'Toronto', 'country' => 'Canada'],
            ['city' => 'Vancouver', 'country' => 'Canada'],
            ['city' => 'Singapore', 'country' => 'Singapore'],
            ['city' => 'Bangkok', 'country' => 'Thailand'],
            ['city' => 'Seoul', 'country' => 'South Korea'],
            ['city' => 'Hong Kong', 'country' => 'China (SAR)'],
            ['city' => 'Istanbul', 'country' => 'Turkey'],
            ['city' => 'Kyiv', 'country' => 'Ukraine'],
            ['city' => 'Minsk', 'country' => 'Belarus'],
            ['city' => 'Almaty', 'country' => 'Kazakhstan'],
            ['city' => 'Tashkent', 'country' => 'Uzbekistan']
        ],
        'validator' => OpenMeteoPrepareData::class
    ],
    'visualcrossing' => [
        'name' => 'Visual Crossing',
        'url' => 'https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/London,UK/last30days',
        'params' => [
            'key' => Env::get('VISUAL_CROSSING_WEATHER_API_KEY'),
            'include' => 'days'
        ],
        'ttl' => 900,
        'validator' => VisualCrossingPrepareData::class
    ],
    'gnews' => [
        'name' => 'GNews',
        'url' => 'https://gnews.io/api/v4/top-headlines',
        'params' => [
            'token' => Env::get('GNEWS_API_KEY'),
            'lang' => 'en',
            'country' => 'us',
            'max' => 100
        ],
        'ttl' => 600,
        'validator' => GNewsPrepareData::class
    ]
]);

session_start();

$router = new Router();

$router->get('/', 'HomeController@index');
$router->post('/content', 'ContentController@getContent');

$router->run();
