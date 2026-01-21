<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashAccount;
use App\Services\FinanceService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(FinanceService $financeService)
    {
        $accounts = CashAccount::orderBy('name')->get();
        $balances = $financeService->getBalances($accounts);
        $totalBalance = array_sum(array_map('floatval', $balances));

        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        // --- Helper for Summary Totals (Period) ---
        $getSummary = function ($group) use ($financeService, $start, $end) {
            return $financeService->getApprovedTotalsForPeriod($start, $end, ['group' => $group]);
        };

        // --- Helper for Cumulative Balance (All Time) ---
        // Fund accounting: Balance = All Time Income - All Time Expense
        $getBalance = function ($group) use ($financeService) {
            $totals = $financeService->getApprovedTotalsForPeriod(null, null, ['group' => $group]);
            return $totals['income'] - $totals['expense'];
        };

        // --- Calculate Initial Balances ---
        // Heuristic: "Kas Rukem" belongs to Rukem, everything else belongs to Mushola
        $rukemInitial = CashAccount::where('name', 'like', '%Rukem%')->sum('opening_balance');
        $musholaInitial = CashAccount::where('name', 'not like', '%Rukem%')->sum('opening_balance');

        // Mushola Summaries
        $musholaSummary = $getSummary('mushola');
        $musholaBalance = $getBalance('mushola') + $musholaInitial; // Add Initial

        // Rukem Summaries
        $rukemSummary = $getSummary('rukem');
        $rukemBalance = $getBalance('rukem') + $rukemInitial; // Add Initial

        // --- Helper for Trend Data ---
        $getTrendData = function ($group) use ($financeService) {
            $labels = [];
            $income = [];
            $expense = [];

            for ($i = 5; $i >= 0; $i--) {
                $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
                $monthEnd = Carbon::now()->subMonths($i)->endOfMonth();

                $monthTotals = $financeService->getApprovedTotalsForPeriod($monthStart, $monthEnd, ['group' => $group]);

                $labels[] = $monthStart->translatedFormat('M Y');
                $income[] = (int) $monthTotals['income'];
                $expense[] = (int) $monthTotals['expense'];
            }
            return compact('labels', 'income', 'expense');
        };

        // --- Helper for Category Data (Current Month) ---
        $getCategoryData = function ($group) use ($start, $end) {
            $data = \App\Models\Transaction::approved()
                ->where('type', 'expense')
                ->whereBetween('trx_date', [$start->toDateString(), $end->toDateString()])
                ->whereHas('category', fn($q) => $q->where('group', $group))
                ->selectRaw('category_id, sum(amount) as total')
                ->groupBy('category_id')
                ->with('category')
                ->get();

            return [
                'labels' => $data->map(fn($item) => $item->category->name ?? 'Lainnya')->toArray(),
                'values' => $data->map(fn($item) => (int) $item->total)->toArray(),
            ];
        };

        // Mushola Data (Default)
        $musholaTrend = $getTrendData('mushola');
        $musholaCategory = $getCategoryData('mushola');

        // Rukem Data
        $rukemTrend = $getTrendData('rukem');
        $rukemCategory = $getCategoryData('rukem');

        return view('admin.dashboard', [
            'accounts' => $accounts,
            'balances' => $balances,
            // 'totals' => $totals, // Removed global totals
            'periodLabel' => $start->translatedFormat('F Y'),
            'totalBalance' => number_format($totalBalance, 2, '.', ''),
            'musholaSummary' => $musholaSummary,
            'musholaBalance' => $musholaBalance,
            'rukemSummary' => $rukemSummary,
            'rukemBalance' => $rukemBalance,
            'musholaTrend' => $musholaTrend,
            'musholaCategory' => $musholaCategory,
            'rukemTrend' => $rukemTrend,
            'rukemCategory' => $rukemCategory,
        ]);
    }
}
