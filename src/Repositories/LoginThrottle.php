<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/** Slows down password guessing: too many failures for one account or from one IP locks logins for a while. */
final class LoginThrottle
{
    public const WINDOW_MINUTES = 15;
    public const MAX_PER_EMAIL = 5;
    public const MAX_PER_IP = 20;

    public function __construct(private readonly PDO $db)
    {
    }

    public function tooManyAttempts(string $email, string $ip): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(email = ?), 0) AS byEmail, COUNT(*) AS byIp
               FROM LoginAttempts
              WHERE (email = ? OR ip = ?) AND attemptedAt > NOW() - INTERVAL ' . self::WINDOW_MINUTES . ' MINUTE'
        );
        $stmt->execute([$email, $email, $ip]);
        $row = $stmt->fetch();
        return (int) $row['byEmail'] >= self::MAX_PER_EMAIL || (int) $row['byIp'] >= self::MAX_PER_IP;
    }

    public function recordFailure(string $email, string $ip): void
    {
        $this->db->prepare('INSERT INTO LoginAttempts (email, ip, attemptedAt) VALUES (?, ?, NOW())')->execute([$email, $ip]);
        // Keep the table small.
        $this->db->exec('DELETE FROM LoginAttempts WHERE attemptedAt < NOW() - INTERVAL 1 DAY');
    }

    public function clear(string $email): void
    {
        $this->db->prepare('DELETE FROM LoginAttempts WHERE email = ?')->execute([$email]);
    }
}
