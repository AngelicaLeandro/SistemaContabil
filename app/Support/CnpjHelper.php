<?php

namespace App\Support;

class CnpjHelper
{
    public static function onlyDigits(?string $value): string
    {
        return preg_replace('/\D+/', '', (string) $value) ?? '';
    }

    public static function format(?string $value): string
    {
        $digits = self::onlyDigits($value);

        if (strlen($digits) !== 14) {
            return trim((string) $value);
        }

        return sprintf(
            '%s.%s.%s/%s-%s',
            substr($digits, 0, 2),
            substr($digits, 2, 3),
            substr($digits, 5, 3),
            substr($digits, 8, 4),
            substr($digits, 12, 2)
        );
    }

    public static function isValid(?string $value): bool
    {
        $cnpj = self::onlyDigits($value);

        if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1{13}$/', $cnpj)) {
            return false;
        }

        $calculate = static function (string $digits, array $weights): int {
            $sum = 0;
            foreach ($weights as $index => $weight) {
                $sum += (int) $digits[$index] * $weight;
            }
            $remainder = $sum % 11;

            return $remainder < 2 ? 0 : 11 - $remainder;
        };

        $first = $calculate(substr($cnpj, 0, 12), [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]);
        $second = $calculate(substr($cnpj, 0, 12).$first, [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]);

        return substr($cnpj, 12, 2) === (string) $first.(string) $second;
    }
}
