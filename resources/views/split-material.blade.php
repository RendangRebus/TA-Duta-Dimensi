@extends('layouts.app')

@section('title', 'Split Material - WMS')

@section('content')
<div x-data="splitMaterial()" class="w-full py-6 font-sans text-gray-800">
    
    <div class="mb-6 border-b border-gray-200 pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight">SPLIT MATERIAL</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Pemotongan material & kalkulasi sisa otomatis</p>
        </div>
        <a href="{{ route('process-material') }}" class="px-5 py-2 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-600 hover:bg-gray-50 transition">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-blue-100 overflow-hidden w-full">
        
        <div class="p-6 md:p-8 bg-gradient-to-b from-blue-50/30 to-white border-b border-gray-100">
            <h2 class="text-sm font-black text-blue-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                <i class="fas fa-info-circle"></i> Info Dimensi Asli
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Material Name</label>
                    <input type="text" x-model="material.name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:outline-none cursor-not-allowed" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Stock Card No</label>
                    <input type="text" x-model="material.sn" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:outline-none cursor-not-allowed" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Kode Material</label>
                    <input type="text" x-model="material.code" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:outline-none cursor-not-allowed" readonly>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Dimensi</label>
                    <input type="text" :value="material.type === 'diameter' ? 'DIAMETER' : 'THK'" class="w-full px-4 py-3 text-center bg-blue-50/50 border border-blue-100 rounded-lg text-sm font-black text-blue-800 focus:outline-none cursor-not-allowed uppercase" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Qty</label>
                    <input type="text" value="1" class="w-full px-4 py-3 text-center bg-blue-50/50 border border-blue-100 rounded-lg text-sm font-black text-blue-800 focus:outline-none cursor-not-allowed" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Length</label>
                    <input type="text" x-model="getLength()" class="w-full px-4 py-3 text-center bg-blue-50/50 border border-blue-100 rounded-lg text-sm font-black text-blue-800 focus:outline-none cursor-not-allowed" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Width</label>
                    <input type="text" x-model="getWidth()" class="w-full px-4 py-3 text-center bg-blue-50/50 border border-blue-100 rounded-lg text-sm font-black text-blue-800 focus:outline-none cursor-not-allowed" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2" x-text="material.type === 'diameter' ? 'Diameter' : 'Thk'"></label>
                    <input type="text" x-model="getThkOrDia()" class="w-full px-4 py-3 text-center bg-blue-50/50 border border-blue-100 rounded-lg text-sm font-black text-blue-800 focus:outline-none cursor-not-allowed" readonly>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <h2 class="text-sm font-black text-blue-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                <i class="fas fa-cut"></i> Setingan Potong
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end mb-8">
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">Choose Split</label>
                    <div class="relative">
                        <select x-model="splitMethod" @change="cutValue = 0" class="w-full px-4 py-3.5 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-800 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none appearance-none cursor-pointer">
                            <option value="length">Length</option>
                            <option value="width" x-show="material.type !== 'diameter'">Width</option>
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-gray-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2 capitalize" x-text="splitMethod"></label>
                    <input type="number" x-model.number="cutValue" min="0" placeholder="0" class="w-full px-4 py-3.5 bg-white border border-gray-300 rounded-lg text-sm font-black text-blue-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-2">Sisa Otomatis (Remnant)</label>
                    <div class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg flex justify-between items-center shadow-inner">
                        <span class="text-xs font-bold text-gray-400 uppercase">SISA :</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-2xl font-black" :class="getRemnant() < 0 ? 'text-red-500' : 'text-blue-600'" x-text="getRemnant().toFixed(1)"></span>
                            <span class="text-sm font-bold text-gray-500">mm</span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="border-t border-gray-100 pt-6">
                <button @click="executeSplit()" :disabled="isLoading || getRemnant() < 0 || cutValue <= 0" class="w-full py-4 bg-[#6c8ae6] hover:bg-blue-600 text-white font-black text-lg rounded-xl shadow-md transition-all active:scale-[0.99] flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-plus-circle" x-show="!isLoading"></i>
                    <i class="fas fa-spinner fa-spin" x-show="isLoading"></i>
                    <span x-text="isLoading ? 'Memproses...' : 'Pecah'"></span>
                </button>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('splitMaterial', () => ({
        availableMaterials: @json($formattedMaterials ?? []),
        selectedMaterialId: '',
        
        isLoading: false,
        splitMethod: 'length',
        cutValue: 0,
        
        material: { 
            id: '', sn: '-', code: '-', name: '-', type: 'thickness', qty: 1,
            dim: { length: 0, width: 0, thickness: 0, diameter: 0, diameter_length: 0 } 
        },

        init() {
            const urlParams = new URLSearchParams(window.location.search);
            const id = urlParams.get('id');
            if(id) {
                this.selectedMaterialId = parseInt(id);
                this.loadMaterialData();
            } else {
                if (typeof showAlert === 'function') {
                    showAlert("Pilih material dari halaman Process Material terlebih dahulu.", "Peringatan", "warning");
                } else {
                    alert("Pilih material dari halaman Process Material terlebih dahulu.");
                }
                setTimeout(() => {
                    window.location.href = "{{ route('process-material') }}";
                }, 1500);
            }
        },

        loadMaterialData() {
            const selected = this.availableMaterials.find(m => m.id === this.selectedMaterialId);
            if(selected) {
                this.material.id = selected.id;
                this.material.sn = selected.sn;
                this.material.code = selected.material_code;
                this.material.name = selected.name;
                this.material.type = selected.dimensi_type;
                this.material.qty = 1; 
                this.material.dim.length = parseFloat(selected.thickness_length);
                this.material.dim.width = parseFloat(selected.width);
                this.material.dim.thickness = parseFloat(selected.thickness);
                this.material.dim.diameter = parseFloat(selected.diameter);
                this.material.dim.diameter_length = parseFloat(selected.diameter_length);
            }
        },

        getLength() { return this.material.type === 'diameter' ? this.material.dim.diameter_length : this.material.dim.length; },
        getWidth() { return this.material.type === 'diameter' ? 0 : this.material.dim.width; },
        getThkOrDia() { return this.material.type === 'diameter' ? this.material.dim.diameter : this.material.dim.thickness; },
        
        getRemnant() {
            const maxDimension = this.splitMethod === 'length' ? this.getLength() : this.getWidth();
            return (maxDimension - this.cutValue);
        },

        async executeSplit() {
            if(this.cutValue <= 0) {
                if (typeof showAlert === 'function') showAlert("Nilai potong tidak boleh 0!", "Peringatan", "warning");
                else alert("Nilai potong tidak boleh 0!");
                return;
            }
            if(this.getRemnant() < 0) {
                if (typeof showAlert === 'function') showAlert("Potongan melebihi stok yang ada!", "Peringatan", "error");
                else alert("Potongan melebihi stok yang ada!");
                return;
            }

            this.isLoading = true;
            try {
                const response = await fetch("{{ route('split-material.store') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        incoming_material_id: this.material.id,
                        split_method: this.splitMethod,
                        cut_value: this.cutValue,
                        cut_qty: 1, 
                        remnant: this.getRemnant() 
                    })
                });

                const data = await response.json();
                if (response.ok) {
                    if (typeof showAlert === 'function') {
                        showAlert(data.message, "Sukses Terpotong", "success");
                        setTimeout(() => {
                            window.location.href = "{{ route('process-material') }}";
                        }, 1500);
                    } else {
                        alert(data.message);
                        window.location.href = "{{ route('process-material') }}";
                    }
                } else {
                    if (typeof showAlert === 'function') {
                        showAlert(data.message || "Terjadi kesalahan sistem", "Gagal", "error");
                    } else {
                        alert("Gagal: " + (data.message || "Terjadi kesalahan sistem"));
                    }
                }
            } catch (error) {
                if (typeof showAlert === 'function') {
                    showAlert("Koneksi ke server gagal.", "Error Koneksi", "error");
                } else {
                    alert("Koneksi ke server gagal.");
                }
            } finally {
                this.isLoading = false;
            }
        }
    }));
});
</script>
@endsection