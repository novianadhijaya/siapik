<x-guest-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="/" class="text-emerald-600 hover:text-emerald-800 text-sm flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Beranda
                        </a>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $news->title }}</h1>

                    <div class="flex items-center text-sm text-gray-500 mb-6 gap-4">
                        <span
                            class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full text-xs font-semibold uppercase">{{ $news->category }}</span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $news->published_at?->format('d F Y') }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $news->author->name }}
                        </span>
                    </div>

                    @if ($news->thumbnail)
                        <div class="mb-8 rounded-xl overflow-hidden shadow-md">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($news->thumbnail) }}"
                                alt="{{ $news->title }}" class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <div class="prose prose-emerald max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>