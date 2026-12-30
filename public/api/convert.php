<?php
// GET /api/convert.php?amount=100&from=EUR&to=BAM  ->  {"from":"EUR","to":"BAM","amount":100,"rate":1.95583,"result":195.58,...}
require __DIR__ . '/../../vendor/autoload.php';

use App\Currency;
use App\FrankfurterClient;

header('Content-Type: application/json');

function badRequest(string $message): never
{
    http_response_code(400);                       // 400 Bad Request: the user sent something wrong
    echo json_encode(['error' => $message]);
    exit;
}

// ?amount[]=1 would arrive as an array, so anything that is not text becomes ''
$param = fn(string $name, string $default): string =>
    is_string($_GET[$name] ?? $default) ? ($_GET[$name] ?? $default) : '';

$amount = Currency::parseAmount($param('amount', '1'));
$from = strtoupper($param('from', 'EUR'));
$to = strtoupper($param('to', 'BAM'));

if ($amount === null) {
    badRequest('The amount must be a number greater than 0.');
}
if (!isset(Currency::NAMES[$from], Currency::NAMES[$to])) {
    badRequest('Unknown currency. Use one of: ' . implode(', ', array_keys(Currency::NAMES)));
}

try {
    echo json_encode(Currency::convert($amount, $from, $to, (new FrankfurterClient())->latest()));
} catch (Throwable $e) {
    http_response_code(502);                       // 502 Bad Gateway: the API behind us failed
    echo json_encode(['error' => $e->getMessage()]);
}
