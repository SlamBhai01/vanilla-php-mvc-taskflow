<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void  { $this->routes['GET'][$uri] = $action; }
    public function post(string $uri, array $action): void { $this->routes['POST'][$uri] = $action; }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';

        if (isset($this->routes[$method][$uri])) {
            [$controllerClass, $methodName] = $this->routes[$method][$uri];
            $controller = new $controllerClass();
            $controller->$methodName();
        } else {
            http_response_code(404);
            echo "<h2>404 - Page Not Found</h2>";
        }
    }
}