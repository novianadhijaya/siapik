<?php

namespace App\Http\Controllers;

use App\Services\PrayerScheduleService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PublicPrayerScheduleController extends Controller
{
    public function __invoke(Request $request, PrayerScheduleService $service)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));
        $cityId = '1104'; // Kab. Tangerang

        $schedule = $service->getMonthlySchedule($cityId, $year, $month);

        $periodLabel = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        return view('public.prayer-schedule', compact('schedule', 'year', 'month', 'periodLabel'));
    }
}
