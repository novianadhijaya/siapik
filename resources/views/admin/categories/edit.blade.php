<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <x-input-label for="name" value="Nama Kategori" />
                        <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $category->name) }}" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="type" value="Tipe" />
                        <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md">
                            <option value="income" @selected(old('type', $category->type) === 'income')>Income</option>
                            <option value="expense" @selected(old('type', $category->type) === 'expense')>Expense</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_public_visible" name="is_public_visible" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('is_public_visible', $category->is_public_visible)) />
                        <label for="is_public_visible" class="text-sm text-gray-700">Tampilkan di publik</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
