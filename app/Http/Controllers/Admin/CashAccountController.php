<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CashAccountRequest;
use App\Models\CashAccount;
use App\Services\AuditLogger;

use App\Services\FinanceService;

class CashAccountController extends Controller
{
    public function index(FinanceService $financeService)
    {
        $accounts = CashAccount::orderBy('name')->paginate(15);

        // We need to fetch all accounts for balance calculation to avoid N+1 if we were doing it one by one, 
        // but here we are paginating. However, distinct balance calculation per page item is fine.
        // Actually FinanceService::getBalances takes a collection.
        // Let's create a map for the current page's items.

        $balances = $financeService->getBalances($accounts->getCollection());

        return view('admin.cash-accounts.index', compact('accounts', 'balances'));
    }

    public function create()
    {
        return view('admin.cash-accounts.create');
    }

    public function store(CashAccountRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $account = CashAccount::create($data);
        AuditLogger::log('cash_account_created', $account, null, $account->toArray());

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('status', 'Kas berhasil dibuat.');
    }

    public function edit(CashAccount $cashAccount)
    {
        return view('admin.cash-accounts.edit', compact('cashAccount'));
    }

    public function update(CashAccountRequest $request, CashAccount $cashAccount)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $old = $cashAccount->getOriginal();
        $cashAccount->update($data);
        AuditLogger::log('cash_account_updated', $cashAccount, $old, $cashAccount->toArray());

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('status', 'Kas berhasil diperbarui.');
    }

    public function destroy(CashAccount $cashAccount)
    {
        $old = $cashAccount->getOriginal();
        $cashAccount->update(['is_active' => false]);
        AuditLogger::log('cash_account_deactivated', $cashAccount, $old, $cashAccount->toArray());

        return redirect()
            ->route('admin.cash-accounts.index')
            ->with('status', 'Kas berhasil dinonaktifkan.');
    }

    public function forceDelete(CashAccount $cashAccount)
    {
        try {
            $old = $cashAccount->toArray();
            $cashAccount->delete();
            AuditLogger::log('cash_account_deleted', $cashAccount, $old, null);

            return redirect()
                ->route('admin.cash-accounts.index')
                ->with('status', 'Kas berhasil dihapus permanen.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()
                    ->route('admin.cash-accounts.index')
                    ->with('error', 'Gagal menghapus: Kas ini sudah memiliki transaksi.');
            }
            throw $e;
        }
    }
}
