<?php

declare(strict_types=1);

namespace App;

/**
 * Settings come from real environment variables (Docker, CI) or, failing that, a .env file in the
 * project root (local development, shared hosting). Nothing secret is ever committed.
 */
final class Config
{
    /** @var array<string, string> */
    private static array $file = [];

    public static function load(string $root): void
    {
        self::$file = [];
        $path = $root . '/.env';
        if (!is_file($path)) {
            return;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            self::$file[trim($key)] = trim(trim($value), "\"'");
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        $env = getenv($key);
        if ($env !== false && $env !== '') {
            return $env;
        }
        return self::$file[$key] ?? $default;
    }
}
