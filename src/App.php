<?php

declare(strict_types=1);

namespace App;

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Http\ErrorPages;
use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use App\Repositories\CategoryRepository;
use App\Repositories\LoginThrottle;
use App\Repositories\ManagerRepository;
use App\Repositories\ProductRepository;
use PDO;

final class App
{
    /** Sent with every response. The CSP allows only this site's own scripts and styles. */
    public const SECURITY_HEADERS = [
        'Content-Security-Policy' => "default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; "
            . "form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'",
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'Referrer-Policy' => 'same-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
    ];

    private readonly Router $router;

    public function __construct(PDO $db, private readonly View $view)
    {
        $this->router = $this->routes($db);
    }

    public function handle(Request $request): Response
    {
        [$status, $handler, $params] = $this->router->match($request->method, $request->path);
        if ($handler === null) {
            return $this->error($request, $status);
        }

        if ($request->method === 'POST' && !Session::validCsrf($request->input('_token'))) {
            if ($request->wantsJson()) {
                return Response::json(['error' => 'Invalid or expired form token.'], 419);
            }
            Session::flash('error', 'That form expired. Please try again.');
            return Response::redirect(Auth::check() ? $request->path : '/login');
        }

        return $handler($request, $params);
    }

    public function error(Request $request, int $status): Response
    {
        return (new ErrorPages($this->view))->render($request, $status);
    }

    private function routes(PDO $db): Router
    {
        $view = $this->view;
        $products = new ProductRepository($db);
        $categories = new CategoryRepository($db);
        $managers = new ManagerRepository($db);

        $auth = new AuthController($view, $managers, new LoginThrottle($db));
        $dashboard = new DashboardController($view, $products, $categories);
        $productPages = new ProductController($view, $products, $categories);
        $categoryPages = new CategoryController($view, $categories, $products);
        $account = new AccountController($view, $managers);

        $r = new Router();
        $r->get('/health', static function () use ($db): Response {
            $db->query('SELECT 1');
            return new Response('ok', 200, ['Content-Type' => 'text/plain', 'Cache-Control' => 'no-store']);
        });

        $r->get('/login', $auth->showLogin(...));
        $r->post('/login', $auth->login(...));
        $r->post('/logout', $auth->logout(...));

        $r->get('/', $this->guard($dashboard->index(...)));
        $r->get('/api/stats', $this->guard($dashboard->stats(...)));

        $r->get('/products', $this->guard($productPages->index(...)));
        $r->get('/products/export.csv', $this->guard($productPages->export(...)));
        $r->get('/products/new', $this->guard($productPages->create(...)));
        $r->post('/products', $this->guard($productPages->store(...)));
        $r->get('/products/{id}', $this->guard($productPages->show(...)));
        $r->get('/products/{id}/edit', $this->guard($productPages->edit(...)));
        $r->post('/products/{id}', $this->guard($productPages->update(...)));
        $r->post('/products/{id}/delete', $this->guard($productPages->destroy(...)));

        $r->get('/categories', $this->guard($categoryPages->index(...)));
        $r->get('/categories/new', $this->guard($categoryPages->create(...)));
        $r->post('/categories', $this->guard($categoryPages->store(...)));
        $r->get('/categories/{id}', $this->guard($categoryPages->show(...)));
        $r->get('/categories/{id}/edit', $this->guard($categoryPages->edit(...)));
        $r->post('/categories/{id}', $this->guard($categoryPages->update(...)));
        $r->post('/categories/{id}/delete', $this->guard($categoryPages->destroy(...)));

        $r->get('/account', $this->guard($account->show(...)));
        $r->post('/account/password', $this->guard($account->updatePassword(...)));

        return $r;
    }

    /**
     * Wraps a handler so it only runs for a logged-in manager.
     *
     * @param callable(Request, array<string, string>): Response $handler
     * @return callable(Request, array<string, string>): Response
     */
    private function guard(callable $handler): callable
    {
        return static function (Request $request, array $params) use ($handler): Response {
            if (Auth::check()) {
                return $handler($request, $params);
            }
            if ($request->wantsJson()) {
                return Response::json(['error' => 'Not signed in.'], 401);
            }
            if ($request->path !== '/') {
                Session::flash('info', 'Please sign in to continue.');
            }
            return Response::redirect('/login');
        };
    }
}
