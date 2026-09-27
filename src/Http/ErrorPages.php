<?php

declare(strict_types=1);

namespace App\Http;

use App\Auth;
use App\View;

/** Friendly error pages (and JSON errors for /api). Works even when the database is down. */
final class ErrorPages
{
    public function __construct(private readonly View $view)
    {
    }

    public function render(Request $request, int $status): Response
    {
        [$title, $message] = match ($status) {
            404 => ['Page not found', 'That page doesn’t exist or may have been moved.'],
            405 => ['Method not allowed', 'That action isn’t available here.'],
            503 => ['Service unavailable', 'The inventory database can’t be reached right now. Please try again in a moment.'],
            default => ['Something went wrong', 'An unexpected error occurred. It has been logged; please try again.'],
        };
        if ($request->wantsJson()) {
            return Response::json(['error' => $title], $status);
        }
        $html = $this->view->render(
            'errors/error',
            ['title' => $title, 'status' => $status, 'message' => $message, 'active' => ''],
            Auth::check() && $status !== 503 ? 'layout' : 'guest',
        );
        return new Response($html, $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }
}
