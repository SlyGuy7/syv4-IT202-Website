<?php

declare(strict_types=1);

namespace App\Forms;

final class CategoryForm
{
    public const FIELDS = ['CategoryID', 'CategoryCode', 'CategoryName', 'AisleNumber'];

    /**
     * @param array<string, string> $input Raw form values.
     * @return array{values: array<string, string>, errors: array<string, string>, data: array{CategoryID: int, CategoryCode: string, CategoryName: string, AisleNumber: int}}
     */
    public static function validate(array $input, bool $isNew): array
    {
        $values = [];
        foreach (self::FIELDS as $field) {
            $values[$field] = trim($input[$field] ?? '');
        }
        $values['CategoryCode'] = strtoupper($values['CategoryCode']);

        $errors = array_filter([
            'CategoryID' => $isNew ? Validator::integer($values['CategoryID'], 'Category ID', 1, 999999) : null,
            'CategoryCode' => Validator::code($values['CategoryCode'], 'Code'),
            'CategoryName' => Validator::required($values['CategoryName'], 'Name', 255),
            'AisleNumber' => Validator::integer($values['AisleNumber'], 'Aisle', 0, 999),
        ]);

        return [
            'values' => $values,
            'errors' => $errors,
            'data' => [
                'CategoryID' => (int) $values['CategoryID'],
                'CategoryCode' => $values['CategoryCode'],
                'CategoryName' => $values['CategoryName'],
                'AisleNumber' => (int) $values['AisleNumber'],
            ],
        ];
    }
}
