<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Maps "METHOD /path/{id}" to a handler. Only routes registered here can run, which replaces the
 * old index.php?content=<any file> include.
 */
final class Router
{
    /** @var list<array{string, string, callable(Request, array<string, string>): Response}> */
    private array $routes = [];

    /** @param callable(Request, array<string, string>): Response $handler */
    public function get(string $pattern, callable $handler): void
    {
        $this->routes[] = ['GET', $this->compile($pattern), $handler];
    }

    /** @param callable(Request, array<string, string>): Response $handler */
    public function post(string $pattern, callable $handler): void
    {
        $this->routes[] = ['POST', $this->compile($pattern), $handler];
    }

    /**
     * @return array{0: int, 1: (callable(Request, array<string, string>): Response)|null, 2: array<string, string>}
     */
    public function match(string $method, string $path): array
    {
        $method = $method === 'HEAD' ? 'GET' : $method;
        $pathExists = false;

        foreach ($this->routes as [$routeMethod, $regex, $handler]) {
            if (preg_match($regex, $path, $matches) !== 1) {
                continue;
            }
            if ($routeMethod !== $method) {
                $pathExists = true;
                continue;
            }
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return [200, $handler, $params];
        }

        return [$pathExists ? 405 : 404, null, []];
    }

    private function compile(string $pattern): string
    {
        $quoted = preg_quote($pattern, '#');
        return '#^' . preg_replace('#\\\\\{(\w+)\\\\\}#', '(?P<$1>[0-9]{1,9})', $quoted) . '$#';
    }
}
