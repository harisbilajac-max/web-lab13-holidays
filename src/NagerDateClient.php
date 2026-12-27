<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/** The only class that talks to the public API (https://date.nager.at). */
class NagerDateClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3';

    /**
     * @return array<int, array<string, mixed>> the raw answer; empty when the API does not know the country
     */
    public function publicHolidays(string $country, int $year): array
    {
        $url = self::BASE_URL . '/PublicHolidays/' . $year . '/' . rawurlencode($country);

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA, // on Windows: use the certificates of Windows
            CURLOPT_USERAGENT => 'web-lab13-holidays',
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);

        if ($body === false) {
            throw new RuntimeException('Nager.Date request failed: ' . $error);
        }
        if ($status === 404 || $status === 204) {
            return [];
        }
        if ($status !== 200) {
            throw new RuntimeException('Nager.Date answered with status ' . $status);
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new RuntimeException('Nager.Date did not return valid JSON');
        }

        return $data;
    }
}
