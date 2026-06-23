@extends('layouts.app')

@section('title', 'Stock Card - WMS')

@section('content')
<div x-data="stockCard()" class="pb-12 space-y-6">

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Stock Card</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Pilih material dari daftar di bawah untuk melihat riwayat kartu stoknya.</p>
        
        <form method="GET" action="{{ route('stock-card') }}" class="flex flex-col md:flex-row items-end gap-4">
            
            <div class="w-full md:w-1/2">
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">NAMA MATERIAL <span class="text-red-500">*</span></label>
                
                <div x-data="searchableSelect({
                        options: [
                            @foreach($masterMaterials as $master)
                                { id: '{{ $master->id }}', name: '{{ addslashes($master->material_name) }}' },
                            @endforeach
                        ],
                        selectedId: '{{ request('material_id') }}'
                    })" 
                    class="relative w-full" 
                    @click.away="open = false">
                    
                    <input type="hidden" name="material_id" :value="selectedId">

                    <button type="button" @click="open = !open" 
                            class="w-full flex items-center justify-between px-4 py-2.5 h-[42px] bg-white dark:bg-gray-700 border rounded-lg text-sm font-medium transition-all"
                            :class="open ? 'border-blue-500 ring-2 ring-blue-100 dark:ring-blue-900/30' : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200'">
                        <span x-text="selectedName || 'Pilih Material'" :class="!selectedName && 'text-gray-400 dark:text-gray-400'"></span>
                        <i class="fas fa-chevron-down text-xs text-gray-400 transition-transform duration-200" :class="open && 'rotate-180'"></i>
                    </button>

                    <div x-show="open" x-transition.opacity.duration.200ms x-cloak
                         class="absolute z-20 w-full mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden">
                        
                        <div class="p-2 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                            <input type="text" x-model="search" placeholder="Cari material..." @keydown.enter.prevent
                                   class="w-full px-3 py-2 text-sm border-none bg-transparent focus:ring-0 text-gray-700 dark:text-gray-200 placeholder-gray-400 outline-none">
                        </div>

                        <ul class="max-h-60 overflow-y-auto py-1">
                            <template x-for="option in filteredOptions" :key="option.id">
                                <li @click="selectOption(option)" 
                                    class="px-4 py-2.5 text-sm cursor-pointer transition-colors"
                                    :class="option.id == selectedId ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-bold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'">
                                    <span x-text="option.name"></span>
                                </li>
                            </template>
                            <li x-show="filteredOptions.length === 0" class="px-4 py-3 text-sm text-gray-500 text-center">
                                Material tidak ditemukan.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex w-full md:w-auto gap-2">
                <button type="submit" class="flex-1 md:flex-none px-6 py-2.5 h-[42px] bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition flex items-center justify-center gap-2">
                    Tampilkan
                </button>
                <a href="{{ route('stock-card') }}" class="flex-1 md:flex-none px-6 py-2.5 h-[42px] bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg shadow transition flex items-center justify-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Stock Card List</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b-2 border-gray-200 dark:border-gray-700">
                        <th class="text-center py-3 px-4 font-semibold text-gray-700 dark:text-gray-300 w-16">NO</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">DESCRIPTION</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">P/N</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $index => $item)
                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <td class="py-4 px-4 text-center text-gray-900 dark:text-white">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 text-gray-600 dark:text-gray-400 font-semibold">{{ $item['name'] }}</td>
                        <td class="py-4 px-4 text-blue-500 font-semibold">{{ $item['pn'] }}</td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex justify-center space-x-2">
                                
                                {{-- Tombol Detail Bisa Diakses Semua --}}
                                <button
                                    @click="openDetail({{ $item['id'] }})"
                                    class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-xs font-semibold transition flex items-center space-x-1"
                                >
                                    <i class="fas fa-info-circle w-4 h-4 mt-1"></i>
                                    <span>Detail Stock Card</span>
                                </button>

                                {{-- Tombol Edit Form Hanya untuk Admin --}}
                                @if(auth()->user()?->role === 'admin')
                                <button
                                    onclick="openEditModal('{{ $item['pn'] }}')"
                                    class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-semibold transition flex items-center space-x-1"
                                >
                                    <i class="fas fa-pencil-alt w-4 h-4 mt-1"></i>
                                    <span>Stock Card Form</span>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                        @if(request('material_id'))
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <i class="fas fa-box-open text-3xl text-gray-300 block mb-3"></i>
                                    <p class="text-gray-500 dark:text-gray-400">Tidak ada stok yang tercatat untuk material ini.</p>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td colspan="4" class="py-16 text-center">
                                    <i class="fas fa-clipboard-list text-4xl text-gray-300 block mb-3"></i>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Tabel kosong. Silakan pilih material dari form di atas.</p>
                                </td>
                            </tr>
                        @endif
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- =============================================
        MODAL DETAIL STOCK CARD (BISA DIAKSES SEMUA)
        ============================================= --}}
    <div x-show="openDetailModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        x-transition.opacity>
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="openDetailModal = false"></div>
        <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-6xl max-h-[90vh] overflow-y-auto p-0 z-10 flex flex-col">

            {{-- Header Modal --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 sticky top-0 z-20">
                <h3 class="text-lg font-bold text-blue-900 dark:text-blue-400 uppercase tracking-wide">Pecah Detail Material</h3>
                <button @click="openDetailModal = false" class="text-gray-400 hover:text-red-500 transition-colors p-1">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="p-6">
                {{-- Material Info --}}
                <div class="flex flex-wrap gap-8 mb-6 p-5 bg-blue-50 dark:bg-gray-700/50 rounded-xl border border-blue-100 dark:border-gray-600">
                    <div>
                        <p class="text-[11px] text-blue-600 dark:text-gray-400 font-bold uppercase tracking-wider mb-1">Material Name</p>
                        <p class="text-base font-black text-gray-900 dark:text-white" x-text="detailTarget.name ?? '-'"></p>
                    </div>
                    <div>
                        <p class="text-[11px] text-blue-600 dark:text-gray-400 font-bold uppercase tracking-wider mb-1">Serial No (P/N)</p>
                        <p class="text-base font-black text-gray-900 dark:text-white font-mono" x-text="detailTarget.pn ?? '-'"></p>
                    </div>
                </div>

                {{-- Tabel Riwayat History --}}
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700/50">
                                <th rowspan="2" class="border border-white dark:border-gray-600 px-4 py-3 text-[11px] font-black text-gray-600 dark:text-gray-300 uppercase tracking-wider align-middle text-center w-12">No</th>
                                <th colspan="2" class="border border-white dark:border-gray-600 px-4 py-2 text-[11px] font-black text-green-700 dark:text-green-400 uppercase tracking-wider bg-green-50 dark:bg-green-900/20 text-center">Incoming</th>
                                <th colspan="2" class="border border-white dark:border-gray-600 px-4 py-2 text-[11px] font-black text-red-700 dark:text-red-400 uppercase tracking-wider bg-red-50 dark:bg-red-900/20 text-center">Issuing</th>
                                <th rowspan="2" class="border border-white dark:border-gray-600 px-4 py-3 text-[11px] font-black text-orange-700 dark:text-orange-400 uppercase tracking-wider bg-orange-50 dark:bg-orange-900/20 align-middle text-center">MTF No</th>
                                <th rowspan="2" class="border border-white dark:border-gray-600 px-4 py-3 text-[11px] font-black text-blue-700 dark:text-blue-400 uppercase tracking-wider bg-blue-50 dark:bg-blue-900/20 align-middle text-center">Balance <br><span class="text-[9px] font-normal">(Dimension)</span></th>
                                <th rowspan="2" class="border border-white dark:border-gray-600 px-4 py-3 text-[11px] font-black text-gray-600 dark:text-gray-300 uppercase tracking-wider align-middle">Remark</th>
                            </tr>
                            <tr class="bg-gray-100 dark:bg-gray-700/50">
                                <th class="border border-white dark:border-gray-600 px-4 py-2 text-[10px] font-bold text-gray-500 uppercase bg-green-50/50 dark:bg-green-900/10 text-center">Date</th>
                                <th class="border border-white dark:border-gray-600 px-4 py-2 text-[10px] font-bold text-gray-500 uppercase bg-green-50/50 dark:bg-green-900/10 text-center">Dimension</th>
                                <th class="border border-white dark:border-gray-600 px-4 py-2 text-[10px] font-bold text-gray-500 uppercase bg-red-50/50 dark:bg-red-900/10 text-center">Date</th>
                                <th class="border border-white dark:border-gray-600 px-4 py-2 text-[10px] font-bold text-gray-500 uppercase bg-red-50/50 dark:bg-red-900/10 text-center">Dimension</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-xs">
                            <template x-if="detailTarget.history && detailTarget.history.length > 0">
                                <template x-for="row in detailTarget.history" :key="row.no">
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                        <td class="px-4 py-3 text-center text-gray-400 font-medium" x-text="row.no"></td>
                                        
                                        <td class="px-4 py-3 text-center text-gray-500" x-text="row.incoming !== '-' ? row.date : '-'"></td>
                                        <td class="px-4 py-3 text-center font-mono font-bold text-green-700 dark:text-green-400" x-text="row.incoming"></td>
                                        
                                        <td class="px-4 py-3 text-center text-gray-500" x-text="row.issuing !== '-' ? row.date : '-'"></td>
                                        <td class="px-4 py-3 text-center font-mono font-bold text-red-600 dark:text-red-400" x-text="row.issuing"></td>
                                        
                                        <td class="px-4 py-3 text-center text-gray-400 italic" x-text="row.mtf"></td>
                                        <td class="px-4 py-3 text-center font-mono font-black text-blue-700 dark:text-blue-400 bg-blue-50/30 dark:bg-blue-900/10" x-text="row.balance"></td>
                                        <td class="px-4 py-3 text-gray-500 text-[11px]" x-text="row.remark"></td>
                                    </tr>
                                </template>
                            </template>
                            <template x-if="!detailTarget.history || detailTarget.history.length === 0">
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-gray-500 text-sm">Tidak ada riwayat pergerakan stok.</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 flex justify-end sticky bottom-0 z-20">
                <button @click="openDetailModal = false"
                    class="px-6 py-2.5 text-sm font-bold text-white bg-gray-600 hover:bg-gray-700 rounded-lg shadow-sm transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    {{-- Modal Edit Hanya untuk Admin --}}
    @if(auth()->user()?->role === 'admin')
    <div id="editModal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Stock Card</h3>
                <button onclick="closeEditModal()" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    <i class="fas fa-times w-6 h-6"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">P/N</label>
                        <input type="text" id="editPn" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            <div class="sticky bottom-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 px-6 py-4 flex space-x-3 justify-end">
                <button onclick="closeEditModal()" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold transition">Batal</button>
                <button onclick="alert('Data berhasil diperbarui!'); closeEditModal();" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition">Simpan</button>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('alpine:init', () => {
    
    // Logic untuk Dropdown Custom Searchable
    Alpine.data('searchableSelect', (config) => ({
        open: false,
        search: '',
        options: config.options,
        selectedId: config.selectedId,

        get selectedName() {
            const selected = this.options.find(opt => String(opt.id) === String(this.selectedId));
            return selected ? selected.name : '';
        },

        get filteredOptions() {
            if (this.search === '') return this.options;
            return this.options.filter(opt => opt.name.toLowerCase().includes(this.search.toLowerCase()));
        },

        selectOption(option) {
            this.selectedId = option.id;
            this.open = false;
            this.search = '';
        }
    }));

    // Logic untuk Halaman & Modal
    Alpine.data('stockCard', () => ({
        stocks: @json($stocks ?? []),
        openDetailModal: false,
        detailTarget: {},

        openDetail(id) {
            const target = this.stocks.find(s => s.id === id);
            if(target) {
                this.detailTarget = target;
                this.openDetailModal = true;
                document.body.style.overflow = 'hidden'; 
            }
        }
    }));
});

function openEditModal(pn) {
    document.getElementById('editPn').value = pn;
    document.getElementById('editModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
</script>
@endsection