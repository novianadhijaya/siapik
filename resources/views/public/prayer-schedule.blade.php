<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Sholat - {{ config('app.name', 'Laravel') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gray-50">
    <!-- Header Section -->
    <div class="bg-emerald-600 text-white" style="background-color: #059669;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight drop-shadow-sm font-sans">JADWAL SHOLAT</h1>
            <p class="text-xl mt-2 font-medium text-emerald-50 opacity-90">Kabupaten Tangerang & Sekitarnya</p>

            <div
                class="mt-8 bg-white/20 inline-flex items-center rounded-full px-6 py-2.5 backdrop-blur-sm border border-white/30 hover:bg-white/30 transition shadow-sm">
                <a href="/" class="text-sm font-bold text-white tracking-wide flex items-center gap-2 uppercase">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 pb-12">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Controls -->
            <div class="p-6 border-b border-gray-200 bg-gray-50 flex flex-wrap gap-4 justify-between items-center">
                <div class="text-lg font-semibold text-gray-800">
                    {{ $periodLabel }}
                </div>
                <form method="GET" action="{{ route('public.prayer-schedule') }}" class="flex gap-2">
                    <select name="month"
                        class="rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                    <select name="year"
                        class="rounded-md border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                        @foreach(range(date('Y') - 1, date('Y') + 1) as $y)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="bg-emerald-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-emerald-700 transition">
                        Perbarui
                    </button>
                    <button type="button" onclick="window.print()"
                        class="bg-gray-800 text-white px-3 py-2 rounded-md text-sm hover:bg-gray-700 transition"
                        title="Print">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-center text-sm">
                    <thead class="bg-emerald-600 text-white">
                        <tr>
                            <th class="py-3 px-2 font-medium">Tanggal</th>
                            <th class="py-3 px-2 font-medium">Imsyak</th>
                            <th class="py-3 px-2 font-medium">Subuh</th>
                            <th class="py-3 px-2 font-medium">Terbit</th>
                            <th class="py-3 px-2 font-medium">Dhuha</th>
                            <th class="py-3 px-2 font-medium">Dzuhur</th>
                            <th class="py-3 px-2 font-medium">Ashar</th>
                            <th class="py-3 px-2 font-medium">Maghrib</th>
                            <th class="py-3 px-2 font-medium">Isya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @if($schedule)
                            @foreach($schedule as $day)
                                @php
                                    $isToday = \Carbon\Carbon::now()->format('Y-m-d') === $day['date'];
                                @endphp
                                <tr
                                    class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} {{ $isToday ? 'bg-emerald-50 ring-1 ring-emerald-200' : '' }} hover:bg-emerald-50/50 transition">
                                    <td class="py-3 px-2 font-medium {{ $isToday ? 'text-emerald-700' : 'text-gray-900' }}">
                                        {{ \Carbon\Carbon::parse($day['date'])->format('d') }}
                                        <span
                                            class="block text-xs text-gray-400 font-normal">{{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l') }}</span>
                                    </td>
                                    <td class="py-3 px-2 text-gray-600">{{ $day['imsak'] }}</td>
                                    <td class="py-3 px-2 text-gray-800 font-medium">{{ $day['subuh'] }}</td>
                                    <td class="py-3 px-2 text-gray-500">{{ $day['terbit'] }}</td>
                                    <td class="py-3 px-2 text-gray-500">{{ $day['dhuha'] }}</td>
                                    <td class="py-3 px-2 text-gray-800 font-medium">{{ $day['dzuhur'] }}</td>
                                    <td class="py-3 px-2 text-gray-800 font-medium">{{ $day['ashar'] }}</td>
                                    <td class="py-3 px-2 text-gray-800 font-medium">{{ $day['maghrib'] }}</td>
                                    <td class="py-3 px-2 text-gray-800 font-medium">{{ $day['isya'] }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9" class="py-8 text-center text-gray-500">
                                    Gagal memuat data jadwal sholat.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-semibold text-emerald-800 mb-2">Parameter</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p>Lokasi: Kab. Tangerang</p>
                    <p>Koordinat: 6°10' LS 106°29' BT</p>
                    <p>Arah Kiblat: 295.14° dari Utara</p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="font-semibold text-emerald-800 mb-2">Sumber Data</h3>
                <div class="text-sm text-gray-600 space-y-1">
                    <p>API: MyQuran.com</p>
                    <p>Metode: Kemenag RI</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>