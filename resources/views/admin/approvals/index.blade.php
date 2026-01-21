<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Persetujuan Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="text-sm text-green-700">{{ session('status') }}</div>
            @endif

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
                                    <td class="py-2 space-x-2">
                                        <form method="POST" action="{{ route('admin.approvals.approve', $transaction) }}" class="inline">
                                            @csrf
                                            <x-primary-button>Approve</x-primary-button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.approvals.reject', $transaction) }}" class="inline">
                                            @csrf
                                            <input type="text" name="reason" placeholder="Alasan (opsional)" class="border-gray-300 rounded-md text-xs px-2 py-1">
                                            <x-danger-button>Tolak</x-danger-button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada transaksi pending.</td>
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
