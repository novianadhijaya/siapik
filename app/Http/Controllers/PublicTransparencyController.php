<?php

namespace App\Http\Controllers;

use App\Models\CashAccount;
use App\Models\Category;
use App\Models\PublicSetting;
use App\Models\Transaction;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicTransparencyController extends Controller
{
    public function __invoke(Request $request, FinanceService $financeService, \App\Services\PrayerScheduleService $prayerService, $group = null)
    {
        $setting = PublicSetting::first();

        // Prayer Schedule
        $schedule = $prayerService->getSchedule('1104'); // Kab. Tangerang

        if (!$setting || !$setting->public_enabled) {
            return view('public.transparency-off');
        }

        $startPeriod = $request->input('start_period');
        $endPeriod = $request->input('end_period');

        // Default: Current Month
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        if ($setting->period_default === 'weekly' && !$startPeriod && !$endPeriod) {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
        }

        // Handle Date Range
        if ($startPeriod || $endPeriod) {
            if ($startPeriod && preg_match('/^\d{4}-\d{2}$/', $startPeriod)) {
                $start = Carbon::createFromFormat('Y-m', $startPeriod)->startOfMonth();
            }
            // If only end period is given, start defaults to beginning of that month (effectively single month if start is adjusted)
            // But usually we want:
            // If only start: Start -> End of Start Month (Single Month) OR Start -> Now? 
            // Let's stick to: If only start is given, end defaults to end of that same month (Single Month view)
            // UNLESS end is also provided.

            if ($endPeriod && preg_match('/^\d{4}-\d{2}$/', $endPeriod)) {
                $end = Carbon::createFromFormat('Y-m', $endPeriod)->endOfMonth();
            } else {
                // If no end period provided, default to end of start month
                $end = (clone $start)->endOfMonth();
            }

            // If only end period provided (rare edge case), default start to beginning of that month
            if (!$startPeriod && $endPeriod) {
                $start = (clone $end)->startOfMonth();
            }
        }

        // Determine Label
        if ($start->format('Y-m') === $end->format('Y-m')) {
            $periodLabel = $start->translatedFormat('F Y');
        } else {
            $periodLabel = $start->translatedFormat('F Y') . ' - ' . $end->translatedFormat('F Y');
        }

        $approved = Transaction::query()
            ->approved()
            ->whereBetween('trx_date', [$start->toDateString(), $end->toDateString()]);

        // --- SEPARATION LOGIC ---

        // Helper for Summary Totals (Period)
        $getSummary = function ($g) use ($financeService, $start, $end) {
            return $financeService->getApprovedTotalsForPeriod($start, $end, ['group' => $g]);
        };

        // Helper for Cumulative Balance (All Time)
        $getBalance = function ($g) use ($financeService) {
            $totals = $financeService->getApprovedTotalsForPeriod(null, null, ['group' => $g]);
            return $totals['income'] - $totals['expense'];
        };

        // Calculate Initial Balances (Heuristic based on name)
        $rukemInitial = CashAccount::where('name', 'like', '%Rukem%')->sum('opening_balance');
        $musholaInitial = CashAccount::where('name', 'not like', '%Rukem%')->sum('opening_balance');

        $data = [
            'schedule' => $schedule,
            'setting' => $setting,
            'periodLabel' => $periodLabel,
            'startPeriod' => $start->format('Y-m'),
            'endPeriod' => $end->format('Y-m'),
            'group' => $group, // Pass selected group to view
        ];

        // Prepare Mushola Data (if needed)
        if (!$group || $group === 'mushola') {
            $data['musholaSummary'] = $getSummary('mushola');
            $data['musholaBalance'] = $getBalance('mushola') + $musholaInitial;

            if ($setting->show_transaction_list) {
                $data['transactionsMushola'] = (clone $approved)
                    ->with('category')
                    ->whereHas('category', fn($q) => $q->where('group', 'mushola'))
                    ->orderByDesc('trx_date')
                    ->paginate(10, ['*'], 'mushola_page')
                    ->withQueryString();
            } else {
                $data['transactionsMushola'] = collect();
            }
        }

        // Prepare Rukem Data (if needed)
        if (!$group || $group === 'rukem') {
            $data['rukemSummary'] = $getSummary('rukem');
            $data['rukemBalance'] = $getBalance('rukem') + $rukemInitial;

            if ($setting->show_transaction_list) {
                $data['transactionsRukem'] = (clone $approved)
                    ->with('category')
                    ->whereHas('category', fn($q) => $q->where('group', 'rukem'))
                    ->orderByDesc('trx_date')
                    ->paginate(10, ['*'], 'rukem_page')
                    ->withQueryString();
            } else {
                $data['transactionsRukem'] = collect();
            }
        }

        return view('public.transparency', $data);
    }
}
