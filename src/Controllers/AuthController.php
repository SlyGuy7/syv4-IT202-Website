<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\LoginThrottle;
use App\Repositories\ManagerRepository;
use App\Session;
use App\View;

final class AuthController extends Controller
{
    public function __construct(
        View $view,
        private readonly ManagerRepository $managers,
        private readonly LoginThrottle $throttle,
    ) {
        parent::__construct($view);
    }

    /** @param array<string, string> $params */
    public function showLogin(Request $request, array $params): Response
    {
        if (Auth::check()) {
            return Response::redirect('/');
        }
        return $this->loginPage('', null);
    }

    /** @param array<string, string> $params */
    public function login(Request $request, array $params): Response
    {
        $email = strtolower($request->input('email'));
        $password = $request->secret('password');

        if ($email === '' || $password === '') {
            return $this->loginPage($email, 'Enter your email and password.', 422);
        }
        if ($this->throttle->tooManyAttempts($email, $request->ip())) {
            return $this->loginPage($email, 'Too many failed attempts. Please wait ' . LoginThrottle::WINDOW_MINUTES . ' minutes and try again.', 429);
        }

        $manager = $this->managers->findByEmail($email);
        $valid = Auth::verifyPassword($password, $manager['password'] ?? null);
        if ($manager === null || !$valid) {
            $this->throttle->recordFailure($email, $request->ip());
            return $this->loginPage($email, 'That email and password don’t match an account.', 422);
        }

        // Upgrade old SHA-256 hashes to bcrypt the first time someone logs in with them.
        if (Auth::needsRehash($manager['password'])) {
            $this->managers->updatePasswordHash($manager['CulinaryKnifeSetManagerID'], Auth::hash($password));
        }
        $this->throttle->clear($email);

        Auth::login([
            'id' => $manager['CulinaryKnifeSetManagerID'],
            'name' => trim($manager['firstName'] . ' ' . $manager['lastName']),
            'firstName' => $manager['firstName'],
            'email' => $manager['emailAddress'],
        ]);
        Session::flash('success', "Welcome back, {$manager['firstName']}.");
        return Response::redirect('/');
    }

    /** @param array<string, string> $params */
    public function logout(Request $request, array $params): Response
    {
        Auth::logout();
        Session::flash('success', 'You’ve been signed out.');
        return Response::redirect('/login');
    }

    private function loginPage(string $email, ?string $error, int $status = 200): Response
    {
        return new Response(
            $this->view->render('auth/login', ['title' => 'Sign in', 'email' => $email, 'error' => $error], 'guest'),
            $status,
            ['Content-Type' => 'text/html; charset=utf-8'],
        );
    }
}
