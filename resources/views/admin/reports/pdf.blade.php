<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { font-size: 16px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f3f3f3; }
        .summary { margin-top: 12px; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi</h1>
    <div>Periode: {{ $from }} s/d {{ $to }}</div>

    <div class="summary">
        <strong>Total Pemasukan:</strong> Rp {{ number_format($income, 2, ',', '.') }}<br>
        <strong>Total Pengeluaran:</strong> Rp {{ number_format($expense, 2, ',', '.') }}<br>
        <strong>Selisih:</strong> Rp {{ number_format($income - $expense, 2, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kas</th>
                <th>Kategori</th>
                <th>Tipe</th>
                <th>Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->trx_no }}</td>
                    <td>{{ $transaction->trx_date->format('Y-m-d') }}</td>
                    <td>{{ $transaction->cashAccount?->name }}</td>
                    <td>{{ $transaction->category?->name }}</td>
                    <td>{{ ucfirst($transaction->type) }}</td>
                    <td>Rp {{ number_format($transaction->amount, 2, ',', '.') }}</td>
                    <td>{{ ucfirst($transaction->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
