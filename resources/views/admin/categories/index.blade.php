<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.categories.create') }}" class="text-sm text-white bg-gray-800 px-4 py-2 rounded">Tambah Kategori</a>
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
                                <th class="py-2">Publik</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr class="border-b">
                                    <td class="py-2">{{ $category->name }}</td>
                                    <td class="py-2 capitalize">{{ $category->type }}</td>
                                    <td class="py-2">{{ $category->is_public_visible ? 'Ya' : 'Tidak' }}</td>
                                    <td class="py-2 space-x-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
