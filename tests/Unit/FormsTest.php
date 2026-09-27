<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Forms\CategoryForm;
use App\Forms\ProductForm;
use PHPUnit\Framework\TestCase;

final class FormsTest extends TestCase
{
    /**
     * @param array<string, string> $overrides
     * @return array<string, string>
     */
    private static function product(array $overrides = []): array
    {
        return $overrides + [
            'ProductID' => '1500',
            'ProductCode' => 'chf-8',
            'ProductName' => '  8-inch Chef’s Knife ',
            'Description' => 'Sharp.',
            'BladeMaterial' => 'Stainless Steel',
            'CategoryID' => '100',
            'WholesalePrice' => '$1,049.5',
            'ListPrice' => '79.99',
        ];
    }

    public function testValidProductIsNormalised(): void
    {
        $form = ProductForm::validate(self::product(), true);

        self::assertSame([], $form['errors']);
        self::assertSame('CHF-8', $form['data']['ProductCode']);
        self::assertSame('8-inch Chef’s Knife', $form['data']['ProductName']);
        self::assertSame('1049.5', $form['data']['WholesalePrice']);
        self::assertSame(1500, $form['data']['ProductID']);
        self::assertSame(100, $form['data']['CategoryID']);
    }

    public function testMissingProductFieldsAreReported(): void
    {
        $errors = ProductForm::validate([], true)['errors'];

        self::assertSame(
            ['ProductID', 'ProductCode', 'ProductName', 'Description', 'BladeMaterial', 'CategoryID', 'WholesalePrice', 'ListPrice'],
            array_keys($errors),
        );
        self::assertSame('Choose a category.', $errors['CategoryID']);
    }

    public function testRejectsBadProductValues(): void
    {
        $errors = ProductForm::validate(self::product([
            'ProductID' => '12.5',
            'ProductCode' => 'has space',
            'ProductName' => str_repeat('x', 256),
            'WholesalePrice' => '-3',
            'ListPrice' => '1.999',
        ]), true)['errors'];

        self::assertArrayHasKey('ProductID', $errors);
        self::assertStringContainsString('letters, numbers and dashes', $errors['ProductCode']);
        self::assertStringContainsString('255 characters', $errors['ProductName']);
        self::assertArrayHasKey('WholesalePrice', $errors);
        self::assertArrayHasKey('ListPrice', $errors);
    }

    public function testProductIdIsNotValidatedWhenEditing(): void
    {
        $errors = ProductForm::validate(self::product(['ProductID' => '']), false)['errors'];
        self::assertArrayNotHasKey('ProductID', $errors);
    }

    public function testCategoryForm(): void
    {
        $ok = CategoryForm::validate(['CategoryID' => '700', 'CategoryCode' => 'boning', 'CategoryName' => 'Boning', 'AisleNumber' => '7'], true);
        self::assertSame([], $ok['errors']);
        self::assertSame('BONING', $ok['data']['CategoryCode']);
        self::assertSame(7, $ok['data']['AisleNumber']);

        $bad = CategoryForm::validate(['CategoryID' => '0', 'CategoryCode' => 'WAY-TOO-LONG-CODE', 'CategoryName' => '', 'AisleNumber' => 'x'], true);
        self::assertSame(['CategoryID', 'CategoryCode', 'CategoryName', 'AisleNumber'], array_keys($bad['errors']));
    }
}
