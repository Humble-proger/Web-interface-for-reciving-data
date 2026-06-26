<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Router;
use App\Models\Env;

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
        'url' => 'https://newsapi.org/v2/top-headlines',
        'params' => [
            'country' => 'us',
            'apiKey' => Env::get('NEWS_API_KEY')
        ]
    ]
]);

session_start();

$router = new Router();

$router->get('/', 'HomeController@index');
$router->get('/content', 'ContentController@getContent');

$router->run();