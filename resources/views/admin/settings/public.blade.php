<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Transparansi Publik
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="text-sm text-green-700 mb-4">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.settings.public.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="flex items-center gap-2">
                        <input id="public_enabled" name="public_enabled" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('public_enabled', $setting->public_enabled)) />
                        <label for="public_enabled" class="text-sm text-gray-700">Aktifkan transparansi publik</label>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="show_balance_per_cash" name="show_balance_per_cash" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('show_balance_per_cash', $setting->show_balance_per_cash)) />
                        <label for="show_balance_per_cash" class="text-sm text-gray-700">Tampilkan saldo per kas</label>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="show_transaction_list" name="show_transaction_list" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('show_transaction_list', $setting->show_transaction_list)) />
                        <label for="show_transaction_list" class="text-sm text-gray-700">Tampilkan daftar transaksi</label>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="show_income_categories" name="show_income_categories" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('show_income_categories', $setting->show_income_categories)) />
                        <label for="show_income_categories" class="text-sm text-gray-700">Tampilkan rekap kategori pemasukan</label>
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="show_expense_categories" name="show_expense_categories" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('show_expense_categories', $setting->show_expense_categories)) />
                        <label for="show_expense_categories" class="text-sm text-gray-700">Tampilkan rekap kategori pengeluaran</label>
                    </div>

                    <div>
                        <x-input-label for="period_default" value="Periode Default" />
                        <select id="period_default" name="period_default" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="monthly" @selected(old('period_default', $setting->period_default) === 'monthly')>Bulanan</option>
                            <option value="weekly" @selected(old('period_default', $setting->period_default) === 'weekly')>Mingguan</option>
                        </select>
                        <x-input-error :messages="$errors->get('period_default')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
