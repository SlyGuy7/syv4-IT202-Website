<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Repositories\CategoryRepository;

final class CategoryRepositoryTest extends DatabaseTestCase
{
    private CategoryRepository $categories;

    protected function setUp(): void
    {
        parent::setUp();
        $this->categories = new CategoryRepository($this->db);
    }

    public function testListsCategoriesWithTotals(): void
    {
        $all = $this->categories->allWithTotals();
        self::assertCount(9, $all);
        self::assertSame('Boning & Fillet', $all[0]['CategoryName'], 'sorted by name');

        $chef = array_values(array_filter($all, static fn (array $c): bool => $c['CategoryID'] === 100))[0];
        self::assertSame(4, $chef['ProductCount']);
        self::assertSame(519.96, round((float) $chef['ListValue'], 2));
    }

    public function testOptionsAndLookups(): void
    {
        self::assertSame('Cleavers', $this->categories->options()[600]);
        self::assertSame('BREAD', $this->categories->find(300)['CategoryCode'] ?? null);
        self::assertNull($this->categories->find(12345));
        self::assertSame(3, $this->categories->productCount(900));
        self::assertSame(1000, $this->categories->nextId());
        self::assertSame(9, $this->categories->count());
    }

    public function testCreateUpdateDelete(): void
    {
        $this->categories->create(['CategoryID' => 950, 'CategoryCode' => 'TEST', 'CategoryName' => 'Test', 'AisleNumber' => 2]);
        self::assertTrue($this->categories->exists(950));
        self::assertTrue($this->categories->codeTaken('TEST'));
        self::assertFalse($this->categories->codeTaken('TEST', 950));

        $this->categories->update(950, ['CategoryCode' => 'TEST2', 'CategoryName' => 'Renamed', 'AisleNumber' => 4]);
        self::assertSame('Renamed', $this->categories->find(950)['CategoryName'] ?? null);

        $this->categories->delete(950);
        self::assertFalse($this->categories->exists(950));
    }

    public function testDatabaseRefusesToDeleteACategoryInUse(): void
    {
        $this->expectException(\PDOException::class);
        $this->categories->delete(100);
    }
}
