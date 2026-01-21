<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        $transactions = Transaction::query()
            ->where('status', Transaction::STATUS_PENDING)
            ->with(['cashAccount', 'category', 'creator'])
            ->orderBy('trx_date')
            ->paginate(15);

        return view('admin.approvals.index', compact('transactions'));
    }

    public function approve(Transaction $transaction)
    {
        $this->authorize('approve', $transaction);

        $old = $transaction->getOriginal();
        $transaction->update([
            'status' => Transaction::STATUS_APPROVED,
            'approved_by' => request()->user()->id,
            'approved_at' => now(),
        ]);

        AuditLogger::log('transaction_approved', $transaction, $old, $transaction->toArray());

        return redirect()
            ->route('admin.approvals.index')
            ->with('status', 'Transaksi disetujui.');
    }

    public function reject(Request $request, Transaction $transaction)
    {
        $this->authorize('reject', $transaction);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $old = $transaction->getOriginal();
        $transaction->update([
            'status' => Transaction::STATUS_REJECTED,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'internal_note' => $data['reason'] ?? $transaction->internal_note,
        ]);

        AuditLogger::log('transaction_rejected', $transaction, $old, $transaction->toArray());

        return redirect()
            ->route('admin.approvals.index')
            ->with('status', 'Transaksi ditolak.');
    }
}
