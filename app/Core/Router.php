<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'PATCH' => [],
        'DELETE' => [],
    ];

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }
    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }
    public function put(string $path, callable|array $handler): void
    {
        $this->add('PUT', $path, $handler);
    }
    public function patch(string $path, callable|array $handler): void
    {
        $this->add('PATCH', $path, $handler);
    }
    public function delete(string $path, callable|array $handler): void
    {
        $this->add('DELETE', $path, $handler);
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $this->routes[$method][$this->normalize($path)] = $handler;
    }


    public function dispatch(string $method, string $uri): array
    {
        $method = $this->resolveMethod($method);

        // Si no soportamos el método devolvemos 405
        if (!isset($this->routes[$method])) {
            return Response::html('<h1>405</h1><p>Method Not Allowed</p>', 405);
        }

        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $path = $this->normalize($path);

        try {
            if (isset($this->routes[$method][$path])) {
                return $this->runHandler($this->routes[$method][$path], []);
            }

            foreach ($this->routes[$method] as $route => $handler) {
                $params = $this->match($route, $path);
                if ($params !== null) {
                    return $this->runHandler($handler, $params);
                }
            }

            $allowed = $this->allowedMethodsFor($path);
            if ($allowed !== []) {
                return Response::html('<h1>405</h1><p>Method Not Allowed</p>', 405);
            }

            return Response::html('<h1>404</h1><p>Not Found</p>', 404);
        } catch (Throwable $e) {
            return Response::html('<h1>500</h1><p>Server Error</p>', 500);
        }
    }

    private function resolveMethod(string $method): string
    {
        $method = strtoupper(trim($method));

        if ($method === 'POST') {
            $override = $_POST['_method'] ?? ($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'] ?? null);

            if(is_string($override) && $override !== '') {
                $override = strtoupper(trim($override));

                if(in_array($override, ['PUT','PATCH','DELETE'], true)) {
                    return $override;
                }
            }
        }
        return $method;
    }

    private function runHandler(callable|array $handler, array $params): array
    {
        if (is_array($handler)) {
            [$class, $action] = $handler;

            $controller = new $class();

            if(!method_exists($controller, $action)) {
                return Response::html('<h1>500</h1><p>Controller action not found</p>', 500);
            }

            return $controller->$action($params);
        }
        return $handler($params);
    }

    private function match(string $route, string $path): ?array
    {
        $routeParts = explode('/', trim($route, '/'));
        $pathParts = explode('/', trim($path, '/'));

        if (count($routeParts) !== count($pathParts)) {
            return null;
        }

        $params = [];

        foreach ($routeParts as $i => $rp) {
            $pp = $pathParts[$i];

            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $rp, $m)) {
                $params[$m[1]] = $pp;
                continue;
            }

            if ($rp != $pp) {
                return null;
            }
        }
        return $params;
    }

    private function allowedMethodsFor(string $path): array
    {
        $allowed = [];

        foreach ($this->routes as $method => $table) {
            if (isset($table[$path])) {
                $allowed[] = $method;
                continue;
            }

            foreach ($table as $route => $_handler) {
                if ($this->match($route, $path) !== null) {
                    $allowed[] = $method;
                    break;
                }
            }
        }
        return $allowed;
    }

    private function normalize(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $path = rtrim($path, '/');
        return $path === '' ? '/' : $path;
    }
}
