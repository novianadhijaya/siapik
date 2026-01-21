<?php

namespace App\Services;

use App\Models\CashAccount;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FinanceService
{
    public function getCashAccountBalance(CashAccount $account, ?Carbon $end = null): string
    {
        $incomeQuery = $account->transactions()
            ->approved()
            ->where('type', Transaction::TYPE_INCOME);

        $expenseQuery = $account->transactions()
            ->approved()
            ->where('type', Transaction::TYPE_EXPENSE);

        if ($end) {
            $incomeQuery->whereDate('trx_date', '<=', $end->toDateString());
            $expenseQuery->whereDate('trx_date', '<=', $end->toDateString());
        }

        $income = $incomeQuery->sum('amount');
        $expense = $expenseQuery->sum('amount');

        $balance = (float) $account->opening_balance + (float) $income - (float) $expense;

        return number_format($balance, 2, '.', '');
    }

    public function getBalances(Collection $accounts, ?Carbon $end = null): array
    {
        return $accounts->mapWithKeys(function (CashAccount $account) use ($end): array {
            return [$account->id => $this->getCashAccountBalance($account, $end)];
        })->all();
    }

    public function getApprovedTotalsForPeriod(
        ?Carbon $start,
        ?Carbon $end,
        array $filters = []
    ): array {
        $query = Transaction::query()->approved();

        if ($start && $end) {
            $query->whereBetween('trx_date', [$start->toDateString(), $end->toDateString()]);
        }

        if (!empty($filters['cash_account_id'])) {
            $query->where('cash_account_id', $filters['cash_account_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['group'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('group', $filters['group']);
            });
        }

        $income = (clone $query)->where('type', Transaction::TYPE_INCOME)->sum('amount');
        $expense = (clone $query)->where('type', Transaction::TYPE_EXPENSE)->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
        ];
    }
}
