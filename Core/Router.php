<?php

namespace Core;

use Core\Middleware\Middleware;

Class Router
{
    protected array $routes = [];

    public function add($method, $uri, $controller): self
    {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'middleware' => null
        ];

        return $this;
    }
    
    public function get(string $uri, string $controller): self
    {
        return $this->add('GET', $uri, $controller);
    }

    public function post(string $uri, string $controller): self
    {
        return $this->add('POST', $uri, $controller);
    }

    public function delete(string $uri, string $controller): self
    {
        return $this->add('DELETE', $uri, $controller);
    }

    public function put(string $uri, string $controller): self
    {
        return $this->add('PUT', $uri, $controller);
    }

    public function patch(string $uri, string $controller): self
    {
        return $this->add('PATCH', $uri, $controller);
    }

    public function route($uri, $method): mixed
    {
        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === strtoupper($method)) {
                // apply Middleware
                Middleware::resolve($route['middleware']);

                return require base_path($route['controller'] . '.php');
            }
        }

        $this->abort();
        return false;
    }

    protected function abort($code = 404): void
    {
        http_response_code($code);
        require_once base_path('views/404.php');
        die();
    }

    public function middleware(string $middleware): self
    {
        $this->routes[array_key_last($this->routes)]['middleware'] = $middleware;

        return $this;
    }
}
