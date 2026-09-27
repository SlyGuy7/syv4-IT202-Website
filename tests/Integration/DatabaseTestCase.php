<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Config;
use PDO;
use PHPUnit\Framework\TestCase;

/**
 * Runs against a real MySQL database, rebuilt from database/schema.sql and seed.sql for each test class.
 * Every test runs inside a transaction that is rolled back afterwards.
 *
 * Connection: TEST_DB_HOST / TEST_DB_PORT / TEST_DB_NAME (default knives_test) / TEST_DB_USER / TEST_DB_PASSWORD,
 * falling back to the app's DB_* settings. Tests are skipped when no database is reachable, unless
 * REQUIRE_DB=1 (as in CI), in which case they fail.
 */
abstract class DatabaseTestCase extends TestCase
{
    private static ?PDO $shared = null;
    protected PDO $db;

    public static function setUpBeforeClass(): void
    {
        $pdo = self::connect();
        if ($pdo === null) {
            return;
        }
        foreach (['LoginAttempts', 'CulinaryKnifeProducts', 'CulinaryKnifeCategories', 'CulinaryKnifeSetManagers'] as $table) {
            $pdo->exec("DROP TABLE IF EXISTS $table");
        }
        $root = dirname(__DIR__, 2) . '/database/';
        foreach (['schema.sql', 'seed.sql'] as $file) {
            foreach (self::statements((string) file_get_contents($root . $file)) as $sql) {
                $pdo->exec($sql);
            }
        }
    }

    protected function setUp(): void
    {
        $pdo = self::connect();
        if ($pdo === null) {
            self::markTestSkipped('No test database available (set TEST_DB_* or REQUIRE_DB=1).');
        }
        $this->db = $pdo;
        $this->db->beginTransaction();
        $_SESSION = [];
    }

    protected function tearDown(): void
    {
        if (isset($this->db) && $this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }

    private static function connect(): ?PDO
    {
        if (self::$shared !== null) {
            return self::$shared;
        }
        // A TEST_ variable that is set (even to an empty password) wins over the app's own setting.
        $setting = static fn (string $key, string $default): string => getenv('TEST_' . $key) !== false
            ? (string) getenv('TEST_' . $key)
            : Config::get($key, $default);
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $setting('DB_HOST', '127.0.0.1'),
            $setting('DB_PORT', '3306'),
            (getenv('TEST_DB_NAME') ?: '') !== '' ? (string) getenv('TEST_DB_NAME') : 'knives_test',
        );
        try {
            self::$shared = new PDO($dsn, $setting('DB_USER', 'root'), $setting('DB_PASSWORD', ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
            if (getenv('REQUIRE_DB') === '1') {
                throw $e;
            }
            return null;
        }
        return self::$shared;
    }

    /** @return list<string> Statements from a .sql file (comments stripped, split on semicolons at line ends). */
    private static function statements(string $sql): array
    {
        $sql = (string) preg_replace('/^\s*--.*$/m', '', $sql);
        $parts = preg_split('/;\s*$/m', $sql) ?: [];
        return array_values(array_filter(array_map('trim', $parts), static fn (string $s): bool => $s !== ''));
    }
}
