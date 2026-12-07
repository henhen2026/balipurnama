<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int,array{method:string,path:string,handler:mixed,middleware:array<int,string>}> */
    private array $routes = [];

    public function get(string $path, mixed $handler, array $middleware = []): self
    {
        return $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, mixed $handler, array $middleware = []): self
    {
        return $this->add('POST', $path, $handler, $middleware);
    }

    public function add(string $method, string $path, mixed $handler, array $middleware = []): self
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => '/' . trim($path, '/'),
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
        return $this;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        $path = '/' . trim($path, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            $regex = $this->toRegex($route['path']);
            if (!preg_match($regex, $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $params = array_map('urldecode', $matches);

            if ($method === 'POST') {
                Csrf::validateOrFail();
            }

            foreach ($route['middleware'] as $middleware) {
                match ($middleware) {
                    'auth'        => Auth::requireLogin(),
                    'guest'       => Auth::guestOnly(),
                    'superadmin'  => Auth::requireRole('superadmin'),
                    default       => throw new \RuntimeException('Unknown middleware: ' . $middleware),
                };
            }

            $handler = $route['handler'];
            if (is_array($handler)) {
                [$class, $action] = $handler;
                $fixed = array_slice($handler, 2);
                $controller = new $class();
                $controller->{$action}(...array_merge($fixed, $params));
            } elseif (is_callable($handler)) {
                $handler(...$params);
            } else {
                throw new \RuntimeException('Invalid route handler.');
            }
            return;
        }

        throw new HttpException(404, 'Halaman tidak ditemukan.');
    }

    private function toRegex(string $path): string
    {
        if ($path === '/') {
            return '#^/$#';
        }
        $segments = explode('/', trim($path, '/'));
        $parts = [];
        foreach ($segments as $segment) {
            if (preg_match('/^\{(\w+)\}$/', $segment)) {
                $parts[] = '([^/]+)';
            } else {
                $parts[] = preg_quote($segment, '#');
            }
        }
        return '#^/' . implode('/', $parts) . '$#';
    }
}
