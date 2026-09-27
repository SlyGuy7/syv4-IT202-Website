<?php

declare(strict_types=1);

// Loads App\* classes from src/ and the view helpers. Used by the web front controller and the tests,
// so the app has no runtime Composer dependencies.
spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

require __DIR__ . '/helpers.php';

App\Config::load(dirname(__DIR__));
date_default_timezone_set(App\Config::get('APP_TIMEZONE', 'America/New_York'));
