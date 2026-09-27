<?php

declare(strict_types=1);

// Front controller: every request that isn't a static file comes through here.

use App\App;
use App\Config;
use App\Database;
use App\Http\ErrorPages;
use App\Http\Request;
use App\Session;
use App\View;

// Let PHP's built-in dev server serve real files (CSS, JS, images) itself.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . (string) parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

ini_set('display_errors', Config::get('APP_DEBUG') === 'true' ? '1' : '0');
Session::start();

$request = Request::fromGlobals();
$view = new View(dirname(__DIR__) . '/templates');

$app = null;
try {
    $app = new App(Database::connect(), $view);
    $response = $app->handle($request);
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    // No app means the connection itself failed.
    $response = (new ErrorPages($view))->render($request, $app === null ? 503 : 500);
} catch (Throwable $e) {
    error_log((string) $e);
    $response = (new ErrorPages($view))->render($request, 500);
}

foreach (App::SECURITY_HEADERS as $name => $value) {
    header($name . ': ' . $value);
}
if (!isset($response->headers['Cache-Control'])) {
    header('Cache-Control: no-store');
}
$response->send();
