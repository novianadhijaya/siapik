<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Summary Cards: MUSHOLA -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                     <div class="text-gray-700 text-sm font-semibold flex items-center gap-2">
                        <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded">[ MUSHOLA ]</span>
                        <span>RINGKASAN {{ strtoupper($periodLabel) }}</span>
                     </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Income Card -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-green-600 font-bold uppercase tracking-wide">Pemasukan (Bulan Ini)</div>
                        <div class="mt-2 text-2xl font-extrabold text-green-800">Rp {{ number_format($musholaSummary['income'], 0, ',', '.') }}</div>
                    </div>
                    <!-- Expense Card -->
                    <div class="bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-red-600 font-bold uppercase tracking-wide">Pengeluaran (Bulan Ini)</div>
                        <div class="mt-2 text-2xl font-extrabold text-red-800">Rp {{ number_format($musholaSummary['expense'], 0, ',', '.') }}</div>
                    </div>
                    <!-- Balance Card (Cumulative) -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-blue-600 font-bold uppercase tracking-wide">Saldo Dana Mushola</div>
                        <div class="mt-2 text-2xl font-extrabold text-blue-800">Rp {{ number_format($musholaBalance, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards: RUKEM -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                     <div class="text-gray-700 text-sm font-semibold flex items-center gap-2">
                        <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded">[ RUKEM ]</span>
                        <span>RINGKASAN {{ strtoupper($periodLabel) }}</span>
                     </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Income Card -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-green-600 font-bold uppercase tracking-wide">Pemasukan (Bulan Ini)</div>
                        <div class="mt-2 text-2xl font-extrabold text-green-800">Rp {{ number_format($rukemSummary['income'], 0, ',', '.') }}</div>
                    </div>
                    <!-- Expense Card -->
                    <div class="bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-red-600 font-bold uppercase tracking-wide">Pengeluaran (Bulan Ini)</div>
                        <div class="mt-2 text-2xl font-extrabold text-red-800">Rp {{ number_format($rukemSummary['expense'], 0, ',', '.') }}</div>
                    </div>
                    <!-- Balance Card (Cumulative) -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-5 shadow-sm">
                        <div class="text-xs text-purple-600 font-bold uppercase tracking-wide">Saldo Dana Rukem</div>
                        <div class="mt-2 text-2xl font-extrabold text-purple-800">Rp {{ number_format($rukemBalance, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Charts Section: MUSHOLA -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2 gap-2">
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded">[ MUSHOLA ]</span>
                    <span>Statistik Keuangan Mushola</span>
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Mushola Trend Chart -->
                    <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-600 font-semibold mb-4 text-sm">Tren Keuangan (6 Bulan)</h4>
                        <div id="musholaTrendChart"></div>
                    </div>
                    <!-- Mushola Category Chart -->
                    <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-600 font-semibold mb-4 text-sm">Pengeluaran per Kategori
                            ({{ $periodLabel }})</h4>
                        @if(count($musholaCategory['values']) > 0)
                            <div id="musholaCategoryChart"></div>
                        @else
                            <div class="flex flex-col items-center justify-center h-64 text-gray-400">
                                <span class="text-sm font-medium">Belum ada pengeluaran bulan ini.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Charts Section: RUKEM -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2 gap-2">
                    <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded">[ RUKEM ]</span>
                    <span>Statistik Keuangan Rukem</span>
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Rukem Trend Chart -->
                    <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-600 font-semibold mb-4 text-sm">Tren Keuangan (6 Bulan)</h4>
                        <div id="rukemTrendChart"></div>
                    </div>
                    <!-- Rukem Category Chart -->
                    <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-600 font-semibold mb-4 text-sm">Pengeluaran per Kategori
                            ({{ $periodLabel }})</h4>
                        @if(count($rukemCategory['values']) > 0)
                            <div id="rukemCategoryChart"></div>
                        @else
                            <div class="flex flex-col items-center justify-center h-64 text-gray-400">
                                <span class="text-sm font-medium">Belum ada pengeluaran bulan ini.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Accounts Table -->
            <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-gray-800 font-bold flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                            </path>
                        </svg>
                        Saldo Kas
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 font-semibold">
                            <tr>
                                <th class="py-3 px-4 text-left rounded-l-lg">Nama Kas</th>
                                <th class="py-3 px-4 text-left">Tipe</th>
                                <th class="py-3 px-4 text-right rounded-r-lg">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($accounts as $account)
                                <tr class="hover:bg-gray-50 transition items-center">
                                    <td class="py-3 px-4 font-medium text-gray-800">{{ $account->name }}</td>
                                    <td class="py-3 px-4">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full {{ $account->type === 'general' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                            {{ ucfirst($account->type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right font-mono font-bold text-gray-800">
                                        Rp {{ number_format($balances[$account->id] ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-gray-500">Belum ada akun kas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ApexCharts & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- SHARED OPTIONS ---
            function getTrendOptions(seriesData, labels, primaryColor = '#10B981') {
                return {
                    series: [{
                        name: 'Pemasukan',
                        data: seriesData.income
                    }, {
                        name: 'Pengeluaran',
                        data: seriesData.expense
                    }],
                    chart: {
                        type: 'area',
                        height: 320,
                        toolbar: { show: false },
                        fontFamily: 'Figtree, sans-serif',
                        zoom: { enabled: false }
                    },
                    colors: [primaryColor, '#EF4444'],
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    fill: {
                        type: 'gradient',
                        gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 100] }
                    },
                    xaxis: {
                        categories: labels,
                        labels: { style: { colors: '#9CA3AF', fontSize: '11px' } }
                    },
                    yaxis: {
                        labels: {
                            style: { colors: '#9CA3AF', fontSize: '11px' },
                            formatter: function (val) {
                                if (val >= 1000000) return (val / 1000000).toFixed(1) + 'jt';
                                if (val >= 1000) return (val / 1000).toFixed(0) + 'rb';
                                return val;
                            }
                        }
                    },
                    grid: { borderColor: '#F3F4F6', strokeDashArray: 4 },
                    legend: { position: 'top', horizontalAlign: 'right' },
                    tooltip: {
                        y: { formatter: (val) => "Rp " + new Intl.NumberFormat('id-ID').format(val) }
                    }
                };
            }

            function getDonutOptions(series, labels) {
                return {
                    series: series,
                    labels: labels,
                    chart: { type: 'donut', height: 320, fontFamily: 'Figtree, sans-serif' },
                    colors: ['#3B82F6', '#EF4444', '#F59E0B', '#10B981', '#8B5CF6', '#EC4899', '#6366F1'],
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '65%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        formatter: function (w) {
                                            var total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            // Format to K/M if too large
                                            if (total >= 1000000) return (total / 1000000).toFixed(1) + ' Jt';
                                            return new Intl.NumberFormat('id-ID').format(total);
                                        }
                                    }
                                }
                            }
                        }
                    },
                    dataLabels: { enabled: false },
                    legend: { position: 'bottom' },
                    stroke: { show: false },
                    tooltip: {
                        y: { formatter: (val) => "Rp " + new Intl.NumberFormat('id-ID').format(val) }
                    }
                };
            }

            // --- MUSHOLA CHARTS ---
            var musholaTrend = new ApexCharts(
                document.querySelector("#musholaTrendChart"),
                getTrendOptions(
                    { income: @json($musholaTrend['income']), expense: @json($musholaTrend['expense']) },
                    @json($musholaTrend['labels']),
                    '#10B981' // Green theme for Mushola
                )
            );
            musholaTrend.render();

            @if(count($musholaCategory['values']) > 0)
                var musholaCat = new ApexCharts(
                    document.querySelector("#musholaCategoryChart"),
                    getDonutOptions(@json($musholaCategory['values']), @json($musholaCategory['labels']))
                );
                musholaCat.render();
            @endif

            // --- RUKEM CHARTS ---
            var rukemTrend = new ApexCharts(
                document.querySelector("#rukemTrendChart"),
                getTrendOptions(
                    { income: @json($rukemTrend['income']), expense: @json($rukemTrend['expense']) },
                    @json($rukemTrend['labels']),
                    '#8B5CF6' // Purple theme for Rukem
                )
            );
            rukemTrend.render();

            @if(count($rukemCategory['values']) > 0)
                var rukemCat = new ApexCharts(
                    document.querySelector("#rukemCategoryChart"),
                    getDonutOptions(@json($rukemCategory['values']), @json($rukemCategory['labels']))
                );
                rukemCat.render();
            @endif

        });
    </script>
</x-app-layout>