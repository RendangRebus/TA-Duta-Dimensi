@extends('layouts.app')

@section('title', 'Part List Inventory Form - WMS')

@section('content')
<div class="pb-12 space-y-6">

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight uppercase">INVENTORY CONTROL</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Part List Inventory Form - Laporan fisik rak material</p>
        </div>
    </div>

    {{-- ==========================================
         FILTER & EXPORT SECTION
         ========================================== --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6 flex flex-col md:flex-row justify-between items-end gap-6">
        
        {{-- Filter Form --}}
        <form method="GET" action="{{ route('part-list-inventory.index') }}" class="flex items-end gap-3 w-full md:w-auto">
            <div>
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wide">Choose R/N (Rack Number)</label>
                <select name="rack_no" class="w-48 px-4 py-2.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="ALL">All Racks</option>
                    @for($i = 1; $i <= 35; $i++)
                        @php $rack = 'RN' . str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                        <option value="{{ $rack }}" {{ request('rack_no') == $rack ? 'selected' : '' }}>{{ $rack }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="px-6 py-2.5 h-[42px] bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow transition flex items-center justify-center gap-2">
                <i class="fas fa-search"></i> Filter
            </button>
        </form>

        {{-- Export Buttons --}}
        <div class="flex gap-2 w-full md:w-auto justify-end">
            {{-- Print --}}
            <button onclick="window.print()" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-bold rounded-lg shadow-sm transition flex items-center gap-2">
                <i class="fas fa-print"></i> Print
            </button>
            {{-- Excel --}}
            <a href="{{ route('part-list-inventory.export.excel', request()->query()) }}" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-lg shadow-sm transition flex items-center gap-2">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            {{-- PDF --}}
            <a href="{{ route('part-list-inventory.export.pdf', request()->query()) }}" class="px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white text-sm font-bold rounded-lg shadow-sm transition flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    {{-- ==========================================
         TABEL LAPORAN (Read-Only)
         ========================================== --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-blue-50 dark:bg-gray-700 border-b border-blue-100 dark:border-gray-600 text-blue-900 dark:text-gray-200">
                        <th class="py-3 px-4 font-black uppercase text-xs">S/N</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">P/N</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Material Name</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Dimension</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-center">Qty</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-center">R/N</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($inventories as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="py-3 px-4 font-mono text-xs font-semibold text-gray-600 dark:text-gray-400">{{ $item->serial_number }}</td>
                        <td class="py-3 px-4 font-mono text-xs font-bold text-blue-600 dark:text-blue-400">{{ $item->p_n ?? '-' }}</td>
                        <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">{{ $item->material_name }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-gray-700 dark:text-gray-300 font-bold">
                            @if($item->dimension_type === 'THK')
                                {{ number_format($item->thickness, 2) }} x {{ number_format($item->width, 2) }} x {{ number_format($item->length, 2) }}
                            @elseif($item->dimension_type === 'Ø')
                                Ø {{ number_format($item->diameter, 2) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-bold text-gray-900 dark:text-white">{{ $item->qty }}</td>
                        <td class="py-3 px-4 text-center font-bold text-gray-700 dark:text-gray-300">{{ $item->rack_no }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <i class="fas fa-boxes text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Rak material kosong atau tidak ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Custom Pagination (33 Entries) --}}
        <div class="mt-6">
            {{ $inventories->links() }}
        </div>
    </div>
</div>

<style>
/* Styling khusus untuk format Print Kertas */
@media print {
    body * { visibility: hidden; }
    .pb-12, .pb-12 * { visibility: visible; }
    .pb-12 { position: absolute; left: 0; top: 0; width: 100%; }
    .bg-white { box-shadow: none !important; border: none !important; }
    form, .flex.gap-2.w-full { display: none !important; } /* Sembunyikan form & tombol print saat dicetak */
}
</style>
@endsection