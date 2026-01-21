<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.transactions.update', $transaction) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="trx_date" value="Tanggal" />
                            <x-text-input id="trx_date" name="trx_date" type="date" class="mt-1 block w-full" value="{{ old('trx_date', $transaction->trx_date->toDateString()) }}" required />
                            <x-input-error :messages="$errors->get('trx_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="type" value="Tipe" />
                            <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md">
                                <option value="income" @selected(old('type', $transaction->type) === 'income')>Income</option>
                                <option value="expense" @selected(old('type', $transaction->type) === 'expense')>Expense</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="cash_account_id" value="Kas" />
                            <select id="cash_account_id" name="cash_account_id" class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}" @selected(old('cash_account_id', $transaction->cash_account_id) == $account->id)>{{ $account->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('cash_account_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="category_id" value="Kategori" />
                            <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="amount" value="Nominal" />
                            <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" value="{{ old('amount', $transaction->amount) }}" required />
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md">
                                <option value="pending" @selected(old('status', $transaction->status) === 'pending')>Pending</option>
                                <option value="draft" @selected(old('status', $transaction->status) === 'draft')>Draft</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="public_note" value="Catatan Publik" />
                        <textarea id="public_note" name="public_note" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('public_note', $transaction->public_note) }}</textarea>
                        <x-input-error :messages="$errors->get('public_note')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="internal_note" value="Catatan Internal" />
                        <textarea id="internal_note" name="internal_note" class="mt-1 block w-full border-gray-300 rounded-md">{{ old('internal_note', $transaction->internal_note) }}</textarea>
                        <x-input-error :messages="$errors->get('internal_note')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.transactions.show', $transaction) }}" class="text-sm text-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
