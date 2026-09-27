<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
        $handler = static fn (Request $r, array $p): Response => new Response('');
        $this->router->get('/products', $handler);
        $this->router->get('/products/export.csv', $handler);
        $this->router->get('/products/{id}', $handler);
        $this->router->post('/products/{id}/delete', $handler);
    }

    public function testMatchesStaticRoutes(): void
    {
        [$status, $handler] = $this->router->match('GET', '/products');
        self::assertSame(200, $status);
        self::assertNotNull($handler);
    }

    public function testExtractsNumericParameters(): void
    {
        [$status, , $params] = $this->router->match('GET', '/products/1002');
        self::assertSame(200, $status);
        self::assertSame(['id' => '1002'], $params);
    }

    public function testOnlyDigitsMatchIdParameters(): void
    {
        self::assertSame(404, $this->router->match('GET', '/products/abc')[0]);
        self::assertSame(404, $this->router->match('GET', '/products/1;DROP')[0]);
    }

    public function testDotsInPatternsAreLiteral(): void
    {
        self::assertSame(200, $this->router->match('GET', '/products/export.csv')[0]);
        self::assertSame(404, $this->router->match('GET', '/products/exportXcsv')[0]);
    }

    public function testWrongMethodIs405AndUnknownPathIs404(): void
    {
        self::assertSame(405, $this->router->match('GET', '/products/5/delete')[0]);
        self::assertSame(404, $this->router->match('GET', '/nope')[0]);
    }

    public function testHeadIsTreatedAsGet(): void
    {
        self::assertSame(200, $this->router->match('HEAD', '/products')[0]);
    }
}
