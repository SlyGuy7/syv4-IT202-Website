<?php

declare(strict_types=1);

namespace App\Forms;

/** Field checks shared by the forms. Each returns an error message, or null when the value is fine. */
final class Validator
{
    public static function required(string $value, string $label, int $max): ?string
    {
        if ($value === '') {
            return "$label is required.";
        }
        if (mb_strlen($value) > $max) {
            return "$label must be $max characters or fewer.";
        }
        return null;
    }

    public static function code(string $value, string $label, int $max = 10): ?string
    {
        return self::required($value, $label, $max)
            ?? (preg_match('/^[A-Z0-9][A-Z0-9-]*$/', $value) === 1 ? null : "$label may only contain letters, numbers and dashes.");
    }

    public static function integer(string $value, string $label, int $min, int $max): ?string
    {
        if ($value === '') {
            return "$label is required.";
        }
        if (preg_match('/^-?\d+$/', $value) !== 1 || (int) $value < $min || (int) $value > $max) {
            return "$label must be a whole number from $min to $max.";
        }
        return null;
    }

    public static function money(string $value, string $label): ?string
    {
        if ($value === '') {
            return "$label is required.";
        }
        if (preg_match('/^\d{1,8}(\.\d{1,2})?$/', $value) !== 1) {
            return "$label must be a dollar amount like 49.99.";
        }
        return null;
    }

    /** Accepts "$1,234.5" style input and returns "1234.5". */
    public static function normalizeMoney(string $value): string
    {
        return str_replace(['$', ',', ' '], '', $value);
    }
}
