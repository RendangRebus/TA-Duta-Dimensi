@extends('layouts.app')
@section('title', 'Incoming Material - WMS')

@section('content')
<div class="space-y-5" x-data="incomingMaterial()">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-1">
                <span>Warehouse</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gray-900 dark:text-white font-medium">Incoming Material</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Incoming Material</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm">Manage incoming material workflow</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export
            </button>
            
            {{-- Tombol Tambah Hanya Untuk Admin --}}
            @if(auth()->user()?->role === 'admin')
            <button onclick="openAddMaterialModal()"
                class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg flex items-center space-x-2 transition">
                <x-heroicon-s-plus class="w-5 h-5" />
                <span>Tambah Material</span>
            </button>
            @endif
        </div>
    </div>

    {{-- Form Input Hanya Untuk Admin --}}
    @if(auth()->user()?->role === 'admin')
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center gap-3 bg-white dark:bg-gray-800">
            <div class="w-8 h-8 bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-md flex items-center justify-center font-bold text-lg">
                +
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-900 dark:text-white">Add New Material</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Isi form di bawah untuk menambahkan material baru</p>
            </div>
        </div>

        <form action="{{ route('incoming-material.store') ?? '#' }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-5">

                <div class="space-y-1.5" @click.away="materialSearchOpen = false">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">
                        NAMA MATERIAL <span class="text-red-500">*</span>
                    </label>
                    <input type="hidden" name="material_id" :value="materialSelectedId">
                    <div class="relative">
                        <button type="button" @click="materialSearchOpen = !materialSearchOpen"
                            class="w-full px-3.5 py-2.5 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                            <span x-text="materialSelectedText" :class="materialSelectedText === 'Pilih Material' ? 'text-gray-400' : ''"></span>
                        </button>
                        <div x-show="materialSearchOpen" x-transition
                            class="absolute z-50 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg shadow-lg">
                            <input type="text" x-model="materialSearch" placeholder="Cari material..."
                                class="w-full px-3 py-2 border-b border-gray-200 dark:border-gray-700 focus:outline-none rounded-t-lg">
                            <div class="max-h-60 overflow-y-auto">
                                <template x-for="item in filteredMaterials" :key="item.id">
                                    <div @click="selectMaterial(item.id, item.material_name)"
                                        class="px-3 py-2 cursor-pointer hover:bg-blue-50 text-sm text-gray-700" x-text="item.material_name">
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">TANGGAL <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">PO NUMBER <span class="text-red-500">*</span></label>
                    <input type="text" name="po_number" x-model="poNumber" list="po_history_list" placeholder="e.g. PO-2024-001" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    
                    <datalist id="po_history_list">
                        <template x-for="po in supplierPoHistory">
                            <option :value="po"></option>
                        </template>
                    </datalist>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">NAMA SUPPLIER <span class="text-red-500">*</span></label>
                    <select name="supplier_id" x-model="selectedSupplierId" @change="handleSupplierChange" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers ?? [] as $s)
                            <option value="{{ $s->id }}">{{ $s->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">PRECISION/OIL AND GAS <span class="text-red-500">*</span></label>
                    <select name="precision_oil_gas" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih</option>
                        <option value="precision">Precision</option>
                        <option value="oil_gas">Oil & Gas</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">DIMENSI</label>
                    <select name="dimensi_type" x-model="addDimType"
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Dimensi</option>
                        <option value="diameter">Ø (Diameter)</option>
                        <option value="thickness">THK (Thickness)</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">QTY <span class="text-red-500">*</span></label>
                    <input type="number" name="qty" placeholder="0" min="1" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">UNIT <span class="text-red-500">*</span></label>
                    <select name="unit" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Satuan</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Each">Each</option>
                        <option value="Box">Box</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">RACK NO <span class="text-red-500">*</span></label>
                    <select name="rack_no" required
                        class="w-full px-3.5 py-2.5 text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Rack</option>
                        @for($i = 1; $i <= 35; $i++)
                            <option value="RN{{ str_pad($i,2,'0',STR_PAD_LEFT) }}">RN{{ str_pad($i,2,'0',STR_PAD_LEFT) }}</option>
                        @endfor
                    </select>
                </div>

                <template x-if="addDimType === 'diameter'">
                    <div class="col-span-1 md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-5">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">DIAMETER</label>
                            <input type="text" name="diameter" readonly :value="currentMaterial ? currentMaterial.diameter : ''"
                                class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-500 cursor-not-allowed focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">LENGTH</label>
                            <input type="text" name="diameter_length" placeholder="Masukkan Length"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">UNIT OF MEASURE</label>
                            <input type="text" name="diameter_uom" readonly :value="currentMaterial ? currentMaterial.satuan_ukur : ''"
                                class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-500 cursor-not-allowed focus:outline-none">
                        </div>
                    </div>
                </template>

                <template x-if="addDimType === 'thickness'">
                    <div class="col-span-1 md:col-span-3 grid grid-cols-1 md:grid-cols-4 gap-x-6 gap-y-5">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">THICKNESS</label>
                            <input type="text" name="thickness" readonly :value="currentMaterial ? currentMaterial.thk : ''"
                                class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-500 cursor-not-allowed focus:outline-none">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">WIDTH</label>
                            <input type="text" name="width" placeholder="Masukkan Width"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">LENGTH</label>
                            <input type="text" name="thickness_length" placeholder="Masukkan Length"
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-300 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wide">UNIT OF MEASURE</label>
                            <input type="text" name="thickness_uom" readonly :value="currentMaterial ? currentMaterial.satuan_ukur : ''"
                                class="w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-500 cursor-not-allowed focus:outline-none">
                        </div>
                    </div>
                </template>
            </div>

            <div class="border-t border-gray-100 dark:border-gray-700 mt-8 pt-5 flex items-center justify-between">
                <p class="text-[11px] text-gray-400 font-medium"><span class="text-red-500">*</span> Wajib diisi</p>
                <div class="flex gap-3">
                    <button type="reset" @click="addDimType = ''; materialSelectedId = ''; materialSelectedText = 'Pilih Material'; currentMaterial = null; selectedSupplierId = ''; poNumber = ''; supplierPoHistory = [];"
                        class="px-6 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Reset
                    </button>
                    <button type="submit"
                        class="px-6 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Daftar Material</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Semua material yang telah diinput</p>
            </div>
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                </svg>
                <input type="text" placeholder="Cari material..."
                    class="pl-9 pr-4 py-2 text-sm bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition w-56">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">S/N</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nama Material</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nomor PO</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Dimensi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Qty</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Rack No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Supplier</th>
                        
                        {{-- Kolom Aksi Hanya Untuk Admin --}}
                        @if(auth()->user()?->role === 'admin')
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($incomings ?? [] as $index => $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="px-5 py-3.5 text-gray-400 text-xs">{{ $incomings->firstItem() + $index }}</td>
                        <td class="px-5 py-3.5 text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-M-Y') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="font-mono text-xs bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-2 py-1 rounded">
                                {{ $item->serial_number }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">
                            {{ $item->material->material_name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-600 dark:text-gray-400">{{ $item->po_number }}</td>
                        <td class="px-5 py-3.5 font-mono text-xs text-gray-600 dark:text-gray-400">
                            @if($item->dimensi_type === 'diameter')
                                Ø {{ $item->diameter ?? 0 }} x {{ $item->diameter_length ?? 0 }} {{ $item->diameter_uom }}
                            @elseif($item->dimensi_type === 'thickness')
                                {{ $item->thickness ?? 0 }} x {{ $item->width ?? 0 }} x {{ $item->thickness_length ?? 0 }} {{ $item->thickness_uom }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-gray-900 dark:text-white">{{ $item->qty }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400">
                                {{ $item->rack_no }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-600 dark:text-gray-400">{{ $item->supplier->supplier_name ?? '-' }}</td>
                        
                        {{-- Tombol Edit/Delete Hanya Untuk Admin --}}
                        @if(auth()->user()?->role === 'admin')
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-center gap-1">
                                <button @click="openEdit({
                                        'id': {{ $item->id }}, 
                                        'tanggal': '{{ $item->tanggal }}',
                                        'serial_number': '{{ $item->serial_number }}',
                                        'material_id': '{{ $item->material_id }}',
                                        'po_number': '{{ $item->po_number }}',
                                        'precision_oil_gas': '{{ $item->precision_oil_gas }}',
                                        'dimensi_type': '{{ $item->dimensi_type }}',
                                        'qty': {{ $item->qty }},
                                        'unit': '{{ $item->unit }}',
                                        'rack_no': '{{ $item->rack_no }}',
                                        'supplier_id': '{{ $item->supplier_id }}',
                                        'price': '{{ $item->price }}',
                                        'diameter': '{{ $item->diameter }}',
                                        'diameter_length': '{{ $item->diameter_length }}',
                                        'diameter_uom': '{{ $item->diameter_uom }}',
                                        'thickness': '{{ $item->thickness }}',
                                        'width': '{{ $item->width }}',
                                        'thickness_length': '{{ $item->thickness_length }}',
                                        'thickness_uom': '{{ $item->thickness_uom }}'
                                    })" title="Edit"
                                    class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-900/30 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                
                                <button @click="openDelete({'id': {{ $item->id }}, 'serial_number': '{{ $item->serial_number }}', 'po_number': '{{ $item->po_number }}', 'qty': {{ $item->qty }}, 'rack_no': '{{ $item->rack_no }}', 'material': {'material_name': '{{ $item->material->material_name ?? '' }}'} })" title="Hapus"
                                    class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            Belum ada data Incoming Material.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                @if(isset($incomings) && $incomings->total())
                    Menampilkan <span class="font-medium text-gray-900 dark:text-white">{{ $incomings->firstItem() }}–{{ $incomings->lastItem() }}</span>
                    dari <span class="font-medium text-gray-900 dark:text-white">{{ $incomings->total() }}</span> data
                @else
                    Tidak ada data
                @endif
            </p>
            @if(isset($incomings))
                {{ $incomings->links() }}
            @endif
        </div>
    </div>

    {{-- Modal Edit Hanya Untuk Admin --}}
    @if(auth()->user()?->role === 'admin')
    <div x-show="openModal" x-cloak x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div @click.away="openModal = false"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Edit Material</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Ubah data material yang sudah ada</p>
                    </div>
                </div>
                <button @click="openModal = false"
                    class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form :action="'/incoming-material/' + editTarget.id" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" :value="editTarget.tanggal"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">S/N</label>
                        <input type="text" :value="editTarget.serial_number" readonly
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-400 cursor-not-allowed">
                        <p class="text-[10px] text-gray-400">S/N tidak dapat diubah</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nama Material <span class="text-red-500">*</span></label>
                        <select name="material_id" x-model="editTarget.material_id"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                            <option value="">Pilih Material</option>
                            @foreach($materials ?? [] as $m)
                                <option value="{{ $m->id }}">{{ $m->material_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nomor PO <span class="text-red-500">*</span></label>
                        <input type="text" name="po_number" :value="editTarget.po_number" placeholder="PO-2024-001"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Precision/Oil And Gas <span class="text-red-500">*</span></label>
                        <select name="precision_oil_gas"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                            <option value="">Pilih</option>
                            <option value="precision" :selected="editTarget.precision_oil_gas === 'precision'">Precision</option>
                            <option value="oil_gas" :selected="editTarget.precision_oil_gas === 'oil_gas'">Oil & Gas</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Dimensi</label>
                        <select name="dimensi_type" x-model="editDimType"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition">
                            <option value="">Pilih Dimensi</option>
                            <option value="diameter">Ø (Diameter)</option>
                            <option value="thickness">THK (Thickness)</option>
                        </select>
                    </div>

                    <template x-if="editDimType === 'diameter'">
                        <div class="sm:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Diameter</label>
                                <input type="text" name="diameter" readonly 
                                    :value="materialsRaw.find(m => m.id == editTarget.material_id)?.diameter || ''"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-500 cursor-not-allowed focus:outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Length</label>
                                <input type="text" name="diameter_length" :value="editTarget.diameter_length" placeholder="Masukkan Length"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Unit Of Measure</label>
                                <input type="text" name="diameter_uom" readonly 
                                    :value="materialsRaw.find(m => m.id == editTarget.material_id)?.satuan_ukur || ''"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-500 cursor-not-allowed focus:outline-none">
                            </div>
                        </div>
                    </template>

                    <template x-if="editDimType === 'thickness'">
                        <div class="sm:col-span-2 grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Thickness</label>
                                <input type="text" name="thickness" readonly 
                                    :value="materialsRaw.find(m => m.id == editTarget.material_id)?.thk || ''"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-500 cursor-not-allowed focus:outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Width</label>
                                <input type="text" name="width" :value="editTarget.width" placeholder="Masukkan Width"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Length</label>
                                <input type="text" name="thickness_length" :value="editTarget.thickness_length" placeholder="Masukkan Length"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Unit Of Measure</label>
                                <input type="text" name="thickness_uom" readonly 
                                    :value="materialsRaw.find(m => m.id == editTarget.material_id)?.satuan_ukur || ''"
                                    class="w-full px-3 py-2.5 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-500 cursor-not-allowed focus:outline-none">
                            </div>
                        </div>
                    </template>

                    <div class="space-y-1.5" x-show="editDimType !== ''">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Price</label>
                        <input type="number" name="price" :value="editTarget.price" min="0" placeholder="0"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition">
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Qty <span class="text-red-500">*</span></label>
                        <input type="number" name="qty" :value="editTarget.qty" min="1"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Unit <span class="text-red-500">*</span></label>
                        <select name="unit"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                            <option value="">Satuan</option>
                            <option value="Pcs" :selected="editTarget.unit === 'Pcs'">Pcs</option>
                            <option value="Each" :selected="editTarget.unit === 'Each'">Each</option>
                            <option value="Box" :selected="editTarget.unit === 'Box'">Box</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Rack No <span class="text-red-500">*</span></label>
                        <select name="rack_no"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                            <option value="">Pilih Rack</option>
                            @for($i = 1; $i <= 25; $i++)
                                @php $rn = 'RN'.str_pad($i,2,'0',STR_PAD_LEFT); @endphp
                                <option value="{{ $rn }}" :selected="editTarget.rack_no === '{{ $rn }}'">{{ $rn }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nama Supplier <span class="text-red-500">*</span></label>
                        <select name="supplier_id"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-amber-500 outline-none transition" required>
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers ?? [] as $s)
                                <option :selected="editTarget.supplier_id == {{ $s->id }}" value="{{ $s->id }}">{{ $s->supplier_name }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex items-center justify-between mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-xs text-gray-400"><span class="text-red-500">*</span> Wajib diisi</p>
                    <div class="flex gap-3">
                        <button type="button" @click="openModal = false"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-lg transition shadow-sm">
                            Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Delete Hanya Untuk Admin --}}
    <div x-show="openDeleteModal" x-cloak x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div @click.away="openDeleteModal = false"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Incoming Material?</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Kamu akan menghapus:</p>
                <p class="text-sm font-semibold text-gray-900 dark:text-white mb-1" x-text="deleteTarget.material?.material_name ?? deleteTarget.po_number ?? '-'"></p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mb-6">Tindakan ini tidak dapat dibatalkan.</p>

                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 text-left mb-6 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">S/N</span>
                        <span class="font-mono font-medium text-gray-900 dark:text-white" x-text="deleteTarget.serial_number ?? '-'"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">Nomor PO</span>
                        <span class="font-medium text-gray-900 dark:text-white" x-text="deleteTarget.po_number ?? '-'"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">Qty</span>
                        <span class="font-medium text-gray-900 dark:text-white" x-text="deleteTarget.qty ?? '-'"></span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400">Rack No</span>
                        <span class="font-medium text-gray-900 dark:text-white" x-text="deleteTarget.rack_no ?? '-'"></span>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="openDeleteModal = false"
                        class="flex-1 px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Batal
                    </button>
                    <form :action="'/incoming-material/' + deleteTarget.id" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full px-5 py-2.5 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition shadow-sm">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
function incomingMaterial() {
    return {
        materialsRaw: {!! json_encode($materials ?? []) !!},
        suppliersRaw: {!! json_encode($suppliers ?? []) !!},
        currentMaterial: null,

        materialSearchOpen: false,
        materialSearch: '',
        materialSelectedId: '',
        materialSelectedText: 'Pilih Material',

        // Data khusus auto-fill PO
        selectedSupplierId: '',
        poNumber: '',
        supplierPoHistory: [],

        get filteredMaterials() {
            if (this.materialSearch.trim() === '') {
                return this.materialsRaw;
            }
            return this.materialsRaw.filter(m => {
                return (m.material_name || '').toLowerCase().includes(this.materialSearch.toLowerCase());
            });
        },

        selectMaterial(id, name) {
            this.materialSelectedId = id;
            this.materialSelectedText = name;
            this.materialSearchOpen = false;
            this.materialSearch = '';

            this.currentMaterial = this.materialsRaw.find(m => m.id == id);

            if (this.currentMaterial) {
                if (this.currentMaterial.dimensi === 'Diameter') {
                    this.addDimType = 'diameter';
                } else if (this.currentMaterial.dimensi === 'THK') {
                    this.addDimType = 'thickness';
                } else {
                    this.addDimType = '';
                }
            }
        },

        // Trigger otomatis saat dropdown Supplier dipilih
        handleSupplierChange() {
            if (!this.selectedSupplierId) {
                this.poNumber = '';
                this.supplierPoHistory = [];
                return;
            }
            let supplier = this.suppliersRaw.find(s => s.id == this.selectedSupplierId);
            if (supplier) {
                this.poNumber = supplier.supplier_code || ''; 
                this.supplierPoHistory = supplier.po_history || [];
            }
        },

        addDimType: '',
        openModal    : false,
        editTarget   : {},
        editDimType  : '',

        openEdit(row) {
            this.editTarget  = row;
            this.editDimType = row.dimensi_type ?? '';
            this.openModal   = true;
        },

        openDeleteModal : false,
        deleteTarget    : {},

        openDelete(row) {
            this.deleteTarget    = row;
            this.openDeleteModal = true;
        },
    }
}
</script>
@endpush

{{-- Sertakan Komponen Modal Input Material Baru (Hanya Jika Admin) --}}
@if(auth()->user()?->role === 'admin')
    @include('modals.input-materials-modal')
@endif

@push('scripts')
<script>
window.refreshMaterialDropdown = function(id, name) {
    const el = document.querySelector('[x-data]');
    
    if (!el) return;

    const data = Alpine.$data(el);

    if (data.materialsRaw) {
        data.materialsRaw.push({
            id: id,
            material_name: name,
            dimensi: 'Dimensi',
            thk: 0,
            diameter: 0,
            satuan_ukur: 'mm'
        });
    }

    if (typeof data.selectMaterial === 'function') {
        data.selectMaterial(id, name);
    }
};
</script>
@endpush

@endsection