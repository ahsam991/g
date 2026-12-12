<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Money as integer minor units (pence). Floats never carry an amount between steps,
 * so totals cannot drift by a penny when many small amounts are added or split.
 *
 * Percentages are passed as decimal strings ("12.5") and converted to basis points.
 * Rounding is half away from zero, the usual convention for invoices.
 */
final class Money
{
    private const SCALE = 100;

    public static function toMinor(float|int|string $amount): int
    {
        $text = is_float($amount) ? number_format($amount, 6, '.', '') : trim((string) $amount);

        if (! preg_match('/^-?\d+(\.\d+)?$/', $text)) {
            throw new InvalidArgumentException("Not an amount: [{$text}]");
        }

        $negative = str_starts_with($text, '-');
        [$whole, $fraction] = array_pad(explode('.', ltrim($text, '-'), 2), 2, '');

        // Keep two digits, then round the rest half away from zero.
        $fraction = str_pad($fraction, 3, '0');
        $minor = (int) $whole * self::SCALE + (int) substr($fraction, 0, 2);
        if ((int) $fraction[2] >= 5) {
            $minor++;
        }

        return $negative ? -$minor : $minor;
    }

    public static function fromMinor(int $minor): string
    {
        $sign = $minor < 0 ? '-' : '';
        $abs = abs($minor);

        return sprintf('%s%d.%02d', $sign, intdiv($abs, self::SCALE), $abs % self::SCALE);
    }

    /** $minor multiplied by $numerator / $denominator, rounded half away from zero. */
    public static function ratio(int $minor, int $numerator, int $denominator): int
    {
        if ($denominator === 0) {
            throw new InvalidArgumentException('Division by zero in money calculation.');
        }

        $product = $minor * $numerator;
        $quotient = intdiv(abs($product) * 2 + abs($denominator), abs($denominator) * 2);

        return ($product < 0) !== ($denominator < 0) ? -$quotient : $quotient;
    }

    /** $minor times a percentage given as a decimal string, e.g. percentOf(10000, "12.5") = 1250. */
    public static function percentOf(int $minor, string $percent): int
    {
        return self::ratio($minor, self::percentToBasisPoints($percent), 10000);
    }

    private static function percentToBasisPoints(string $percent): int
    {
        // Two decimal places of percent is four of basis points; anything finer is refused rather than guessed at.
        if (! preg_match('/^-?\d+(\.\d{1,2})?$/', trim($percent))) {
            throw new InvalidArgumentException("Not a percentage: [{$percent}]");
        }

        return (int) round((float) $percent * 100);
    }
}
