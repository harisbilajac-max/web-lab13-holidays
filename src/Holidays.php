<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/** Pure functions: no network, no database, so they are easy to test. */
class Holidays
{
    /** Region codes of BiH; other codes are shown as they are. */
    private const REGIONS = [
        'BA-BIH' => 'Federation of BiH',
        'BA-SRP' => 'Republika Srpska',
        'BA-BRC' => 'Brčko District',
    ];

    /**
     * Turns the raw API answer into only what the page needs, sorted by date.
     *
     * @param array<int, array<string, mixed>> $raw
     * @return array{count: int, onWeekend: int, holidays: array<int, array<string, mixed>>}
     */
    public static function summarize(array $raw): array
    {
        $holidays = [];

        foreach ($raw as $item) {
            if (empty($item['date'])) {
                continue; // without a date there is nothing to show
            }

            $date = new DateTimeImmutable($item['date']);
            $name = $item['name'] ?? 'Unknown holiday';

            $holidays[] = [
                'date' => $date->format('Y-m-d'),
                'weekday' => $date->format('l'),
                'name' => $name,
                'localName' => $item['localName'] ?? $name,
                'regions' => self::regionNames($item['counties'] ?? []), // empty = the whole country
                'weekend' => self::isWeekend($date),
            ];
        }

        usort($holidays, fn (array $a, array $b): int => $a['date'] <=> $b['date']);

        return [
            'count' => count($holidays),
            'onWeekend' => count(array_filter($holidays, fn (array $h): bool => $h['weekend'])),
            'holidays' => $holidays,
        ];
    }

    /**
     * The first holiday on or after $today (Y-m-d), or null when none is left.
     *
     * @param array<int, array<string, mixed>> $holidays sorted by date, as summarize() returns them
     * @return array<string, mixed>|null
     */
    public static function next(array $holidays, string $today): ?array
    {
        foreach ($holidays as $holiday) {
            if ($holiday['date'] >= $today) {
                return $holiday;
            }
        }

        return null;
    }

    /**
     * @param array<int, string> $codes for example ['BA-SRP']
     * @return array<int, string> for example ['Republika Srpska']
     */
    public static function regionNames(array $codes): array
    {
        return array_map(fn (string $code): string => self::REGIONS[$code] ?? $code, $codes);
    }

    private static function isWeekend(DateTimeImmutable $date): bool
    {
        return (int) $date->format('N') >= 6; // 6 = Saturday, 7 = Sunday
    }
}
