<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.cash-accounts.create') }}"
                    class="text-sm text-white bg-gray-800 px-4 py-2 rounded">Tambah Kas</a>
                @if (session('status'))
                    <div class="text-sm text-green-700">{{ session('status') }}</div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">Nama</th>
                                <th class="py-2">Tipe</th>
                                <th class="py-2">Saldo Awal</th>
                                <th class="py-2">Saldo Akhir</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($accounts as $account)
                                <tr class="border-b">
                                    <td class="py-2">{{ $account->name }}</td>
                                    <td class="py-2 capitalize">{{ $account->type }}</td>
                                    <td class="py-2">Rp {{ number_format($account->opening_balance, 0, ',', '.') }}</td>
                                    <td class="py-2 text-green-600 font-bold">
                                        Rp {{ number_format($balances[$account->id] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2">{{ $account->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                                    <td class="py-2 space-x-2">
                                        <a href="{{ route('admin.cash-accounts.edit', $account) }}"
                                            class="text-blue-600">Edit</a>
                                        <form action="{{ route('admin.cash-accounts.destroy', $account) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-orange-600"
                                                onclick="return confirm('Nonaktifkan kas ini?')">Nonaktifkan</button>
                                        </form>
                                        <form action="{{ route('admin.cash-accounts.force-delete', $account) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600"
                                                onclick="return confirm('Hapus kas ini secara permanen?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-500">Belum ada kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $accounts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>