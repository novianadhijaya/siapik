<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transparansi Keuangan - {{ config('app.name', 'Mushola At-Taubah') }}</title>

    <!-- Fonts -->
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans text-gray-800 bg-gray-50">

    <!-- TOP HEADER -->
    <header class="bg-white border-b border-emerald-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center h-auto md:h-20 py-4 md:py-0">
                <!-- Branding -->
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="bg-emerald-600 p-2 rounded-lg text-white mr-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 leading-none">WEBSITE</h1>
                        <p class="text-xs text-emerald-600 font-medium tracking-wider">MUSHOLA AT-TAUBAH</p>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex items-center space-x-6">
                    <a href="/" class="text-sm font-medium text-gray-500 hover:text-emerald-600 transition">Beranda</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-emerald-600 transition">Tentang</a>
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-emerald-600 transition">Jadwal
                        Sholat</a>
                    <a href="{{ route('public.transparency', ['group' => 'mushola']) }}"
                        class="text-sm font-bold {{ request('group') == 'mushola' ? 'text-emerald-600' : 'text-gray-500 hover:text-emerald-600' }} transition">Laporan
                        Mushola</a>
                    <a href="{{ route('public.transparency', ['group' => 'rukem']) }}"
                        class="text-sm font-bold {{ request('group') == 'rukem' ? 'text-emerald-600' : 'text-gray-500 hover:text-emerald-600' }} transition">Laporan
                        Rukem</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-full text-sm font-medium hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="px-4 py-2 border border-emerald-600 text-emerald-600 rounded-full text-sm font-medium hover:bg-emerald-50 transition">
                                Login
                            </a>
                        @endauth
                    @endif
                </nav>
            </div>
        </div>

        <!-- Prayer Times Bar -->
        <div class="bg-emerald-50 border-t border-emerald-100 py-2">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-600">
                <div class="flex items-center mb-2 md:mb-0">
                    <span class="bg-emerald-200 text-emerald-800 px-2 py-0.5 rounded mr-2 font-bold">Jadwal Sholat Hari
                        Ini</span>
                    <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="flex space-x-4 font-medium uppercase tracking-wide">
                    @if($schedule)
                        <span>Subuh <strong class="text-emerald-700">{{ $schedule['subuh'] }}</strong></span>
                        <span>Dzuhur <strong class="text-emerald-700">{{ $schedule['dzuhur'] }}</strong></span>
                        <span>Ashar <strong class="text-emerald-700">{{ $schedule['ashar'] }}</strong></span>
                        <span>Maghrib <strong class="text-emerald-700">{{ $schedule['maghrib'] }}</strong></span>
                        <span>Isya <strong class="text-emerald-700">{{ $schedule['isya'] }}</strong></span>
                    @else
                        <span>Jadwal tidak tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION (Small) -->
    <div class="relative w-full bg-gray-900" style="height: 300px;">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero-bg.jpg') }}" alt="Background" class="w-full h-full object-cover opacity-40">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center px-4">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight drop-shadow-lg">
                    Transparansi Keuangan
                </h1>
                <p class="text-lg text-emerald-100 max-w-2xl mx-auto drop-shadow-md">
                    Laporan keuangan terbuka Mushola At-Taubah sebagai wujud akuntabilitas dan kepercayaan umat.
                </p>
            </div>
        </div>
    </div>

    <!-- CONTENT SECTION -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10 pb-20">
        <!-- Main Card -->
        <div class="bg-white rounded-xl shadow-xl overflow-hidden mb-10">
            <!-- Filter Bar -->
            <div
                class="border-b border-gray-100 bg-gray-50/50 p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <h2 class="text-lg font-bold text-gray-800">Periode: {{ $periodLabel }}</h2>
                <form method="GET" action="{{ route('public.transparency', ['group' => $group]) }}"
                    class="flex items-center gap-2">

                    <div class="flex items-center gap-2 bg-white px-3 py-2 rounded-lg border border-gray-300 hover:border-emerald-400 transition cursor-pointer group"
                        onclick="document.getElementById('start_period')._flatpickr.open()">
                        <span
                            class="text-xs text-gray-500 font-bold uppercase mr-1 group-hover:text-emerald-600 transition">Dari:</span>
                        <div class="relative flex items-center">
                            <input type="text" id="start_period" name="start_period" value="{{ $startPeriod }}"
                                placeholder="Pilih Bulan"
                                class="month-picker text-sm focus:outline-none text-gray-700 bg-transparent w-32 cursor-pointer font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-gray-400 ml-1 group-hover:text-emerald-500 transition" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 bg-white px-3 py-2 rounded-lg border border-gray-300 hover:border-emerald-400 transition cursor-pointer group"
                        onclick="document.getElementById('end_period')._flatpickr.open()">
                        <span
                            class="text-xs text-gray-500 font-bold uppercase mr-1 group-hover:text-emerald-600 transition">Sampai:</span>
                        <div class="relative flex items-center">
                            <input type="text" id="end_period" name="end_period" value="{{ $endPeriod }}"
                                placeholder="Pilih Bulan"
                                class="month-picker text-sm focus:outline-none text-gray-700 bg-transparent w-32 cursor-pointer font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-gray-400 ml-1 group-hover:text-emerald-500 transition" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>

                    <button type="submit"
                        class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-md shadow-emerald-200">
                        Filter
                    </button>
                    @if(request('start_period') || request('end_period'))
                        <a href="{{ request()->url() }}"
                            class="text-gray-500 hover:text-emerald-600 text-sm underline ml-2">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Flatpickr Setup -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
            <style>
                .flatpickr-calendar {
                    font-family: inherit;
                    border-radius: 0.75rem;
                    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                }

                .flatpickr-monthSelect-month.selected {
                    background: #059669 !important;
                    /* emerald-600 */
                    border-color: #059669 !important;
                }

                .flatpickr-current-month {
                    font-weight: 700;
                }
            </style>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    flatpickr(".month-picker", {
                        plugins: [
                            new monthSelectPlugin({
                                shorthand: true, //defaults to false
                                dateFormat: "Y-m", //defaults to "F Y"
                                altFormat: "F Y", //defaults to "F Y"
                                theme: "light" // defaults to "light"
                            })
                        ],
                        altInput: true,
                        altFormat: "F Y",
                        dateFormat: "Y-m",
                        disableMobile: true // Force flatpickr on mobile for consistent UX
                    });
                });
            </script>
        </div>

        <div class="p-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 {{ !$group ? 'lg:grid-cols-2' : '' }} gap-8 mb-12">

                <!-- MUSHOLA SECTION -->
                @if((!$group || $group === 'mushola') && isset($musholaSummary))
                    <div>
                        <!-- Header -->
                        <div class="flex items-center gap-3 border-b border-emerald-100 pb-3 mb-6">
                            <span
                                class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-xs font-bold tracking-wider">[
                                MUSHOLA ]</span>
                            <h3 class="text-lg font-bold text-gray-800">Dana Mushola</h3>
                        </div>

                        <!-- Cards -->
                        <div class="{{ $group ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'space-y-6' }}">
                            <!-- Income -->
                            <div
                                class="bg-emerald-50 rounded-xl p-6 border border-emerald-100 relative overflow-hidden group hover:shadow-md transition">
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-emerald-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 11l5-5m0 0l5 5m-5-5v12" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-xs font-bold text-emerald-800 uppercase tracking-wide">Pemasukan</span>
                                </div>
                                <p class="text-2xl font-extrabold text-gray-900 relative z-10">Rp
                                    {{ number_format($musholaSummary['income'], 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] text-emerald-600 mt-1 font-medium relative z-10">Bulan
                                    {{ $periodLabel }}
                                </p>
                            </div>

                            <!-- Expense -->
                            <div
                                class="bg-rose-50 rounded-xl p-6 border border-rose-100 relative overflow-hidden group hover:shadow-md transition">
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-rose-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-rose-800 uppercase tracking-wide">Pengeluaran</span>
                                </div>
                                <p class="text-2xl font-extrabold text-gray-900 relative z-10">Rp
                                    {{ number_format($musholaSummary['expense'], 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] text-rose-600 mt-1 font-medium relative z-10">Bulan
                                    {{ $periodLabel }}
                                </p>
                            </div>

                            <!-- Balance -->
                            <div
                                class="bg-blue-50 rounded-xl p-6 border border-blue-100 relative overflow-hidden group hover:shadow-md transition">
                                <div
                                    class="absolute -right-6 -top-6 opacity-10 transform rotate-12 group-hover:scale-110 transition duration-500">
                                    <svg class="w-32 h-32 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.61 1.87 1.22 0 2.4-.7 2.4-2.37 0-2.27-4.07-2.67-4.07-5.4 0-1.08.79-1.95 2.37-2.27V4h2.67v1.93c1.71.36 3.17 1.46 3.27 3.4h-1.96c-.1-1.05-.82-1.87-2.61-1.87-1.22 0-2.4.7-2.4 2.37 0 2.27 4.07 2.67 4.07 5.4 0 1.1-.9 1.98-2.67 2.26z" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-blue-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-blue-800 uppercase tracking-wide">Saldo
                                        Dana</span>
                                </div>
                                <p class="text-3xl font-extrabold text-blue-900 relative z-10">Rp
                                    {{ number_format($musholaBalance, 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] text-blue-600 mt-1 font-medium relative z-10">Total Kumulatif</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- RUKEM SECTION -->
                @if((!$group || $group === 'rukem') && isset($rukemSummary))
                    <div>
                        <!-- Header -->
                        <div class="flex items-center gap-3 border-b border-purple-100 pb-3 mb-6">
                            <span
                                class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs font-bold tracking-wider">[
                                RUKEM ]</span>
                            <h3 class="text-lg font-bold text-gray-800">Dana Rukem (Rukun Kematian)</h3>
                        </div>

                        <!-- Cards -->
                        <div class="{{ $group ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'space-y-6' }}">
                            <!-- Income -->
                            <div
                                class="bg-emerald-50 rounded-xl p-6 border border-emerald-100 relative overflow-hidden group hover:shadow-md transition">
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-emerald-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 11l5-5m0 0l5 5m-5-5v12" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-xs font-bold text-emerald-800 uppercase tracking-wide">Pemasukan</span>
                                </div>
                                <p class="text-2xl font-extrabold text-gray-900 relative z-10">Rp
                                    {{ number_format($rukemSummary['income'], 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] text-emerald-600 mt-1 font-medium relative z-10">Bulan
                                    {{ $periodLabel }}
                                </p>
                            </div>

                            <!-- Expense -->
                            <div
                                class="bg-rose-50 rounded-xl p-6 border border-rose-100 relative overflow-hidden group hover:shadow-md transition">
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-rose-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-bold text-rose-800 uppercase tracking-wide">Pengeluaran</span>
                                </div>
                                <p class="text-2xl font-extrabold text-gray-900 relative z-10">Rp
                                    {{ number_format($rukemSummary['expense'], 0, ',', '.') }}
                                </p>
                                <p class="text-[10px] text-rose-600 mt-1 font-medium relative z-10">Bulan
                                    {{ $periodLabel }}
                                </p>
                            </div>

                            <!-- Balance -->
                            <div
                                class="bg-purple-50 rounded-xl p-6 border border-purple-100 relative overflow-hidden group hover:shadow-md transition">
                                <div
                                    class="absolute -right-6 -top-6 opacity-10 transform rotate-12 group-hover:scale-110 transition duration-500">
                                    <svg class="w-32 h-32 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.61 1.87 1.22 0 2.4-.7 2.4-2.37 0-2.27-4.07-2.67-4.07-5.4 0-1.08.79-1.95 2.37-2.27V4h2.67v1.93c1.71.36 3.17 1.46 3.27 3.4h-1.96c-.1-1.05-.82-1.87-2.61-1.87-1.22 0-2.4.7-2.4 2.37 0 2.27 4.07 2.67 4.07 5.4 0 1.1-.9 1.98-2.67 2.26z" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-4 mb-3 relative z-10">
                                    <div class="p-2 bg-white rounded-lg shadow-sm text-purple-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-bold text-purple-800 uppercase tracking-wide">Saldo
                                        Dana</span>
                                </div>
                                <p class="text-3xl font-extrabold text-purple-900 relative z-10">Rp
                                    {{ number_format($rukemBalance, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-purple-600 mt-2 font-medium relative z-10">Total Kumulatif</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Transaction Lists -->
            @if ($setting->show_transaction_list)
                <div class="space-y-12">

                    <!-- MUSHOLA TRANSACTIONS -->
                    @if(!$group || $group === 'mushola')
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                    <span class="w-1 h-8 bg-emerald-500 rounded-full"></span>
                                    Rincian Transaksi Mushola
                                </h3>
                            </div>

                            <div class="bg-white border border-emerald-100 rounded-lg overflow-hidden shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-emerald-100">
                                        <thead class="bg-emerald-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-emerald-800 uppercase tracking-wider">
                                                    Tanggal</th>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-emerald-800 uppercase tracking-wider">
                                                    Kategori</th>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-emerald-800 uppercase tracking-wider">
                                                    Keterangan</th>
                                                <th
                                                    class="px-6 py-4 text-right text-xs font-bold text-emerald-800 uppercase tracking-wider">
                                                    Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-100">
                                            @forelse ($transactionsMushola as $transaction)
                                                <tr class="hover:bg-emerald-50/50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                                        {{ $transaction->trx_date->format('d M Y') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span
                                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $transaction->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} uppercase tracking-wide">
                                                            {{ $transaction->category->name }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                                        {{ $transaction->public_note ?: '-' }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                        {{ $transaction->type === 'income' ? '+' : '-' }} Rp
                                                        {{ number_format($transaction->amount, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                                        <div class="flex flex-col items-center">
                                                            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                            </svg>
                                                            <p class="font-medium">Belum ada transaksi Mushola</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if($transactionsMushola->hasPages())
                                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                        {{ $transactionsMushola->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- RUKEM TRANSACTIONS -->
                    @if(!$group || $group === 'rukem')
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                                    <span class="w-1 h-8 bg-purple-500 rounded-full"></span>
                                    Rincian Transaksi Rukem
                                </h3>
                            </div>

                            <div class="bg-white border border-purple-100 rounded-lg overflow-hidden shadow-sm">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-purple-100">
                                        <thead class="bg-purple-50">
                                            <tr>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-purple-800 uppercase tracking-wider">
                                                    Tanggal</th>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-purple-800 uppercase tracking-wider">
                                                    Kategori</th>
                                                <th
                                                    class="px-6 py-4 text-left text-xs font-bold text-purple-800 uppercase tracking-wider">
                                                    Keterangan</th>
                                                <th
                                                    class="px-6 py-4 text-right text-xs font-bold text-purple-800 uppercase tracking-wider">
                                                    Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-100">
                                            @forelse ($transactionsRukem as $transaction)
                                                <tr class="hover:bg-purple-50/50 transition">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                                        {{ $transaction->trx_date->format('d M Y') }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <span
                                                            class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $transaction->type === 'income' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} uppercase tracking-wide">
                                                            {{ $transaction->category->name }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">
                                                        {{ $transaction->public_note ?: '-' }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                        {{ $transaction->type === 'income' ? '+' : '-' }} Rp
                                                        {{ number_format($transaction->amount, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                                        <div class="flex flex-col items-center">
                                                            <svg class="w-12 h-12 text-gray-300 mb-2" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                                            </svg>
                                                            <p class="font-medium">Belum ada transaksi Rukem</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if($transactionsRukem->hasPages())
                                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                        {{ $transactionsRukem->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
            @endif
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
                        masyarakat. Kami berkomitmen untuk transparansi dan akuntabilitas dalam pengelolaan dana
                        umat.
                    </p>
                </div>
                <div>
                    <h5 class="text-white font-bold uppercase mb-4 tracking-wider">Tautan Cepat</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#" class="hover:text-white transition">Profil Masjid</a></li>
                        <li><a href="{{ route('public.transparency') }}" class="hover:text-white transition">Laporan
                                Keuangan</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontak Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-white font-bold uppercase mb-4 tracking-wider">Hubungi Kami</h5>
                    <p class="text-sm leading-relaxed">Perumahan Kutabumi 6 Tahap 6 New Residence, Jl. Raya Rajeg
                        Mulya,
                        Rajeg Mulya, Kec. Rajeg, Kabupaten Tangerang, Banten</p>
                    <p class="text-sm mt-2">Email: adhiareta@gmail.com</p>
                    <p class="text-sm mt-1">WA: 0812-3456-7890</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-xs">&copy; {{ date('Y') }} SIKEMUS. Build With Hamba Allah.</p>
            </div>
        </div>
    </footer>

</body>

</html>