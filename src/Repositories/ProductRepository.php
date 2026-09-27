<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * @phpstan-type Product array{ProductID: int, ProductCode: string, ProductName: string, Description: string, BladeMaterial: string, CategoryID: int, WholesalePrice: string, ListPrice: string, DateCreated: string, CategoryName: string|null}
 * @phpstan-type ProductInput array{ProductCode: string, ProductName: string, Description: string, BladeMaterial: string, CategoryID: int, WholesalePrice: string, ListPrice: string}
 * @phpstan-type NewProduct array{ProductID: int, ProductCode: string, ProductName: string, Description: string, BladeMaterial: string, CategoryID: int, WholesalePrice: string, ListPrice: string}
 * @phpstan-type Stats array{products: int, categories: int, listTotal: float, wholesaleTotal: float, avgMargin: float, belowCost: int}
 */
final class ProductRepository
{
    public const PER_PAGE = 10;

    /** Columns the list can be sorted by. Only these reach the SQL. */
    public const SORTS = [
        'id' => 'p.ProductID',
        'code' => 'p.ProductCode',
        'name' => 'p.ProductName',
        'category' => 'c.CategoryName',
        'material' => 'p.BladeMaterial',
        'wholesale' => 'p.WholesalePrice',
        'price' => 'p.ListPrice',
        'margin' => '(p.ListPrice - p.WholesalePrice)',
        'created' => 'p.DateCreated',
    ];

    private const SELECT = 'SELECT p.*, c.CategoryName
                              FROM CulinaryKnifeProducts p
                              LEFT JOIN CulinaryKnifeCategories c ON c.CategoryID = p.CategoryID';

    public function __construct(private readonly PDO $db)
    {
    }

    /**
     * Filtered, sorted, paginated product list.
     *
     * @return array{items: list<Product>, total: int}
     */
    public function search(string $term = '', ?int $categoryId = null, string $sort = 'name', string $dir = 'asc', int $page = 1, int $perPage = self::PER_PAGE): array
    {
        [$where, $params] = $this->filters($term, $categoryId);

        $count = $this->db->prepare('SELECT COUNT(*) FROM CulinaryKnifeProducts p' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $order = (self::SORTS[$sort] ?? self::SORTS['name']) . (strtolower($dir) === 'desc' ? ' DESC' : ' ASC');
        $stmt = $this->db->prepare(self::SELECT . $where . " ORDER BY $order, p.ProductID LIMIT :limit OFFSET :offset");
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, ($page - 1) * $perPage), PDO::PARAM_INT);
        $stmt->execute();

        /** @var list<Product> $items */
        $items = $stmt->fetchAll();
        return ['items' => $items, 'total' => $total];
    }

    /** @return list<Product> Every matching product, for the CSV export. */
    public function export(string $term = '', ?int $categoryId = null): array
    {
        [$where, $params] = $this->filters($term, $categoryId);
        $stmt = $this->db->prepare(self::SELECT . $where . ' ORDER BY p.ProductID');
        $stmt->execute($params);
        /** @var list<Product> */
        return $stmt->fetchAll();
    }

    /** @return Product|null */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.ProductID = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        /** @var Product|false $row */
        return $row === false ? null : $row;
    }

    /** @return list<Product> */
    public function inCategory(int $categoryId): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.CategoryID = ? ORDER BY p.ProductName');
        $stmt->execute([$categoryId]);
        /** @var list<Product> */
        return $stmt->fetchAll();
    }

    /** @return list<Product> */
    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' ORDER BY p.DateCreated DESC, p.ProductID DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        /** @var list<Product> */
        return $stmt->fetchAll();
    }

    /** @return list<Product> Products whose list price doesn't cover their wholesale cost. */
    public function belowCost(): array
    {
        /** @var list<Product> */
        return $this->db->query(self::SELECT . ' WHERE p.ListPrice < p.WholesalePrice ORDER BY (p.ListPrice - p.WholesalePrice)')->fetchAll();
    }

    /** @return Stats */
    public function stats(): array
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS products,
                    COALESCE(SUM(ListPrice), 0) AS listTotal,
                    COALESCE(SUM(WholesalePrice), 0) AS wholesaleTotal,
                    COALESCE(AVG(CASE WHEN ListPrice > 0 THEN (ListPrice - WholesalePrice) / ListPrice END), 0) AS avgMargin,
                    COALESCE(SUM(ListPrice < WholesalePrice), 0) AS belowCost
               FROM CulinaryKnifeProducts'
        )->fetch();
        $categories = $this->db->query('SELECT COUNT(*) FROM CulinaryKnifeCategories')->fetchColumn();

        return [
            'products' => (int) $row['products'],
            'categories' => (int) $categories,
            'listTotal' => round((float) $row['listTotal'], 2),
            'wholesaleTotal' => round((float) $row['wholesaleTotal'], 2),
            'avgMargin' => round((float) $row['avgMargin'], 4),
            'belowCost' => (int) $row['belowCost'],
        ];
    }

    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM CulinaryKnifeProducts WHERE ProductID = ?');
        $stmt->execute([$id]);
        return $stmt->fetchColumn() !== false;
    }

    public function codeTaken(string $code, ?int $exceptId = null): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM CulinaryKnifeProducts WHERE ProductCode = ? AND ProductID <> ?');
        $stmt->execute([$code, $exceptId ?? -1]);
        return $stmt->fetchColumn() !== false;
    }

    public function nextId(): int
    {
        return (int) $this->db->query('SELECT COALESCE(MAX(ProductID), 999) + 1 FROM CulinaryKnifeProducts')->fetchColumn();
    }

    /** @param NewProduct $data */
    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO CulinaryKnifeProducts
                (ProductID, ProductCode, ProductName, Description, BladeMaterial, CategoryID, WholesalePrice, ListPrice, DateCreated)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([
            $data['ProductID'], $data['ProductCode'], $data['ProductName'], $data['Description'],
            $data['BladeMaterial'], $data['CategoryID'], $data['WholesalePrice'], $data['ListPrice'],
        ]);
    }

    /** @param ProductInput $data */
    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE CulinaryKnifeProducts
                SET ProductCode = ?, ProductName = ?, Description = ?, BladeMaterial = ?,
                    CategoryID = ?, WholesalePrice = ?, ListPrice = ?
              WHERE ProductID = ?'
        );
        $stmt->execute([
            $data['ProductCode'], $data['ProductName'], $data['Description'], $data['BladeMaterial'],
            $data['CategoryID'], $data['WholesalePrice'], $data['ListPrice'], $id,
        ]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM CulinaryKnifeProducts WHERE ProductID = ?')->execute([$id]);
    }

    /** @return array{0: string, 1: array<string, string|int>} */
    private function filters(string $term, ?int $categoryId): array
    {
        $where = [];
        $params = [];
        if ($term !== '') {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $where[] = '(p.ProductName LIKE :q1 OR p.ProductCode LIKE :q2 OR p.BladeMaterial LIKE :q3 OR p.ProductID = :qid)';
            $params += [':q1' => $like, ':q2' => $like, ':q3' => $like, ':qid' => ctype_digit($term) ? (int) $term : -1];
        }
        if ($categoryId !== null) {
            $where[] = 'p.CategoryID = :category';
            $params[':category'] = $categoryId;
        }
        return [$where === [] ? '' : ' WHERE ' . implode(' AND ', $where), $params];
    }
}
