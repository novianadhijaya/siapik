<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionStoreRequest;
use App\Http\Requests\TransactionUpdateRequest;
use App\Http\Requests\TransactionVoidRequest;
use App\Models\CashAccount;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionAttachment;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query()->with(['cashAccount', 'category']);

        if ($request->filled('from')) {
            $query->whereDate('trx_date', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('trx_date', '<=', $request->input('to'));
        }

        if ($request->filled('cash_account_id')) {
            $query->where('cash_account_id', $request->input('cash_account_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $transactions = $query
            ->orderByDesc('trx_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $accounts = CashAccount::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.transactions.index', compact('transactions', 'accounts', 'categories'));
    }

    public function create()
    {
        $accounts = CashAccount::where('is_active', true)->orderBy('name')->get();
        $categories = Category::orderBy('type')->orderBy('name')->get();

        return view('admin.transactions.create', compact('accounts', 'categories'));
    }

    public function store(TransactionStoreRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? Transaction::STATUS_PENDING;
        $data['status'] = in_array($data['status'], [Transaction::STATUS_DRAFT, Transaction::STATUS_PENDING], true)
            ? $data['status']
            : Transaction::STATUS_PENDING;
        $data['created_by'] = $request->user()->id;

        $transaction = Transaction::create($data);
        AuditLogger::log('transaction_created', $transaction, null, $transaction->toArray());

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments');
                $attachment = TransactionAttachment::create([
                    'transaction_id' => $transaction->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);

                AuditLogger::log('transaction_attachment_added', $attachment, null, $attachment->toArray());
            }
        }

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', 'Transaksi berhasil dibuat.');
    }

    public function show(Transaction $transaction)
    {
        $this->authorize('view', $transaction);

        $transaction->load(['cashAccount', 'category', 'creator', 'approver', 'attachments']);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $accounts = CashAccount::where('is_active', true)->orderBy('name')->get();
        $categories = Category::orderBy('type')->orderBy('name')->get();

        return view('admin.transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    public function update(TransactionUpdateRequest $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $data = $request->validated();
        $data['status'] = in_array($data['status'] ?? '', [Transaction::STATUS_DRAFT, Transaction::STATUS_PENDING], true)
            ? $data['status']
            : $transaction->status;

        $old = $transaction->getOriginal();
        $transaction->update($data);
        AuditLogger::log('transaction_updated', $transaction, $old, $transaction->toArray());

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function storeAttachment(Request $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $validated = $request->validate([
            'attachment' => ['required', 'file', 'max:4096'],
        ]);

        $file = $validated['attachment'];
        $path = $file->store('attachments');
        $attachment = TransactionAttachment::create([
            'transaction_id' => $transaction->id,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        AuditLogger::log('transaction_attachment_added', $attachment, null, $attachment->toArray());

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', 'Lampiran berhasil ditambahkan.');
    }

    public function void(TransactionVoidRequest $request, Transaction $transaction)
    {
        $this->authorize('void', $transaction);

        $old = $transaction->getOriginal();
        $transaction->update([
            'status' => Transaction::STATUS_VOID,
            'void_reason' => $request->input('void_reason'),
        ]);

        AuditLogger::log('transaction_voided', $transaction, $old, $transaction->toArray());

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('status', 'Transaksi berhasil di-void.');
    }
    public function viewAttachment(TransactionAttachment $attachment)
    {
        // Check if user can view the parent transaction
        $this->authorize('view', $attachment->transaction);

        if (!\Illuminate\Support\Facades\Storage::exists($attachment->file_path)) {
            abort(404);
        }

        return \Illuminate\Support\Facades\Storage::response(
            $attachment->file_path,
            $attachment->file_name
        );
    }
}
