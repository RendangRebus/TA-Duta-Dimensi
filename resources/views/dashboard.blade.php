@extends('layouts.app')

@section('title', 'Dashboard - WMS')

@section('content')
<div class="space-y-8">

    {{-- Header & Breadcrumb --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white uppercase tracking-tight">Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm font-medium">Home / Welcome! warehouse</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Stock Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 border-l-4 border-l-blue-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider">Stock Card</p>
                    <p class="text-3xl font-black text-gray-900 dark:text-white mt-2">{{ number_format($kpi['stock_card']) }}</p>
                </div>
                <div class="p-3 bg-blue-50 dark:bg-blue-900/30 rounded-full text-blue-500">
                    <x-heroicon-s-squares-2x2 class="w-8 h-8" />
                </div>
            </div>
        </div>

        {{-- Incoming Transaction --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 border-l-4 border-l-green-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider">Incoming Transaction</p>
                    <p class="text-3xl font-black text-gray-900 dark:text-white mt-2">{{ number_format($kpi['incoming']) }}</p>
                </div>
                <div class="p-3 bg-green-50 dark:bg-green-900/30 rounded-full text-green-500">
                    <x-heroicon-s-arrow-down-tray class="w-8 h-8" />
                </div>
            </div>
        </div>

        {{-- MTF Transaction --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 border-l-4 border-l-purple-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider">MTF Transaction</p>
                    <p class="text-3xl font-black text-gray-900 dark:text-white mt-2">{{ number_format($kpi['mtf']) }}</p>
                </div>
                <div class="p-3 bg-purple-50 dark:bg-purple-900/30 rounded-full text-purple-500">
                    <x-heroicon-s-arrow-up-tray class="w-8 h-8" />
                </div>
            </div>
        </div>

        {{-- Transaction Cancel --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 border-l-4 border-l-red-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider">Transaction Cancel</p>
                    <p class="text-3xl font-black text-gray-900 dark:text-white mt-2">{{ number_format($kpi['cancel']) }}</p>
                </div>
                <div class="p-3 bg-red-50 dark:bg-red-900/30 rounded-full text-red-500">
                    <x-heroicon-s-x-circle class="w-8 h-8" />
                </div>
            </div>
        </div>
    </div>

    {{-- Middle Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Company Profile Panel --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 lg:col-span-1 flex flex-col justify-center relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 text-blue-500 opacity-5 pointer-events-none">
                <x-heroicon-s-building-office-2 class="w-48 h-48" />
            </div>
            <div class="relative z-10">
                <h2 class="text-2xl font-black text-[#1e3a8a] dark:text-blue-400 tracking-tight mb-1">PT DUTA DIMENSI</h2>
                <p class="text-sm font-bold text-gray-500 mb-6 uppercase tracking-widest">Precision Solution</p>
                
                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-300">
                    <div class="flex items-start gap-3">
                        <x-heroicon-s-map-pin class="w-5 h-5 text-blue-500 shrink-0" />
                        <p>Executive Industrial Park A3 12A,<br>Batam - Indonesia</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-heroicon-s-phone class="w-5 h-5 text-blue-500 shrink-0" />
                        <p>+62 778 748-3414</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-heroicon-s-envelope class="w-5 h-5 text-blue-500 shrink-0" />
                        <p>sales@dutadimensi.id</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-heroicon-s-globe-alt class="w-5 h-5 text-blue-500 shrink-0" />
                        <a href="https://www.dutadimensi.id" target="_blank" class="hover:text-blue-500 font-medium">www.dutadimensi.id</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Material Trend Chart --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 lg:col-span-2">
            <h2 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wide mb-4">Grafik Transaksi Material</h2>
            <div class="h-64">
                <canvas id="lineChart"></canvas>
            </div>
        </div>
    </div>

    {{-- TRANSAKSI MATERIAL TABLE --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
            <h2 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wide">Transaksi Material Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-blue-50 dark:bg-gray-700 border-b border-blue-100 dark:border-gray-600 text-blue-900 dark:text-gray-200">
                        <th class="py-3 px-4 font-black uppercase text-[10px]">Po/Pe Number</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px]">Description</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px]">Material Name</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px] text-center">Qty</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px] text-center">L</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px] text-center">W</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px] text-center">Thk</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px] text-center">Ø</th>
                        <th class="py-3 px-4 font-black uppercase text-[10px]">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="py-3 px-4 font-semibold text-gray-900 dark:text-white">{{ $transaction->po_number }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-gray-400 text-xs">{{ $transaction->description }}</td>
                        <td class="py-3 px-4 font-bold text-gray-800 dark:text-gray-200">{{ $transaction->material_name }}</td>
                        <td class="py-3 px-4 text-center font-bold {{ str_contains(strtolower($transaction->description), 'incoming') ? 'text-green-600' : 'text-purple-600' }}">
                            {{ $transaction->qty }}
                        </td>
                        <td class="py-3 px-4 text-center text-gray-500 font-mono text-xs">{{ $transaction->l }}</td>
                        <td class="py-3 px-4 text-center text-gray-500 font-mono text-xs">{{ $transaction->w }}</td>
                        <td class="py-3 px-4 text-center text-gray-500 font-mono text-xs">{{ $transaction->thk }}</td>
                        <td class="py-3 px-4 text-center text-gray-500 font-mono text-xs">{{ $transaction->diameter }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-gray-400 text-xs">
                            {{ $transaction->date }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-gray-500">
                            <p class="font-medium">Belum ada rekaman transaksi material di dalam database.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isDark    = () => document.documentElement.classList.contains('dark');
        const tickColor = () => isDark() ? '#9ca3af' : '#6b7280';
        const gridColor = () => isDark() ? 'rgba(75,85,99,0.2)' : 'rgba(0,0,0,0.1)';

        const sharedScales = {
            y: { beginAtZero: true, ticks: { color: tickColor() }, grid: { color: gridColor() } },
            x: { ticks: { color: tickColor() }, grid: { color: gridColor() } }
        };

        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Incoming (Masuk)',
                        data: @json($chartIncomingData),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'MTF (Keluar)',
                        data: @json($chartMtfData),
                        borderColor: '#8b5cf6',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        tension: 0.4,
                        borderDash: [5, 5]
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top', labels: { color: tickColor() } } },
                scales: sharedScales
            }
        });
    });
</script>
@endpush
@endsection