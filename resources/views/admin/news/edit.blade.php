<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Berita
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" value="Judul" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $news->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" value="Kategori" />
                        <select id="category" name="category"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Pilih Kategori</option>
                            <option value="kegiatan" @selected(old('category', $news->category) == 'kegiatan')>Kegiatan
                            </option>
                            <option value="kajian" @selected(old('category', $news->category) == 'kajian')>Kajian</option>
                            <option value="sosial" @selected(old('category', $news->category) == 'sosial')>Sosial</option>
                            <option value="pembangunan" @selected(old('category', $news->category) == 'pembangunan')>
                                Pembangunan</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="content" value="Konten" />
                        <textarea id="content" name="content" rows="10"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                            required>{{ old('content', $news->content) }}</textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="thumbnail" value="Gambar (Thumbnail)" />
                        @if ($news->thumbnail)
                            <div class="mb-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($news->thumbnail) }}"
                                    class="h-40 w-auto max-w-xl rounded object-cover border">
                            </div>
                        @endif
                        <input id="thumbnail" name="thumbnail" type="file" class="mt-1 block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-emerald-50 file:text-emerald-700
                            hover:file:bg-emerald-100" accept="image/*">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                        <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="published_at" value="Tanggal Publish" />
                        <input id="published_at" name="published_at" type="datetime-local"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                            :value="old('published_at', $news->published_at?->format('Y-m-d\TH:i'))">
                        <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Update Berita</x-primary-button>
                        <a href="{{ route('admin.news.index') }}" class="text-gray-600 hover:text-gray-900">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>