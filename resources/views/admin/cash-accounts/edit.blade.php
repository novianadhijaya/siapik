<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.cash-accounts.update', $cashAccount) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <x-input-label for="name" value="Nama Kas" />
                        <x-text-input id="name" name="name" class="mt-1 block w-full"
                            value="{{ old('name', $cashAccount->name) }}" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="type" value="Tipe" />
                        <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md">
                            @foreach (['cash' => 'Cash', 'bank' => 'Bank', 'ewallet' => 'E-Wallet', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $cashAccount->type) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>
                    <div x-data="{
                        rawValue: '{{ old('opening_balance', intval($cashAccount->opening_balance)) }}',
                        get displayValue() {
                            if (!this.rawValue) return '';
                            return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(this.rawValue);
                        },
                        set displayValue(val) {
                            this.rawValue = val.replace(/\D/g, '');
                        }
                    }">
                        <x-input-label for="opening_balance" value="Saldo Awal" />
                        <!-- Visible Input (Formatted) -->
                        <input type="text"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            x-model="displayValue" placeholder="0" inputmode="numeric"
                            @keydown="if (!/^[0-9]$/.test($event.key) && !isControlKey($event)) $event.preventDefault()"
                            required />
                        <!-- Hidden Input (Raw Value) -->
                        <input type="hidden" name="opening_balance" x-bind:value="rawValue">
                        <x-input-error :messages="$errors->get('opening_balance')" class="mt-2" />
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1" class="rounded border-gray-300"
                            @checked(old('is_active', $cashAccount->is_active)) />
                        <label for="is_active" class="text-sm text-gray-700">Aktif</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.cash-accounts.index') }}" class="text-sm text-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.isControlKey = function (e) {
                // Allow: backspace, delete, tab, escape, enter, arrows
                if ([46, 8, 9, 27, 13, 110, 190].indexOf(e.keyCode) !== -1 ||
                    // Allow: Ctrl+A, Command+A
                    (e.keyCode == 65 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: Ctrl+C, Command+C
                    (e.keyCode == 67 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: Ctrl+V, Command+V
                    (e.keyCode == 86 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: Ctrl+X, Command+X
                    (e.keyCode == 88 && (e.ctrlKey === true || e.metaKey === true)) ||
                    // Allow: home, end, left, right, down, up
                    (e.keyCode >= 35 && e.keyCode <= 40)) {
                    return true;
                }
                return false;
            };
        });
    </script>
    </div>
</x-app-layout>