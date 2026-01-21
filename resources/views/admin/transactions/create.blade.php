<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Transaksi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.transactions.store') }}" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="trx_date" value="Tanggal" />
                            <x-text-input id="trx_date" name="trx_date" type="date" class="mt-1 block w-full"
                                value="{{ old('trx_date', now()->toDateString()) }}" required />
                            <x-input-error :messages="$errors->get('trx_date')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="type" value="Tipe" />
                            <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md">
                                <option value="income" @selected(old('type') === 'income')>Income</option>
                                <option value="expense" @selected(old('type') === 'expense')>Expense</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="cash_account_id" value="Kas" />
                            <select id="cash_account_id" name="cash_account_id"
                                class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}" @selected(old('cash_account_id') == $account->id)>
                                        {{ $account->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('cash_account_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="category_id" value="Kategori" />
                            <select id="category_id" name="category_id"
                                class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-type="{{ $category->type }}"
                                        @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                        <div x-data="{
                            rawValue: '{{ old('amount', '') }}',
                            get displayValue() {
                                if (!this.rawValue) return '';
                                return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(this.rawValue);
                            },
                            set displayValue(val) {
                                this.rawValue = val.replace(/\D/g, '');
                            }
                        }">
                            <x-input-label for="amount" value="Nominal" />
                            <!-- Visible Input (Formatted) -->
                            <input type="text"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                x-model="displayValue" placeholder="0" inputmode="numeric"
                                @keydown="if (!/^[0-9]$/.test($event.key) && !isControlKey($event)) $event.preventDefault()"
                                required />
                            <!-- Hidden Input (Raw Value) -->
                            <input type="hidden" name="amount" x-bind:value="rawValue">
                            <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md">
                                <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                                <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="public_note" value="Catatan Publik" />
                        <textarea id="public_note" name="public_note"
                            class="mt-1 block w-full border-gray-300 rounded-md">{{ old('public_note') }}</textarea>
                        <x-input-error :messages="$errors->get('public_note')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="internal_note" value="Catatan Internal" />
                        <textarea id="internal_note" name="internal_note"
                            class="mt-1 block w-full border-gray-300 rounded-md">{{ old('internal_note') }}</textarea>
                        <x-input-error :messages="$errors->get('internal_note')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="attachments" value="Lampiran (opsional)" />
                        <input id="attachments" name="attachments[]" type="file" multiple
                            class="mt-1 block w-full text-sm">
                        <x-input-error :messages="$errors->get('attachments')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.transactions.index') }}" class="text-sm text-gray-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Numeric Input Helper
                window.getAllowedKey = function (e) {
                    return e.key;
                };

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

                // Initialize filters
                const typeSelect = document.getElementById('type');
                const categorySelect = document.getElementById('category_id');
                const categoryOptions = Array.from(categorySelect.options);

                function filterCategories() {
                    const selectedType = typeSelect.value;
                    let firstVisible = null;
                    let currentSelectedValid = false;

                    categoryOptions.forEach(option => {
                        const optionType = option.getAttribute('data-type');
                        // Always show if no data-type (placeholder?) or matches selected type
                        if (!optionType || optionType === selectedType) {
                            option.style.display = '';
                            option.disabled = false; // Ensure it's selectable matches
                            if (!firstVisible) firstVisible = option;
                            if (option.selected) currentSelectedValid = true;
                        } else {
                            option.style.display = 'none';
                            option.disabled = true; // Make sure it can't be selected
                        }
                    });

                    // If the currently selected option is now hidden, select the first visible one
                    if (!currentSelectedValid && firstVisible) {
                        categorySelect.value = firstVisible.value;
                        // Trigger change event if needed by other scripts, though likely not here
                    } else if (!currentSelectedValid) {
                        categorySelect.value = ''; // Or handling empty state
                    }
                }

                typeSelect.addEventListener('change', filterCategories);
                // Initial filter
                filterCategories();
            });
        </script>
    </div>
</x-app-layout>