<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Auth;
use App\Session;
use PHPUnit\Framework\TestCase;

final class AuthAndSessionTest extends TestCase
{
    protected function setUp(): void
    {
        $_SESSION = [];
    }

    public function testVerifiesModernHashes(): void
    {
        $hash = Auth::hash('correct horse');
        self::assertTrue(Auth::verifyPassword('correct horse', $hash));
        self::assertFalse(Auth::verifyPassword('wrong', $hash));
        self::assertFalse(Auth::needsRehash($hash));
    }

    public function testVerifiesLegacySha256HashesAndFlagsThemForUpgrade(): void
    {
        // The original IT-202 scripts stored SHA2(password, 256).
        $legacy = hash('sha256', 'securePass123');
        self::assertTrue(Auth::verifyPassword('securePass123', $legacy));
        self::assertTrue(Auth::verifyPassword('securePass123', strtoupper($legacy)));
        self::assertFalse(Auth::verifyPassword('securepass123', $legacy));
        self::assertTrue(Auth::needsRehash($legacy));
    }

    public function testUnknownAccountNeverVerifies(): void
    {
        self::assertFalse(Auth::verifyPassword('anything', null));
    }

    public function testLoginAndLogout(): void
    {
        Auth::login(['id' => 1, 'name' => 'Alex Morgan', 'firstName' => 'Alex', 'email' => 'a@example.com']);
        self::assertTrue(Auth::check());
        self::assertSame('Alex', Auth::user()['firstName'] ?? null);

        Auth::logout();
        self::assertFalse(Auth::check());
    }

    public function testCsrfTokens(): void
    {
        $token = Session::csrfToken();
        self::assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
        self::assertSame($token, Session::csrfToken(), 'token is stable within a session');
        self::assertTrue(Session::validCsrf($token));
        self::assertFalse(Session::validCsrf(''));
        self::assertFalse(Session::validCsrf(str_repeat('0', 64)));
    }

    public function testLoggingInRotatesTheCsrfToken(): void
    {
        $before = Session::csrfToken();
        Auth::login(['id' => 1, 'name' => 'A B', 'firstName' => 'A', 'email' => 'a@example.com']);
        self::assertNotSame($before, Session::csrfToken());
    }

    public function testFlashMessagesAreShownOnce(): void
    {
        Session::flash('success', 'Saved.');
        self::assertSame([['type' => 'success', 'message' => 'Saved.']], Session::takeFlashes());
        self::assertSame([], Session::takeFlashes());
    }
}
