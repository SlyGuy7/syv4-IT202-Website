<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * @phpstan-type Category array{CategoryID: int, CategoryCode: string, CategoryName: string, AisleNumber: int, DateCreated: string}
 * @phpstan-type CategorySummary array{CategoryID: int, CategoryCode: string, CategoryName: string, AisleNumber: int, DateCreated: string, ProductCount: int, ListValue: string}
 */
final class CategoryRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    /** @return list<CategorySummary> Every category with its product count and total list value. */
    public function allWithTotals(): array
    {
        $rows = $this->db->query(
            'SELECT c.CategoryID, c.CategoryCode, c.CategoryName, c.AisleNumber, c.DateCreated,
                    COUNT(p.ProductID) AS ProductCount, COALESCE(SUM(p.ListPrice), 0) AS ListValue
               FROM CulinaryKnifeCategories c
               LEFT JOIN CulinaryKnifeProducts p ON p.CategoryID = c.CategoryID
              GROUP BY c.CategoryID, c.CategoryCode, c.CategoryName, c.AisleNumber, c.DateCreated
              ORDER BY c.CategoryName'
        )->fetchAll();

        /** @var list<CategorySummary> */
        return array_map(static function (array $row): array {
            $row['ProductCount'] = (int) $row['ProductCount'];
            $row['ListValue'] = (string) $row['ListValue'];
            return $row;
        }, $rows);
    }

    /** @return array<int, string> Category id => name, for select menus. */
    public function options(): array
    {
        $options = [];
        foreach ($this->db->query('SELECT CategoryID, CategoryName FROM CulinaryKnifeCategories ORDER BY CategoryName') as $row) {
            $options[(int) $row['CategoryID']] = (string) $row['CategoryName'];
        }
        return $options;
    }

    /** @return Category|null */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM CulinaryKnifeCategories WHERE CategoryID = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        /** @var Category|false $row */
        return $row === false ? null : $row;
    }

    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM CulinaryKnifeCategories WHERE CategoryID = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }

    public function codeTaken(string $code, ?int $exceptId = null): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM CulinaryKnifeCategories WHERE CategoryCode = ? AND CategoryID <> ?');
        $stmt->execute([$code, $exceptId ?? -1]);
        return $stmt->fetchColumn() !== false;
    }

    public function nextId(): int
    {
        $max = (int) $this->db->query('SELECT COALESCE(MAX(CategoryID), 0) FROM CulinaryKnifeCategories')->fetchColumn();
        return (intdiv($max, 100) + 1) * 100;
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM CulinaryKnifeCategories')->fetchColumn();
    }

    public function productCount(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM CulinaryKnifeProducts WHERE CategoryID = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array{CategoryID: int, CategoryCode: string, CategoryName: string, AisleNumber: int} $data */
    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO CulinaryKnifeCategories (CategoryID, CategoryCode, CategoryName, AisleNumber, DateCreated)
             VALUES (?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$data['CategoryID'], $data['CategoryCode'], $data['CategoryName'], $data['AisleNumber']]);
    }

    /** @param array{CategoryCode: string, CategoryName: string, AisleNumber: int} $data */
    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE CulinaryKnifeCategories SET CategoryCode = ?, CategoryName = ?, AisleNumber = ? WHERE CategoryID = ?'
        );
        $stmt->execute([$data['CategoryCode'], $data['CategoryName'], $data['AisleNumber'], $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM CulinaryKnifeCategories WHERE CategoryID = ?')->execute([$id]);
    }
}
