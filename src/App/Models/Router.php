<?php

namespace App\Models;

/**
 * Distribution of requests to different microservices
 */
class Router 
{
    private array $routes = [];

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

        if (!isset($this->routes[$method][$uri])) 
        {
            // TODO: Implement a way where route not found    
            http_response_code(404);
            echo 'Not found';
            return;
        }

        [$controller, $action] = explode('@', $this->routes[$method][$uri]);

        $controllerClass = "App\\Controllers\\$controller";
        $instance = new $controllerClass();

        $instance->$action();
    }
}