<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @param Collection<int, Transaction> $transactions
     */
    public function __construct(private Collection $transactions)
    {
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'No Transaksi',
            'Tanggal',
            'Kas',
            'Kategori',
            'Tipe',
            'Nominal',
            'Status',
        ];
    }

    /**
     * @param Transaction $transaction
     */
    public function map($transaction): array
    {
        return [
            $transaction->trx_no,
            $transaction->trx_date->format('Y-m-d'),
            $transaction->cashAccount?->name,
            $transaction->category?->name,
            $transaction->type,
            $transaction->amount,
            $transaction->status,
        ];
    }
}
