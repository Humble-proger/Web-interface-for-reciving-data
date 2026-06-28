<?php

namespace App\Core;

/**
 * Distribution of requests to different microservices
 */
class Router 
{
    private array $routes = [];
    private const NOT_FOUND_CONTROLLER = 'NotFoundController@index';

    /**
     * Connect a listener for GET requests
     * @param string $path Path to file with microservice class
     * @param string $handler Name of the microservice class
     * @return void
     */
    public function get(string $path, string $handler) 
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * Connect a listener for POST requests
     * @param string $path Path to file with microservice class
     * @param string $handler Name of the microservice class
     * @return void
     */
    public function post(string $path, string $handler) 
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * React to the request
     * @return void
     */
    public function run() 
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        [$controller, $action] = isset($this->routes[$method][$uri])
            ? explode('@', $this->routes[$method][$uri]) 
            : explode('@', self::NOT_FOUND_CONTROLLER);

        $controllerClass = "App\\Controllers\\$controller";
        $instance = new $controllerClass();

        $instance->$action();
    }
}