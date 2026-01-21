<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">No Transaksi:</span> {{ $transaction->trx_no }}</div>
                    <div><span class="text-gray-500">Tanggal:</span> {{ $transaction->trx_date->format('d-m-Y') }}</div>
                    <div><span class="text-gray-500">Kas:</span> {{ $transaction->cashAccount->name }}</div>
                    <div><span class="text-gray-500">Kategori:</span> {{ $transaction->category->name }}</div>
                    <div><span class="text-gray-500">Tipe:</span> {{ ucfirst($transaction->type) }}</div>
                    <div><span class="text-gray-500">Nominal:</span> Rp
                        {{ number_format($transaction->amount, 2, ',', '.') }}
                    </div>
                    <div><span class="text-gray-500">Status:</span> {{ ucfirst($transaction->status) }}</div>
                    <div><span class="text-gray-500">Dibuat oleh:</span> {{ $transaction->creator?->name ?? '-' }}</div>
                    <div><span class="text-gray-500">Disetujui oleh:</span> {{ $transaction->approver?->name ?? '-' }}
                    </div>
                    <div><span class="text-gray-500">Disetujui pada:</span>
                        {{ $transaction->approved_at?->format('d-m-Y H:i') ?? '-' }}</div>
                </div>

                <div class="mt-4 text-sm">
                    <div class="text-gray-500">Catatan Publik:</div>
                    <div>{{ $transaction->public_note ?: '-' }}</div>
                </div>
                <div class="mt-4 text-sm">
                    <div class="text-gray-500">Catatan Internal:</div>
                    <div>{{ $transaction->internal_note ?: '-' }}</div>
                </div>

                @if ($transaction->status === 'void')
                    <div class="mt-4 text-sm text-red-600">
                        <div class="text-gray-500">Alasan Void:</div>
                        <div>{{ $transaction->void_reason }}</div>
                    </div>
                @endif

                <div class="mt-6 flex items-center gap-3">
                    <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gray-600">Kembali</a>
                    @can('update', $transaction)
                        <a href="{{ route('admin.transactions.edit', $transaction) }}"
                            class="text-sm text-blue-600">Edit</a>
                    @endcan
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="text-sm text-gray-700 mb-2">Lampiran</div>
                <ul class="text-sm space-y-1">
                    @forelse ($transaction->attachments as $attachment)
                        <li><a href="{{ route('admin.transactions.attachments.view', $attachment) }}"
                                class="text-blue-600 hover:underline" target="_blank">{{ $attachment->file_name }}</a>
                            ({{ $attachment->mime }})</li>
                    @empty
                        <li class="text-gray-500">Belum ada lampiran.</li>
                    @endforelse
                </ul>

                @can('update', $transaction)
                    <form method="POST" action="{{ route('admin.transactions.attachments.store', $transaction) }}"
                        enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <input type="file" name="attachment" class="text-sm">
                        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                        <div class="mt-2">
                            <x-primary-button>Tambah Lampiran</x-primary-button>
                        </div>
                    </form>
                @endcan
            </div>

            @can('void', $transaction)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-700 mb-2">Void Transaksi</div>
                    <form method="POST" action="{{ route('admin.transactions.void', $transaction) }}" class="space-y-2">
                        @csrf
                        <textarea name="void_reason" class="w-full border-gray-300 rounded-md" placeholder="Alasan void"
                            required></textarea>
                        <x-input-error :messages="$errors->get('void_reason')" class="mt-2" />
                        <x-danger-button onclick="return confirm('Void transaksi ini?')">Void</x-danger-button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>