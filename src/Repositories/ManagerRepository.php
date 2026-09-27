<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * @phpstan-type Manager array{CulinaryKnifeSetManagerID: int, emailAddress: string, password: string, pronouns: string, firstName: string, lastName: string, dateCreated: string}
 */
final class ManagerRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    /** @return Manager|null */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM CulinaryKnifeSetManagers WHERE emailAddress = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        /** @var Manager|false $row */
        return $row === false ? null : $row;
    }

    /** @return Manager|null */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM CulinaryKnifeSetManagers WHERE CulinaryKnifeSetManagerID = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        /** @var Manager|false $row */
        return $row === false ? null : $row;
    }

    public function updatePasswordHash(int $id, string $hash): void
    {
        $this->db->prepare('UPDATE CulinaryKnifeSetManagers SET password = ? WHERE CulinaryKnifeSetManagerID = ?')
            ->execute([$hash, $id]);
    }
}
