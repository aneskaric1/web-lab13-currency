<?php
namespace Tests;

use App\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    /** A fake Frankfurter answer, built by hand – the tests never call the real API. */
    private const RAW = [
        'amount' => 1.0, 'base' => 'EUR', 'date' => '2026-12-29',
        'rates' => ['USD' => 1.25, 'GBP' => 0.8],
    ];

    public function test_convert_returns_only_what_the_page_needs(): void
    {
        $this->assertSame([
            'from' => 'EUR', 'to' => 'USD', 'amount' => 100.0,
            'rate' => 1.25, 'result' => 125.0, 'date' => '2026-12-29',
        ], Currency::convert(100, 'EUR', 'USD', self::RAW));
    }

    public function test_convert_works_between_two_currencies_that_are_not_the_euro(): void
    {
        $this->assertSame(64.0, Currency::convert(100, 'USD', 'GBP', self::RAW)['result']);
    }

    public function test_convert_knows_the_fixed_rate_of_the_convertible_mark(): void
    {
        $this->assertSame(195.58, Currency::convert(100, 'EUR', 'BAM', self::RAW)['result']);
        $this->assertSame(100.0, Currency::convert(195.583, 'BAM', 'EUR', self::RAW)['result']);
    }

    public function test_convert_rejects_an_answer_without_rates(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Currency::convert(100, 'EUR', 'USD', ['message' => 'not found']);
    }

    public function test_convert_rejects_a_currency_that_is_missing_in_the_answer(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Currency::convert(100, 'EUR', 'JPY', self::RAW);
    }

    public function test_parse_amount_accepts_a_point_and_a_comma(): void
    {
        $this->assertSame(12.5, Currency::parseAmount('12.5'));
        $this->assertSame(12.5, Currency::parseAmount(' 12,5 '));
    }

    public function test_parse_amount_rejects_everything_that_is_not_a_positive_number(): void
    {
        foreach (['', 'abc', '0', '-5', '1e9', '1.2.3'] as $input) {
            $this->assertNull(Currency::parseAmount($input), "\"$input\" should be rejected");
        }
    }
}
