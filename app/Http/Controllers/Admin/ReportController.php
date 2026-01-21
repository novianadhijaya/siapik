<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\TransactionsReportExport;
use App\Models\CashAccount;
use App\Models\Category;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->filled('from')
            ? Carbon::parse($request->input('from'))
            : Carbon::now()->startOfMonth();
        $end = $request->filled('to')
            ? Carbon::parse($request->input('to'))
            : Carbon::now()->endOfMonth();

        $status = $request->input('status', Transaction::STATUS_APPROVED);
        $group = $request->input('group');
        $query = $this->buildReportQuery($request, $start, $end, $status, $group);

        $transactions = $query
            ->orderBy('trx_date')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        $income = (clone $query)->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $expense = (clone $query)->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        $accounts = CashAccount::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.index', [
            'transactions' => $transactions,
            'accounts' => $accounts,
            'categories' => $categories,
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'income' => $income,
            'expense' => $expense,
            'status' => $status,
            'group' => $group,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $start = $request->filled('from')
            ? Carbon::parse($request->input('from'))
            : Carbon::now()->startOfMonth();
        $end = $request->filled('to')
            ? Carbon::parse($request->input('to'))
            : Carbon::now()->endOfMonth();

        $status = $request->input('status', Transaction::STATUS_APPROVED);
        $group = $request->input('group');
        $transactions = $this->buildReportQuery($request, $start, $end, $status, $group)
            ->orderBy('trx_date')
            ->orderBy('id')
            ->get();

        $income = $transactions->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $expense = $transactions->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'transactions' => $transactions,
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'income' => $income,
            'expense' => $expense,
        ]);

        return $pdf->download('laporan-transaksi.pdf');
    }

    public function exportExcel(Request $request)
    {
        $start = $request->filled('from')
            ? Carbon::parse($request->input('from'))
            : Carbon::now()->startOfMonth();
        $end = $request->filled('to')
            ? Carbon::parse($request->input('to'))
            : Carbon::now()->endOfMonth();

        $status = $request->input('status', Transaction::STATUS_APPROVED);
        $group = $request->input('group');
        $transactions = $this->buildReportQuery($request, $start, $end, $status, $group)
            ->orderBy('trx_date')
            ->orderBy('id')
            ->get();

        return Excel::download(new TransactionsReportExport($transactions), 'laporan-transaksi.xlsx');
    }

    private function buildReportQuery(Request $request, Carbon $start, Carbon $end, ?string $status, ?string $group = null)
    {
        $query = Transaction::query()->with(['cashAccount', 'category']);
        $query->whereBetween('trx_date', [$start->toDateString(), $end->toDateString()]);

        if ($request->filled('cash_account_id')) {
            $query->where('cash_account_id', $request->input('cash_account_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($group)) {
            $query->whereHas('category', function ($q) use ($group) {
                $q->where('group', $group);
            });
        }

        return $query;
    }
}
