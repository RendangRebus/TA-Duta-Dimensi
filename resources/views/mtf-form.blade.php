@extends('layouts.app')

@section('title', 'MTF Form - WMS')

@section('content')
<div class="pb-12 space-y-6" x-data="mtfLogic()">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
             class="bg-green-500 text-white p-4 rounded-lg shadow-md mb-6 font-bold flex justify-between items-center">
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="text-white hover:text-green-200"><i class="fas fa-times"></i></button>
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="bg-red-500 text-white p-4 rounded-lg shadow-md mb-6 font-bold">
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight uppercase">Material Transfer Form (MTF)</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Catat pengeluaran material ke departemen produksi</p>
        </div>
    </div>

    {{-- ==========================================
         FORM INPUT MTF (HANYA UNTUK ADMIN)
         ========================================== --}}
    @if(auth()->user()?->role === 'admin')
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6 relative">
        <h2 class="text-lg font-black text-gray-900 dark:text-white mb-6 uppercase tracking-wide border-b pb-2">Input MTF Form</h2>
        
        {{-- Banner Peringatan Duplikat (Real-Time Ajax) --}}
        <div x-show="isDuplicate" x-cloak x-transition
             class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-800 rounded-r-lg shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-amber-500 text-xl mr-3"></i>
                <p class="text-sm font-semibold">
                    Sistem mendeteksi PO Number atau No Drawing yang sama sudah pernah diinput sebelumnya. <br>
                    <span class="text-amber-900 font-bold">CAR Number kini WAJIB diisi!</span>
                </p>
            </div>
        </div>

        <form action="{{ route('mtf-form.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                
                {{-- 1. Pe Number --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Pe Number / PO <span class="text-red-500">*</span></label>
                    <input type="text" required name="pe_number" x-model.debounce.500ms="peNumber" placeholder="Contoh: PO-123" 
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 transition-colors"
                           :class="isDuplicate ? 'border-amber-400 focus:ring-amber-500' : ''">
                </div>

                {{-- NEW: No Drawing --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">No Drawing <span class="text-red-500">*</span></label>
                    <input type="text" required name="no_drawing" x-model.debounce.500ms="noDrawing" placeholder="Nomor Gambar Teknik" 
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 transition-colors"
                           :class="isDuplicate ? 'border-amber-400 focus:ring-amber-500' : ''">
                </div>

                {{-- 2. Material Name (P/N) --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Material Name (P/N) <span class="text-red-500">*</span></label>
                    <select required name="part_number_id" x-model="selectedPartId" @change="updatePartDetails()" 
                            class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Material / Part Number...</option>
                        <template x-for="part in parts" :key="part.id">
                            <option :value="part.id" x-text="`${part.part_number} - ${part.material_name} (Stok: ${part.balance})`"></option>
                        </template>
                    </select>
                </div>

                {{-- 3. Dimensi (Read Only) --}}
                <div class="lg:col-span-1">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Dimensi</label>
                    <input type="text" readonly x-model="dimensiStr" placeholder="Auto-fill" 
                           class="w-full px-4 py-2 bg-gray-200 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-mono text-gray-600 cursor-not-allowed">
                </div>

                {{-- 4. Qty --}}
                <div class="lg:col-span-1">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Qty <span class="text-red-500">*</span></label>
                    <input type="number" required name="qty" value="{{ old('qty') }}" min="1" :max="maxQty"
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                    <p class="text-[10px] text-red-500 mt-1 font-semibold" x-show="maxQty > 0">Maksimal stok: <span x-text="maxQty"></span></p>
                </div>

                {{-- 5. Department --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Department <span class="text-red-500">*</span></label>
                    <select required name="department" class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="Turning" {{ old('department') == 'Turning' ? 'selected' : '' }}>Turning</option>
                        <option value="CNC Milling" {{ old('department') == 'CNC Milling' ? 'selected' : '' }}>CNC Milling</option>
                        <option value="Milling Manual" {{ old('department') == 'Milling Manual' ? 'selected' : '' }}>Milling Manual</option>
                    </select>
                </div>

                {{-- 6. Date --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Date <span class="text-red-500">*</span></label>
                    <input type="date" required name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" 
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- 7. Car No (Corrective Action Report) - Label Updated --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">
                        CAR Number <span x-show="isDuplicate" class="text-red-500">*</span>
                    </label>
                    <input type="text" name="car_no" value="{{ old('car_no') }}" 
                           :placeholder="isDuplicate ? 'Wajib diisi karena duplikasi terdeteksi!' : 'Nomor Corrective Action Report (Opsional)'" 
                           :required="isDuplicate"
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border rounded-lg text-sm transition-colors focus:ring-2"
                           :class="isDuplicate ? 'border-red-400 focus:ring-red-500 ring-1 ring-red-300 bg-red-50 dark:bg-red-900/20' : 'border-gray-300 dark:border-gray-600 focus:ring-blue-500'">
                </div>

                {{-- 8. Remark --}}
                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">Remark</label>
                    <input type="text" name="remark" value="{{ old('remark') }}" placeholder="Catatan tambahan (Opsional)" 
                           class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-md transition-all active:scale-95">
                    <i class="fas fa-save mr-2"></i> Save MTF
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- ==========================================
         TABEL LIST MTF FORM & FILTER
         ========================================== --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-blue-100 dark:border-gray-700 p-6">
        
        <div class="flex flex-col lg:flex-row justify-between items-end gap-4 mb-6 border-b pb-4">
            {{-- Filter Area --}}
            <form method="GET" action="{{ route('mtf-form.index') }}" class="flex flex-wrap items-end gap-3 w-full lg:w-auto">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border rounded-md text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="PO, No Draw, atau CAR..." class="px-3 py-2 border rounded-md text-sm w-48">
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md text-sm shadow">Filter</button>
                <a href="{{ route('mtf-form.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-md text-sm">Reset</a>
            </form>
            {{-- Export Area --}}
            <div class="flex gap-2">
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2"><i class="fas fa-print"></i> Print</button>
                <button class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2"><i class="fas fa-file-excel"></i> Excel</button>
                <button class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-md shadow-sm transition flex items-center gap-2"><i class="fas fa-file-pdf"></i> PDF</button>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-blue-50 dark:bg-gray-700 border-b border-blue-100 dark:border-gray-600 text-blue-900 dark:text-gray-200">
                        <th class="py-3 px-4 font-black uppercase text-xs">No</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Date</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">PE Number</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-blue-600">No Drawing</th> {{-- NEW COLUMN --}}
                        <th class="py-3 px-4 font-black uppercase text-xs">Material Name</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">Dimensi</th>
                        <th class="py-3 px-4 font-black uppercase text-xs text-center">Qty</th>
                        <th class="py-3 px-4 font-black uppercase text-xs">CAR No</th> {{-- LABEL DIUBAH --}}
                        <th class="py-3 px-4 font-black uppercase text-xs">Department</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($mtfForms as $index => $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                        <td class="py-3 px-4 text-gray-500 font-medium">{{ $mtfForms->firstItem() + $index }}</td>
                        <td class="py-3 px-4 text-gray-700 dark:text-gray-300">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 font-bold text-gray-900 dark:text-white">{{ $item->pe_number }}</td>
                        <td class="py-3 px-4 font-bold text-blue-600 dark:text-blue-400">{{ $item->no_drawing ?? '-' }}</td> {{-- DATA NEW COLUMN --}}
                        <td class="py-3 px-4 font-semibold text-gray-800 dark:text-gray-200">{{ $item->material->material_name ?? '-' }}</td>
                        <td class="py-3 px-4 font-mono text-xs text-gray-600 dark:text-gray-400 font-bold">{{ $item->dimensi }}</td>
                        <td class="py-3 px-4 text-center font-bold text-gray-900 dark:text-white">{{ $item->qty }}</td>
                        <td class="py-3 px-4 text-gray-600 dark:text-gray-400 font-mono">{{ $item->car_no ?? '-' }}</td>
                        <td class="py-3 px-4 font-semibold text-gray-700 dark:text-gray-300">{{ $item->department }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center">
                            <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada data Material Transfer Form.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $mtfForms->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('mtfLogic', () => ({
        parts: @json($partNumbers),
        selectedPartId: '{{ old('part_number_id') }}',
        dimensiStr: '',
        maxQty: 0,

        // State untuk pengecekan duplikat (AJAX)
        peNumber: '{{ old('pe_number') }}',
        noDrawing: '{{ old('no_drawing') }}',
        isDuplicate: false,
        
        init() {
            if(this.selectedPartId) {
                this.updatePartDetails();
            }

            // Watcher: Setiap kali user mengetik (setelah delay 500ms), jalankan API cek duplikat
            this.$watch('peNumber', () => this.checkDuplicateAjax());
            this.$watch('noDrawing', () => this.checkDuplicateAjax());
            
            // Cek inisial saat form diload kembali setelah error
            if (this.peNumber || this.noDrawing) {
                this.checkDuplicateAjax();
            }
        },

        updatePartDetails() {
            const part = this.parts.find(p => p.id == this.selectedPartId);
            if(part) {
                this.dimensiStr = part.dimensi_string;
                this.maxQty = part.balance;
            } else {
                this.dimensiStr = '';
                this.maxQty = 0;
            }
        },

        // API Request ke Endpoint Backend untuk verifikasi
        async checkDuplicateAjax() {
            if (!this.peNumber && !this.noDrawing) {
                this.isDuplicate = false;
                return;
            }

            try {
                const response = await fetch('{{ route('mtf-form.check-duplicate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Menggunakan Blade Helper untuk CSRF
                    },
                    body: JSON.stringify({ 
                        pe_number: this.peNumber, 
                        no_drawing: this.noDrawing 
                    })
                });

                if (response.ok) {
                    const result = await response.json();
                    this.isDuplicate = result.is_duplicate; // Trigger UI Reactivity dari sini
                }
            } catch (error) {
                console.error("Gagal melakukan pengecekan data duplikat:", error);
            }
        }
    }));
});
</script>

<style>
@media print {
    body * { visibility: hidden; }
    .pb-12, .pb-12 * { visibility: visible; }
    .pb-12 { position: absolute; left: 0; top: 0; width: 100%; }
    form, .flex.gap-2 { display: none !important; }
}
</style>
@endsection