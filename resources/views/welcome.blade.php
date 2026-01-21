<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Masjid Al-Ikhlas') }}</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Fallback for Hero Image */
        .hero-bg {
            background-image: url("{{ asset('images/hero-bg.jpg') }}");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="antialiased font-sans text-gray-800 bg-gray-50">

    <!-- TOP HEADER (Logo & Prayer Times) -->
    <header class="bg-white border-b border-emerald-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center h-auto md:h-20 py-4 md:py-0">
                <!-- Branding -->
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="bg-emerald-600 p-2 rounded-lg text-white mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 leading-none">WEBSITE</h1>
                        <p class="text-xs text-emerald-600 font-medium tracking-wider">MUSHULA AT-TAUBAH</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex items-center space-x-6 text-sm font-medium text-gray-600">
                    <a href="#" class="hover:text-emerald-600 transition">Beranda</a>
                    <a href="#" class="hover:text-emerald-600 transition">Tentang</a>
                    <a href="{{ route('public.prayer-schedule') }}" class="hover:text-emerald-600 transition">Jadwal
                        Sholat</a>
                    <a href="{{ route('public.transparency', ['group' => 'mushola']) }}"
                        class="hover:text-emerald-600 transition">Laporan Mushola</a>
                    <a href="{{ route('public.transparency', ['group' => 'rukem']) }}"
                        class="hover:text-emerald-600 transition">Laporan Rukem</a>
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="text-emerald-600 font-bold border border-emerald-200 px-3 py-1 rounded-full hover:bg-emerald-50 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-emerald-600 font-bold border border-emerald-200 px-3 py-1 rounded-full hover:bg-emerald-50 transition">Login</a>
                    @endauth
                </nav>
            </div>
        </div>

        <!-- Running Prayer Times Bar -->
        <div class="bg-emerald-50 border-t border-emerald-100 py-2">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center text-xs md:text-sm">
                <div class="flex items-center text-emerald-800 font-semibold gap-2">
                    <span class="bg-emerald-200 px-2 py-0.5 rounded text-emerald-800">Jadwal Sholat Hari Ini</span>
                    <span
                        class="hidden md:inline text-emerald-600 font-normal">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>

                @if(isset($schedule))
                    <div class="flex space-x-4 md:space-x-8 text-gray-700 font-medium">
                        <div class="flex flex-col md:flex-row items-center gap-1">
                            <span class="text-xs text-gray-500 uppercase">Subuh</span>
                            <span class="font-bold text-gray-900">{{ $schedule['subuh'] }}</span>
                        </div>
                        <div class="flex flex-col md:flex-row items-center gap-1">
                            <span class="text-xs text-gray-500 uppercase">Dzuhur</span>
                            <span class="font-bold text-gray-900">{{ $schedule['dzuhur'] }}</span>
                        </div>
                        <div class="flex flex-col md:flex-row items-center gap-1">
                            <span class="text-xs text-gray-500 uppercase">Ashar</span>
                            <span class="font-bold text-gray-900">{{ $schedule['ashar'] }}</span>
                        </div>
                        <div class="flex flex-col md:flex-row items-center gap-1">
                            <span class="text-xs text-gray-500 uppercase">Maghrib</span>
                            <span class="font-bold text-gray-900">{{ $schedule['maghrib'] }}</span>
                        </div>
                        <div class="flex flex-col md:flex-row items-center gap-1">
                            <span class="text-xs text-gray-500 uppercase">Isya</span>
                            <span class="font-bold text-gray-900">{{ $schedule['isya'] }}</span>
                        </div>
                    </div>
                @else
                    <span class="text-gray-500 italic">Jadwal tidak tersedia</span>
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <div class="relative w-full bg-gray-900 hero-bg" style="min-height: 500px; height: 60vh;">
        <div class="absolute inset-0 bg-black/50"></div>

        <!-- Floating Info Card -->
        <div class="absolute -bottom-16 left-0 right-0 z-20 px-4">
            <div
                class="max-w-6xl mx-auto bg-white rounded-xl shadow-2xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 border-t-4 border-emerald-500 relative">

                <!-- Mosque Address -->
                <div class="flex items-start gap-4 flex-1">
                    <div class="p-3 bg-emerald-100 rounded-lg text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">MUSHOLA AT-TAUBAH</h3>
                        <p class="text-sm text-gray-600 mt-1 leading-relaxed">Perumahan Kutabumi 6 Tahap 6 New
                            Residence, Jl. Raya
                            Rajeg Mulya, Rajeg Mulya, Kec. Rajeg, Kabupaten Tangerang, Banten</p>
                    </div>
                </div>

                <!-- Vertical Divider -->
                <div class="hidden md:block w-px h-16 bg-gray-200"></div>

                <!-- Imam/Takmir -->
                <div class="flex items-center gap-4 flex-1">
                    <img src="https://ui-avatars.com/api/?name=Agus+Hermawan&background=10b981&color=fff" alt="Takmir"
                        class="w-12 h-12 rounded-full border-2 border-white shadow-sm">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">AGUS HERMAWAN</h3>
                        <p class="text-xs text-gray-500 font-medium">Ketua Takmir</p>
                        <!-- <a href="#"
                            class="text-xs text-emerald-600 font-semibold hover:underline mt-1 inline-block">LIHAT
                            PROFIL</a> -->
                    </div>
                </div>

                <!-- Vertical Divider -->
                <div class="hidden md:block w-px h-16 bg-gray-200"></div>

                <!-- Contact -->
                <div class="flex items-start gap-4 flex-1 justify-end text-right">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide">PUSAT INFORMASI</h3>
                        <p class="text-2xl font-bold text-emerald-600 font-mono mt-1">0812-3456-7890</p>

                    </div>
                    <div class="p-3 bg-gray-100 rounded-lg text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FINANCIAL REPORT SECTION (Green Theme) -->
    <div class="bg-emerald-600 pt-24 pb-16 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-8">

                <!-- Latest Transactions (Table) -->
                <div class="flex-1">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold uppercase tracking-wider border-b-2 border-emerald-400 pb-1">
                            Laporan Infaq Terbaru</h3>
                        <a href="{{ route('public.transparency') }}"
                            class="text-xs bg-emerald-700 hover:bg-emerald-800 px-3 py-1 rounded transition border border-emerald-500">LIHAT
                            SEMUA</a>
                    </div>

                    <div class="bg-white/10 backdrop-blur-sm rounded-lg overflow-hidden border border-emerald-500/30">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-emerald-800/50 text-emerald-100 uppercase text-xs font-semibold">
                                <tr>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Keterangan</th>
                                    <th class="px-4 py-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-500/30">
                                @forelse($recentTransactions as $trx)
                                    <tr class="hover:bg-emerald-700/30 transition">
                                        <td class="px-4 py-3 font-mono text-emerald-200">
                                            {{ \Carbon\Carbon::parse($trx->trx_date)->format('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 truncate max-w-[200px]">{{ $trx->public_note ?: '-' }}</td>
                                        <td
                                            class="px-4 py-3 text-right font-mono font-bold {{ $trx->type == 'income' ? 'text-green-300' : 'text-red-300' }}">
                                            {{ $trx->type == 'income' ? '+' : '-' }} Rp
                                            {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-6 text-center text-emerald-200 italic">Belum ada data
                                            transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Total Balance (Card) -->
                <div class="w-full md:w-96">
                    <h3 class="text-lg font-bold uppercase tracking-wider border-b-2 border-emerald-400 pb-1 mb-4">
                        Laporan Saldo Dana</h3>

                    <div class="bg-white text-gray-800 rounded-xl p-6 shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-24 h-24 text-emerald-900" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.15-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.61 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.35 0 .81.91 1.32 2.69 1.75 2.55.62 4.15 1.71 4.15 3.66 0 1.94-1.15 3.12-2.91 3.46z" />
                            </svg>
                        </div>

                        <p class="text-sm font-semibold text-gray-500 uppercase">Total Saldo Saat Ini</p>
                        <h2 class="text-4xl font-extrabold text-emerald-600 mt-2">Rp
                            {{ number_format($totalBalance, 0, ',', '.') }},-
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Per {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                        </p>

                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h4 class="text-xs font-bold text-gray-400 uppercase mb-2">Salurkan Infaq Anda:</h4>
                            <div class="bg-emerald-50 rounded p-3 border border-emerald-100 flex items-center gap-3">
                                <div class="bg-blue-800 text-white text-xs font-bold px-2 py-1 rounded">BCA</div>
                                <div class="text-sm font-mono font-bold text-gray-700">123-00-0000000-0</div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 text-center">a.n mushola at-taubah</p>
                        </div>

                        <a href="{{ route('public.transparency') }}"
                            class="block w-full text-center mt-6 py-3 border-2 border-emerald-500 text-emerald-600 font-bold rounded-lg hover:bg-emerald-50 transition uppercase text-sm tracking-wide">
                            Lihat Rincian Laporan
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- NEWS SECTION -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-gray-900 border-l-4 border-emerald-500 pl-4 py-1">Berita & Kegiatan
                    Terbaru</h3>
                <a href="#" class="text-emerald-600 font-semibold hover:underline">Lihat Semua Berita</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @forelse($latestNews as $news)
                    <a href="{{ route('news.show', $news) }}" class="group block">
                        <article class="cursor-pointer">
                            <div class="overflow-hidden rounded-lg shadow-sm mb-3">
                                @if ($news->thumbnail)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($news->thumbnail) }}"
                                        alt="{{ $news->title }}"
                                        class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-emerald-600 uppercase">{{ ucfirst($news->category) }}</span>
                            <h4
                                class="font-bold text-lg text-gray-900 leading-tight group-hover:text-emerald-600 transition mt-1 line-clamp-2">
                                {{ $news->title }}
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $news->published_at ? $news->published_at->format('d F Y') : '-' }}
                            </p>
                        </article>
                    </a>
                @empty
                    <div class="col-span-1 md:col-span-4 text-center py-12 text-gray-500">
                        <p class="text-lg">Belum ada berita terbaru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h5 class="text-white font-bold uppercase mb-4 tracking-wider">Tentang Kami</h5>
                    <p class="text-sm leading-relaxed">Mushola At-Taubah adalah pusat kegiatan ibadah dan sosial
                        masyarakat. Kami berkomitmen untuk transparansi dan akuntabilitas dalam pengelolaan dana umat.
                    </p>
                </div>
                <div>
                    <h5 class="text-white font-bold uppercase mb-4 tracking-wider">Tautan Cepat</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">Profil Masjid</a>
                        </li>
                        <li><a href="{{ route('public.transparency') }}" class="hover:text-white transition">Laporan
                                Keuangan</a></li>
                        <li><a href="#" class="hover:text-white transition">Jadwal Kajian</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontak Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold uppercase mb-4 tracking-wider">Hubungi Kami</h5>
                    <p class="text-sm leading-relaxed">Perumahan Kutabumi 6 Tahap 6 New
                        Residence, Jl. Raya
                        Rajeg Mulya, Rajeg Mulya, Kec. Rajeg, Kabupaten Tangerang, Banten</p>
                    <p class="text-sm mt-2">Email: adhiareta@gmail.com</p>
                    <p class="text-sm mt-1">WA: 0812-3456-7890</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-xs">&copy; {{ date('Y') }} SIKEMUS. Build With Hamba Allah.</p>
                <div class="mt-4 md:mt-0 flex space-x-4">
                    <!-- Social Icons Foot -->
                </div>
            </div>
        </div>
    </footer>

</body>

</html>