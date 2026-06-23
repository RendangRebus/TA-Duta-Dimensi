@extends('layouts.app')

@section('title', 'Incoming Form Report - WMS')

@section('content')
<div class="pb-12 space-y-6">

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight uppercase">Incoming Form Report</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Laporan rekapitulasi penerimaan material berdasarkan tanggal</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6">
        <form method="GET" action="{{ route('incoming-form.index') }}" class="flex flex-col md:flex-row items-end gap-4">
            
            <div class="w-full md:w-1/3">
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="w-full md:w-1/3">
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" required class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="w-full md:w-1/3 flex gap-2">
                <button type="submit" class="flex-1 px-6 py-2.5 h-[42px] bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow transition flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('incoming-form.index') }}" class="px-6 py-2.5 h-[42px] bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-bold rounded-lg shadow transition flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-black text-gray-900 dark:text-white">Hasil Cetak Laporan</h2>
            
            <div class="flex gap-2">
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-blue-50 dark:bg-gray-700 border-b border-blue-100 dark:border-gray-600 text-blue-900 dark:text-gray-200">
                        <th class="py-3 px-4 font-black uppercase text-xs">No</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Tanggal</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Material Name</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">PO Number</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Dimensi</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-center">Qty</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-center">P/N</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Supply Name</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Input Name</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($incomings as $index => $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="py-3 px-4 text-gray-500 font-medium">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">{{ $item->material->material_name ?? '-' }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-gray-400">{{ $item->po_number }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-blue-600 dark:text-blue-400 font-bold">
                            @if($item->dimensi_type === 'thickness')
                                {{ $item->thickness }}x{{ $item->width }}x{{ $item->thickness_length }}
                            @elseif($item->dimensi_type === 'diameter')
                                Ø{{ $item->diameter }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-bold text-gray-900 dark:text-white">{{ $item->qty }} {{ $item->unit }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($item->rack_no)
                                <span class="px-3 py-1 bg-orange-100 text-orange-600 font-bold rounded text-xs border border-orange-200">
                                    {{ $item->rack_no }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-4 text-gray-700 dark:text-gray-300 font-medium">{{ $item->supplier->supplier_name ?? '-' }}</td>
                        <td class="py-3 px-4 text-gray-700 dark:text-gray-300 font-medium">{{ $item->user->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center">
                            <i class="fas fa-file-alt text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Tidak ada data laporan material masuk pada tanggal tersebut.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection