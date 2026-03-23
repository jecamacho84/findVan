<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $action): void
    {
        $this->map('GET', $path, $action);
    }

    public function post(string $path, array $action): void
    {
        $this->map('POST', $path, $action);
    }

    private function map(string $method, string $path, array $action): void
    {
        $this->routes[$method][$path] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $action = $this->routes[$method][$path] ?? null;
        if ($action === null) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Página não encontrada']);
            return;
        }
        [$controller, $handler] = $action;
        (new $controller())->{$handler}();
    }
}
