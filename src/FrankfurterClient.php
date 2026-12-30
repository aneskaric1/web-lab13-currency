<?php
namespace App;

/**
 * The only class that talks to the outside world.
 * Frankfurter publishes the reference rates of the European Central Bank and needs no API key.
 */
class FrankfurterClient
{
    private const URL = 'https://api.frankfurter.dev/v1/latest';

    /** The latest rates, always "1 EUR = x". Currency::convert() works out every other pair. */
    public function latest(): array
    {
        $url = self::URL . '?' . http_build_query(['base' => 'EUR']);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The currency API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The currency API sent no JSON.');
        }
        return $data;
    }
}
