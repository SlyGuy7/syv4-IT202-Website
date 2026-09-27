<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Repositories\ProductRepository;

final class ProductRepositoryTest extends DatabaseTestCase
{
    private ProductRepository $products;

    protected function setUp(): void
    {
        parent::setUp();
        $this->products = new ProductRepository($this->db);
    }

    public function testSearchReturnsAPageAndTheTotal(): void
    {
        $result = $this->products->search();
        self::assertSame(24, $result['total']);
        self::assertCount(ProductRepository::PER_PAGE, $result['items']);

        $last = $this->products->search(page: 3);
        self::assertCount(4, $last['items']);
    }

    public function testSearchMatchesNameCodeMaterialAndId(): void
    {
        self::assertSame(3, $this->products->search('chef')['total'], 'matches name, case-insensitively');
        self::assertSame('NAKIRI', $this->products->search('nakiri')['items'][0]['ProductCode']);
        self::assertSame(2, $this->products->search('VG-10')['total'], 'matches blade material');
        self::assertSame('Gyuto 210mm', $this->products->search('1003')['items'][0]['ProductName']);
    }

    public function testLikeWildcardsInSearchAreLiteral(): void
    {
        self::assertSame(0, $this->products->search('%')['total']);
        self::assertSame(0, $this->products->search('_')['total']);
    }

    public function testFiltersByCategory(): void
    {
        $result = $this->products->search('', 100);
        self::assertSame(4, $result['total']);
        foreach ($result['items'] as $item) {
            self::assertSame(100, $item['CategoryID']);
            self::assertSame('Chef\'s Knives', $item['CategoryName']);
        }
    }

    public function testSortsByWhitelistedColumns(): void
    {
        self::assertSame('189.99', $this->products->search(sort: 'price', dir: 'desc')['items'][0]['ListPrice']);
        self::assertSame('4.99', $this->products->search(sort: 'price')['items'][0]['ListPrice']);
        self::assertSame('GUARD8', $this->products->search(sort: 'margin')['items'][0]['ProductCode']);
        // Unknown sort keys fall back to name order instead of reaching the SQL.
        self::assertSame('10-inch Bread Knife', $this->products->search(sort: 'x; DROP TABLE y')['items'][0]['ProductName']);
    }

    public function testStats(): void
    {
        $stats = $this->products->stats();
        self::assertSame(24, $stats['products']);
        self::assertSame(9, $stats['categories']);
        self::assertSame(1425.76, $stats['listTotal']);
        self::assertSame(859.45, $stats['wholesaleTotal']);
        self::assertSame(1, $stats['belowCost']);
        self::assertGreaterThan(0.3, $stats['avgMargin']);
    }

    public function testBelowCostAndRecent(): void
    {
        self::assertSame(['GUARD8'], array_column($this->products->belowCost(), 'ProductCode'));
        self::assertSame('GUARD8', $this->products->recent(1)[0]['ProductCode']);
    }

    public function testCreateUpdateDelete(): void
    {
        $data = [
            'ProductID' => 9100, 'ProductCode' => 'TEST1', 'ProductName' => 'Test Knife', 'Description' => 'For tests.',
            'BladeMaterial' => 'Steel', 'CategoryID' => 100, 'WholesalePrice' => '10.00', 'ListPrice' => '20.00',
        ];
        $this->products->create($data);
        self::assertTrue($this->products->exists(9100));
        self::assertTrue($this->products->codeTaken('TEST1'));
        self::assertFalse($this->products->codeTaken('TEST1', 9100), 'a product does not conflict with itself');

        $this->products->update(9100, ['ListPrice' => '25.50', 'ProductName' => 'Renamed'] + $data);
        $found = $this->products->find(9100);
        self::assertNotNull($found);
        self::assertSame('Renamed', $found['ProductName']);
        self::assertSame('25.50', $found['ListPrice']);

        $this->products->delete(9100);
        self::assertNull($this->products->find(9100));
    }

    public function testNextIdAndExport(): void
    {
        self::assertSame(9003, $this->products->nextId());
        self::assertCount(24, $this->products->export());
        self::assertCount(3, $this->products->export('', 900));
    }
}
