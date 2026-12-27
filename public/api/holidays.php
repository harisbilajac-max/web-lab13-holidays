<?php

declare(strict_types=1);

// GET api/holidays.php?country=BA&year=2027 -> JSON

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerDateClient;

function respond(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

date_default_timezone_set('Europe/Sarajevo');

$country = $_GET['country'] ?? 'BA';
$year = $_GET['year'] ?? date('Y');

if (!is_string($country) || !preg_match('/^[A-Za-z]{2}$/D', $country)) {
    respond(400, ['error' => 'country must be a two-letter code, for example BA']);
}
if (!is_string($year) || !preg_match('/^20[0-9]{2}$/D', $year)) {
    respond(400, ['error' => 'year must be between 2000 and 2099']);
}
$country = strtoupper($country);

try {
    $raw = (new NagerDateClient())->publicHolidays($country, (int) $year);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(502, ['error' => 'The holiday service is not available right now']);
}

$summary = Holidays::summarize($raw);
if ($summary['count'] === 0) {
    respond(404, ['error' => 'No holidays found for ' . $country . ' in ' . $year]);
}

respond(200, [
    'country' => $country,
    'year' => (int) $year,
    'next' => Holidays::next($summary['holidays'], date('Y-m-d')),
] + $summary);
