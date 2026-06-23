@extends('layouts.app')

@section('title', 'Process Material - WMS')

@section('content')
<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white uppercase tracking-tight">Process Material</h1>
        </div>
    </div>

    <!-- Filter Section (Input Date & Custom Rack Dropdown) -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
        <form action="{{ route('process-material') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            
            <!-- Input Date -->
            <div class="w-full md:w-1/3">
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Incoming Date</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar-alt text-gray-400"></i>
                    </div>
                    <input type="date" name="date" value="{{ request('date') }}" required class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>

            <!-- CUSTOM DROPDOWN RACK NO (ALPINE.JS ACCORDION) -->
            <div class="w-full md:w-1/3">
                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Rack No</label>
                
                <div x-data="{
                        open: false,
                        selectedRack: '{{ request('rack_no') }}',
                        expandedGroup: null,
                        selectRack(rack) {
                            this.selectedRack = rack;
                            this.open = false;
                        }
                    }" 
                    class="relative w-full"
                    @click.away="open = false">
                    
                    <!-- Hidden Input untuk dikirim ke Form GET -->
                    <input type="hidden" name="rack_no" :value="selectedRack" required>

                    <!-- Tombol Pemicu Dropdown -->
                    <button type="button" @click="open = !open" class="w-full pl-10 pr-4 py-2.5 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none transition flex items-center justify-between">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-box text-gray-400"></i>
                        </div>
                        <span x-text="selectedRack ? selectedRack : '-- Pilih Rak --'" :class="selectedRack ? 'font-semibold' : 'text-gray-500'"></span>
                        <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Panel Dropdown Menu -->
                    <div x-show="open" 
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute z-50 w-full mt-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden" 
                        style="display: none;">
                        
                        <div class="max-h-72 overflow-y-auto">
                            @php
                                $groups = [
                                    'RN 01 - 10' => [1, 10],
                                    'RN 11 - 20' => [11, 20],
                                    'RN 21 - 30' => [21, 30],
                                    'RN 31 - 35' => [31, 35],
                                ];
                            @endphp

                            @foreach($groups as $label => $range)
                            <div class="border-b border-gray-100 dark:border-gray-700 last:border-none">
                                <!-- Tombol Group (Menu Utama) -->
                                <button type="button" 
                                        @click="expandedGroup = expandedGroup === '{{ $label }}' ? null : '{{ $label }}'" 
                                        class="w-full px-4 py-3 text-left text-sm font-bold bg-gray-50 dark:bg-gray-700/50 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition flex items-center justify-between">
                                    {{ $label }}
                                    <i class="fas fa-chevron-down text-[10px] text-gray-400 transition-transform duration-200" :class="expandedGroup === '{{ $label }}' ? 'rotate-180' : ''"></i>
                                </button>

                                <!-- List Item (Sub-Menu) -->
                                <div x-show="expandedGroup === '{{ $label }}'" 
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 -translate-y-2"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="bg-white dark:bg-gray-800 py-1" style="display: none;">
                                    
                                    @for($i = $range[0]; $i <= $range[1]; $i++)
                                        @php $rn = 'RN' . str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                                        <button type="button" 
                                                @click="selectRack('{{ $rn }}')" 
                                                class="w-full px-8 py-2.5 text-left text-sm text-gray-600 dark:text-gray-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 hover:text-blue-600 dark:hover:text-blue-400 transition flex items-center justify-between"
                                                :class="selectedRack === '{{ $rn }}' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 font-bold' : ''">
                                            {{ $rn }}
                                            <i x-show="selectedRack === '{{ $rn }}'" class="fas fa-check text-blue-600 text-xs"></i>
                                        </button>
                                    @endfor

                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-2 w-full md:w-auto">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white hover:bg-blue-700 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-md">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="{{ route('process-material') }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 rounded-lg text-sm font-bold transition flex items-center justify-center border border-gray-200 dark:border-gray-600">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Kondisi Tabel Berdasarkan Pencarian -->
    @if(!$isSearched)
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-dashed border-gray-300 dark:border-gray-700 p-16 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-500 mb-4">
                <i class="fas fa-search text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Silakan Lakukan Pencarian</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">Masukkan Date dan Pilih Rak di atas untuk menampilkan data material.</p>
        </div>
    @elseif($materials->isEmpty())
        <div class="bg-red-50 dark:bg-red-900/10 rounded-xl border border-dashed border-red-300 dark:border-red-800 p-16 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 text-red-500 mb-4">
                <i class="fas fa-box-open text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Data Tidak Ditemukan</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">Tidak ada material di rak dan tanggal tersebut.</p>
        </div>
    @else
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase tracking-wider text-[11px] border-b border-gray-200 dark:border-gray-600">
                        <tr>
                            <th class="px-4 py-4 font-bold text-center">No</th>
                            <th class="px-4 py-4 font-bold">Date</th>
                            <th class="px-4 py-4 font-bold">P/N</th>
                            <th class="px-4 py-4 font-bold">Material Name</th>
                            <th class="px-4 py-4 font-bold text-center">Dimension</th>
                            <th class="px-4 py-4 font-bold text-center">QTY</th>
                            <th class="px-4 py-4 font-bold text-center">R/N</th>
                            
                            {{-- Kolom Action Hanya untuk Admin --}}
                            @if(auth()->user()?->role === 'admin')
                            <th class="px-4 py-4 font-bold text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($materials as $index => $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition text-gray-800 dark:text-gray-200">
                            <td class="px-4 py-3.5 text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5">{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-3.5 font-mono font-bold text-blue-600 dark:text-blue-400">{{ $item->po_number ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-bold">{{ $item->material->material_name ?? 'Unknown Material' }}</td>
                            <td class="px-4 py-3.5 text-center font-mono text-xs">
                                @if($item->dimensi_type === 'diameter' || $item->diameter > 0)
                                    Ø{{ $item->diameter }} X {{ $item->diameter_length }}
                                @else
                                    {{ $item->thickness }} X {{ $item->width }} X {{ $item->thickness_length }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center font-bold text-red-600">{{ $item->qty }}</td>
                            
                            <!-- WARNA RAK ORANGE -->
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 uppercase tracking-wide">
                                    {{ $item->rack_no ?? '-' }}
                                </span>
                            </td>

                            {{-- Tombol Split Material Hanya untuk Admin --}}
                            @if(auth()->user()?->role === 'admin')
                            <td class="px-4 py-3.5 text-center">
                                <a href="{{ route('split-material', ['id' => $item->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs font-bold transition shadow-sm">
                                    <i class="fas fa-cut"></i> Split Material
                                </a>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection