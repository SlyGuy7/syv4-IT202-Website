<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\Response;
use App\View;

abstract class Controller
{
    public function __construct(protected readonly View $view)
    {
    }

    /** @param array<string, mixed> $data */
    protected function render(string $template, array $data = [], int $status = 200): Response
    {
        return new Response($this->view->render($template, $data), $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    protected function notFound(string $message = 'That page doesn’t exist or may have been removed.'): Response
    {
        return $this->render('errors/error', ['title' => 'Not found', 'status' => 404, 'message' => $message], 404);
    }

    protected static function isDuplicateKey(\PDOException $e): bool
    {
        return ($e->errorInfo[1] ?? null) === 1062;
    }
}
