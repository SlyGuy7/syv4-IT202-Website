<?php

declare(strict_types=1);

namespace App;

/** Who is logged in, and how passwords are checked. */
final class Auth
{
    // Checked against when the email is unknown, so a miss takes as long as a wrong password.
    private const DUMMY_HASH = '$2y$10$C.1fB4deX6hIQXmMSCMH7OXxgJ0CvLAe8ySY1uBClhY6rCxd5e3zi';

    /** @return array{id: int, name: string, firstName: string, email: string}|null */
    public static function user(): ?array
    {
        $user = $_SESSION['manager'] ?? null;
        return is_array($user) ? $user : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /** @param array{id: int, name: string, firstName: string, email: string} $manager */
    public static function login(array $manager): void
    {
        Session::regenerate();
        $_SESSION['manager'] = $manager;
        unset($_SESSION['_csrf']);
    }

    public static function logout(): void
    {
        unset($_SESSION['manager'], $_SESSION['_csrf']);
        Session::regenerate();
    }

    /**
     * Accepts both modern password_hash() hashes and the legacy unsalted SHA-256 hashes created by
     * the original SQL scripts (SHA2(pw, 256)), so existing accounts keep working.
     */
    public static function verifyPassword(string $password, ?string $stored): bool
    {
        if ($stored === null) {
            password_verify($password, self::DUMMY_HASH);
            return false;
        }
        if (self::isLegacyHash($stored)) {
            return hash_equals(strtolower($stored), hash('sha256', $password));
        }
        return password_verify($password, $stored);
    }

    public static function needsRehash(string $stored): bool
    {
        return self::isLegacyHash($stored) || password_needs_rehash($stored, PASSWORD_DEFAULT);
    }

    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    private static function isLegacyHash(string $stored): bool
    {
        return preg_match('/^[0-9a-f]{64}$/i', $stored) === 1;
    }
}
