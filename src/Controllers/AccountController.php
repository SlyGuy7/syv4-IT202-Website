<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Auth;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\ManagerRepository;
use App\Session;
use App\View;

final class AccountController extends Controller
{
    public const MIN_PASSWORD = 8;

    public function __construct(View $view, private readonly ManagerRepository $managers)
    {
        parent::__construct($view);
    }

    /** @param array<string, string> $params */
    public function show(Request $request, array $params): Response
    {
        return $this->page([]);
    }

    /** @param array<string, string> $params */
    public function updatePassword(Request $request, array $params): Response
    {
        $user = Auth::user();
        $manager = $user === null ? null : $this->managers->find($user['id']);
        if ($manager === null) {
            Auth::logout();
            return Response::redirect('/login');
        }

        $current = $request->secret('current_password');
        $new = $request->secret('new_password');
        $confirm = $request->secret('confirm_password');

        $errors = [];
        if (!Auth::verifyPassword($current, $manager['password'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (mb_strlen($new) < self::MIN_PASSWORD) {
            $errors['new_password'] = 'Use at least ' . self::MIN_PASSWORD . ' characters.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'Choose a password you aren’t already using.';
        }
        if ($confirm !== $new) {
            $errors['confirm_password'] = 'The passwords don’t match.';
        }
        if ($errors !== []) {
            return $this->page($errors, 422);
        }

        $this->managers->updatePasswordHash($manager['CulinaryKnifeSetManagerID'], Auth::hash($new));
        Session::regenerate();
        Session::flash('success', 'Your password has been changed.');
        return Response::redirect('/account');
    }

    /** @param array<string, string> $errors */
    private function page(array $errors, int $status = 200): Response
    {
        $user = Auth::user();
        $manager = $user === null ? null : $this->managers->find($user['id']);
        return $this->render('account', [
            'title' => 'Account',
            'active' => 'account',
            'manager' => $manager,
            'errors' => $errors,
        ], $status);
    }
}
