<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PrayerScheduleService
{
    /**
     * Get prayer schedule for a specific city by ID.
     * Default ID 1104 is Kab. Tangerang.
     */
    public function getSchedule(string $cityId = '1104'): ?array
    {
        $date = now();
        $cacheKey = "prayer_schedule_{$cityId}_{$date->format('Y-m-d')}";

        return Cache::remember($cacheKey, 60 * 60 * 24, function () use ($cityId, $date) {
            try {
                $year = $date->format('Y');
                $month = $date->format('m');
                $day = $date->format('d'); // API expects date like '20' or '05'

                $response = Http::get("https://api.myquran.com/v2/sholat/jadwal/{$cityId}/{$year}/{$month}/{$day}");

                if ($response->successful()) {
                    $data = $response->json('data');
                    if (isset($data['jadwal'])) {
                        return $data['jadwal'];
                    }
                }
            } catch (\Exception $e) {
                // Log error or just return null to handle gracefully
                return null;
            }

            return null;
        });
    }

    /**
     * Get monthly prayer schedule for a specific city.
     */
    public function getMonthlySchedule(string $cityId, int $year, int $month): ?array
    {
        $cacheKey = "prayer_schedule_monthly_{$cityId}_{$year}_{$month}";

        return Cache::remember($cacheKey, 60 * 60 * 24 * 30, function () use ($cityId, $year, $month) {
            try {
                // API MyQuran supports monthly schedule
                $response = Http::get("https://api.myquran.com/v2/sholat/jadwal/{$cityId}/{$year}/{$month}");

                if ($response->successful()) {
                    $data = $response->json('data');
                    if (isset($data['jadwal'])) {
                        return $data['jadwal'];
                    }
                }
            } catch (\Exception $e) {
                return null;
            }

            return null;
        });
    }
}
