<?php
namespace App;

/**
 * Pure functions: no network, no database – easy to test.
 */
class Currency
{
    /** The currencies the page offers. */
    public const NAMES = [
        'BAM' => 'Bosnia and Herzegovina convertible mark',
        'EUR' => 'Euro',
        'USD' => 'US dollar',
        'GBP' => 'British pound',
        'CHF' => 'Swiss franc',
        'SEK' => 'Swedish krona',
        'TRY' => 'Turkish lira',
        'JPY' => 'Japanese yen',
    ];

    /** The API has no BAM, but the mark is pegged to the euro: 1 EUR is always 1.95583 BAM. */
    public const BAM_PER_EUR = 1.95583;

    /** What the user typed -> a number, or null when it is not a usable amount. */
    public static function parseAmount(string $input): ?float
    {
        $input = str_replace(',', '.', trim($input));      // "12,50" is how we write it in BiH
        if (!preg_match('/^\d{1,12}(\.\d+)?$/', $input) || (float) $input <= 0) {
            return null;
        }
        return (float) $input;
    }

    /** The raw Frankfurter answer (1 EUR = x) -> only what the page needs. */
    public static function convert(float $amount, string $from, string $to, array $raw): array
    {
        if (!isset($raw['rates']) || !is_array($raw['rates'])) {
            throw new \InvalidArgumentException('The API answer has no rates.');
        }
        $perEuro = ['EUR' => 1.0, 'BAM' => self::BAM_PER_EUR] + $raw['rates'];
        foreach ([$from, $to] as $code) {
            if (empty($perEuro[$code])) {
                throw new \InvalidArgumentException("The API answer has no rate for $code.");
            }
        }
        $rate = $perEuro[$to] / $perEuro[$from];
        return [
            'from'   => $from,
            'to'     => $to,
            'amount' => $amount,
            'rate'   => round($rate, 6),
            'result' => round($amount * $rate, 2),
            'date'   => $raw['date'] ?? null,
        ];
    }
}
