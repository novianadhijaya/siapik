<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.transactions.create') }}" class="text-sm text-white bg-gray-800 px-4 py-2 rounded">Tambah Transaksi</a>
                @if (session('status'))
                    <div class="text-sm text-green-700">{{ session('status') }}</div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 text-sm">
                    <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md">
                    <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md">
                    <select name="cash_account_id" class="border-gray-300 rounded-md">
                        <option value="">Semua Kas</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected(request('cash_account_id') == $account->id)>{{ $account->name }}</option>
                        @endforeach
                    </select>
                    <select name="category_id" class="border-gray-300 rounded-md">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <select name="type" class="border-gray-300 rounded-md">
                        <option value="">Semua Tipe</option>
                        <option value="income" @selected(request('type') === 'income')>Income</option>
                        <option value="expense" @selected(request('type') === 'expense')>Expense</option>
                    </select>
                    <select name="status" class="border-gray-300 rounded-md">
                        <option value="">Semua Status</option>
                        @foreach (['draft', 'pending', 'approved', 'rejected', 'void'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <div class="md:col-span-6 flex gap-2">
                        <x-primary-button>Filter</x-primary-button>
                        <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gray-600 px-3 py-2">Reset</a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">No</th>
                                <th class="py-2">Tanggal</th>
                                <th class="py-2">Kas</th>
                                <th class="py-2">Kategori</th>
                                <th class="py-2">Tipe</th>
                                <th class="py-2">Nominal</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                                <tr class="border-b">
                                    <td class="py-2">{{ $transaction->trx_no }}</td>
                                    <td class="py-2">{{ $transaction->trx_date->format('d-m-Y') }}</td>
                                    <td class="py-2">{{ $transaction->cashAccount->name }}</td>
                                    <td class="py-2">{{ $transaction->category->name }}</td>
                                    <td class="py-2 capitalize">{{ $transaction->type }}</td>
                                    <td class="py-2">Rp {{ number_format($transaction->amount, 2, ',', '.') }}</td>
                                    <td class="py-2">{{ ucfirst($transaction->status) }}</td>
                                    <td class="py-2 space-x-2">
                                        <a href="{{ route('admin.transactions.show', $transaction) }}" class="text-blue-600">Detail</a>
                                        @can('update', $transaction)
                                            <a href="{{ route('admin.transactions.edit', $transaction) }}" class="text-gray-600">Edit</a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-gray-500">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
