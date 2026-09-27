<?php

declare(strict_types=1);

namespace App\Forms;

final class ProductForm
{
    public const FIELDS = [
        'ProductID', 'ProductCode', 'ProductName', 'Description', 'BladeMaterial',
        'CategoryID', 'WholesalePrice', 'ListPrice',
    ];

    /**
     * @param array<string, string> $input Raw form values.
     * @return array{values: array<string, string>, errors: array<string, string>, data: array{ProductID: int, ProductCode: string, ProductName: string, Description: string, BladeMaterial: string, CategoryID: int, WholesalePrice: string, ListPrice: string}}
     */
    public static function validate(array $input, bool $isNew): array
    {
        $values = [];
        foreach (self::FIELDS as $field) {
            $values[$field] = trim($input[$field] ?? '');
        }
        $values['ProductCode'] = strtoupper($values['ProductCode']);
        $values['WholesalePrice'] = Validator::normalizeMoney($values['WholesalePrice']);
        $values['ListPrice'] = Validator::normalizeMoney($values['ListPrice']);

        $errors = array_filter([
            'ProductID' => $isNew ? Validator::integer($values['ProductID'], 'Product ID', 1, 999999) : null,
            'ProductCode' => Validator::code($values['ProductCode'], 'Product code'),
            'ProductName' => Validator::required($values['ProductName'], 'Name', 255),
            'Description' => Validator::required($values['Description'], 'Description', 2000),
            'BladeMaterial' => Validator::required($values['BladeMaterial'], 'Blade material', 50),
            'CategoryID' => $values['CategoryID'] === '' ? 'Choose a category.' : Validator::integer($values['CategoryID'], 'Category', 1, 999999),
            'WholesalePrice' => Validator::money($values['WholesalePrice'], 'Wholesale price'),
            'ListPrice' => Validator::money($values['ListPrice'], 'List price'),
        ]);

        return [
            'values' => $values,
            'errors' => $errors,
            'data' => [
                'ProductID' => (int) $values['ProductID'],
                'ProductCode' => $values['ProductCode'],
                'ProductName' => $values['ProductName'],
                'Description' => $values['Description'],
                'BladeMaterial' => $values['BladeMaterial'],
                'CategoryID' => (int) $values['CategoryID'],
                'WholesalePrice' => $values['WholesalePrice'],
                'ListPrice' => $values['ListPrice'],
            ],
        ];
    }
}
