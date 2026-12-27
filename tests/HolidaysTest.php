<?php

declare(strict_types=1);

use App\Holidays;
use PHPUnit\Framework\TestCase;

final class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-01-01',
            'localName' => 'Nova godina',
            'name' => "New Year's Day",
            'countryCode' => 'BA',
            'global' => true,
            'counties' => null,
            'types' => ['Public'],
        ]];

        $this->assertSame([
            'count' => 1,
            'onWeekend' => 0,
            'holidays' => [[
                'date' => '2027-01-01',
                'weekday' => 'Friday',
                'name' => "New Year's Day",
                'localName' => 'Nova godina',
                'regions' => [],
                'weekend' => false,
            ]],
        ], Holidays::summarize($raw));
    }

    public function test_summarize_of_an_empty_answer(): void
    {
        $this->assertSame(['count' => 0, 'onWeekend' => 0, 'holidays' => []], Holidays::summarize([]));
    }

    public function test_summarize_handles_missing_fields(): void
    {
        $result = Holidays::summarize([
            ['name' => 'No date'],
            ['date' => '2027-03-01', 'name' => 'Independence Day'],
        ]);

        $this->assertSame(1, $result['count']);
        $this->assertSame('Independence Day', $result['holidays'][0]['localName']);
    }

    public function test_summarize_sorts_by_date_and_counts_weekends(): void
    {
        $result = Holidays::summarize([
            ['date' => '2027-05-02', 'name' => 'Sunday holiday'],
            ['date' => '2027-05-01', 'name' => 'Saturday holiday'],
            ['date' => '2027-01-01', 'name' => 'Friday holiday'],
        ]);

        $this->assertSame(2, $result['onWeekend']);
        $this->assertSame(['2027-01-01', '2027-05-01', '2027-05-02'], array_column($result['holidays'], 'date'));
    }

    public function test_region_codes_become_names_and_unknown_codes_stay(): void
    {
        $this->assertSame(['Republika Srpska', 'US-CA'], Holidays::regionNames(['BA-SRP', 'US-CA']));
        $this->assertSame([], Holidays::regionNames([]));
    }

    public function test_next_returns_the_first_holiday_from_today_on(): void
    {
        $holidays = [['date' => '2027-01-01'], ['date' => '2027-03-01'], ['date' => '2027-05-01']];

        $this->assertSame(['date' => '2027-03-01'], Holidays::next($holidays, '2027-01-02'));
        $this->assertSame(['date' => '2027-03-01'], Holidays::next($holidays, '2027-03-01'));
        $this->assertNull(Holidays::next($holidays, '2027-12-31'));
    }
}
