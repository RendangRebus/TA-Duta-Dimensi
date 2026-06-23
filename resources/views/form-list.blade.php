@extends('layouts.app')

@section('title', 'Split Material - WMS')

@section('content')
<div x-data="splitMaterial()" class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                <i class="fas fa-cut text-green-600"></i>
                Split Material (Pecah)
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm">Pemotongan material dengan akurasi dan pelacakan sisa (remnant)</p>
        </div>
        <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-semibold transition flex items-center gap-2 border border-gray-200 dark:border-gray-700">
            <i class="fas fa-history"></i> Riwayat Split
        </button>
    </div>

    <!-- 1. DATA MATERIAL ASLI (READ-ONLY) -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="bg-green-500/10 border-b border-green-500/20 px-6 py-4">
            <h2 class="text-green-800 dark:text-green-400 font-bold text-sm uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-box-open"></i> Informasi Material Induk
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Data Statis -->
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Material Name</label>
                    <div class="px-4 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-700 dark:text-gray-300 font-medium cursor-not-allowed">
                        <i class="fas fa-layer-group text-gray-400 mr-2"></i> YELLOW TORLON 4203
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Stock Card No (P/N)</label>
                    <div class="px-4 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-700 dark:text-gray-300 font-medium font-mono cursor-not-allowed">
                        <i class="fas fa-barcode text-gray-400 mr-2"></i> <span x-text="material.pn"></span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Kode Material</label>
                    <div class="px-4 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg text-sm text-gray-700 dark:text-gray-300 font-medium cursor-not-allowed">
                        <i class="fas fa-tag text-gray-400 mr-2"></i> 1004
                    </div>
                </div>
            </div>

            <!-- Dimensi Material Asli -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tipe Dimensi</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white uppercase" x-text="material.type === 'plat' ? 'THK / Block' : 'Diameter'"></div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Qty Awal</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white">1 Pcs</div>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Length (mm)</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white" x-text="material.dim.length"></div>
                </div>
                <!-- Width & THK hanya muncul jika tipe plat -->
                <div x-show="material.type === 'plat'">
                    <label class="block text-xs text-gray-500 mb-1">Width (mm)</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white" x-text="material.dim.width"></div>
                </div>
                <div x-show="material.type === 'plat'">
                    <label class="block text-xs text-gray-500 mb-1">Thickness (mm)</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white" x-text="material.dim.thk"></div>
                </div>
                <!-- Diameter hanya muncul jika tipe tabung -->
                <div x-show="material.type === 'tabung'">
                    <label class="block text-xs text-gray-500 mb-1">Diameter (mm)</label>
                    <div class="font-bold text-sm text-gray-900 dark:text-white" x-text="material.dim.diameter"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- GRID BAWAH: KONTROL SPLIT & VISUALISASI -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- KOLOM KIRI: KONTROL -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- 2. PARAMETER PEMOTONGAN -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-5 border-b border-gray-200 dark:border-gray-700 pb-2">Parameter Split</h3>
                
                <div class="space-y-6">
                    <!-- Sumbu Potong -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2">Choose Split (Arah Potong)</label>
                        <select x-model="splitMethod" @change="validateCutValue()" class="w-full px-4 py-2.5 border border-blue-300 dark:border-blue-600 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-sm font-bold text-blue-700 dark:text-blue-400 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <option value="length">Length (Panjang)</option>
                            <option x-show="material.type === 'plat'" value="width">Width (Lebar)</option>
                        </select>
                        <p class="text-[10px] text-gray-500 mt-1" x-show="material.type === 'tabung'">*Material tabung hanya dapat dipotong pada sumbu panjangnya.</p>
                    </div>

                    <!-- Slider + Input Sinkron -->
                    <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-end mb-4">
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300">Nilai Potongan Target</label>
                            
                            <!-- Input Angka Presisi -->
                            <div class="relative">
                                <input type="number" x-model.number="cutValue" @input="validateCutValue()" min="1" :max="getMaxDimension()" class="w-28 pl-3 pr-8 py-1.5 text-right font-bold text-lg border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 focus:ring-2 focus:ring-blue-500 outline-none transition">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-semibold">mm</span>
                            </div>
                        </div>
                        
                        <!-- Input Slider -->
                        <div class="relative pt-2">
                            <input type="range" x-model.number="cutValue" @input="validateCutValue()" min="1" :max="getMaxDimension()" class="w-full h-2 bg-gray-300 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-blue-600">
                            <div class="flex justify-between text-[10px] text-gray-500 mt-2 font-mono">
                                <span>1 mm</span>
                                <span x-text="getMaxDimension() + ' mm (Max)'"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Qty & Kerf -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Qty (Jumlah Potong)</label>
                            <div class="relative">
                                <input type="number" x-model.number="cutQty" min="1" class="w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-sm font-bold text-gray-900 dark:text-white">
                                <i class="fas fa-copy absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1">Kerf (Tebal Pisau)</label>
                            <div class="relative">
                                <input type="number" x-model.number="kerf" step="0.1" min="0" class="w-full pl-3 pr-8 py-2 border border-red-200 dark:border-red-900/50 rounded-lg bg-red-50 dark:bg-red-900/10 text-sm font-bold text-red-600 dark:text-red-400">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-red-400 font-semibold">mm</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. TRACEABILITY (P/N TURUNAN) -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">Generasi Part Number Baru</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">P/N Hasil (Diambil)</label>
                        <input type="text" x-model="childPnTaken" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-sm font-mono text-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">P/N Sisa (Remnant)</label>
                        <input type="text" x-model="childPnRemnant" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-sm font-mono text-green-600">
                    </div>
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: KALKULATOR & VISUAL 3D -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Live Remnant Calculator -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fas fa-calculator text-blue-500"></i> Live Remnant Calculator
                    </h3>
                    <!-- Peringatan Error -->
                    <div x-show="getRemnant() < 0" class="px-3 py-1 bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400 rounded-full text-xs font-bold animate-pulse flex items-center gap-1">
                        <i class="fas fa-exclamation-triangle"></i> Material Tidak Cukup!
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-0 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden divide-x divide-gray-200 dark:divide-gray-700">
                    <!-- Material Diambil -->
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/10 text-center">
                        <p class="text-[10px] text-blue-600 dark:text-blue-400 font-bold uppercase tracking-wider mb-2">Item Diambil</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-white" x-text="cutValue"></p>
                        <p class="text-xs text-gray-500 mt-1">mm &times; <span x-text="cutQty"></span> pcs</p>
                    </div>

                    <!-- Material Terbuang (Kerf) -->
                    <div class="p-4 bg-red-50 dark:bg-red-900/10 text-center">
                        <p class="text-[10px] text-red-600 dark:text-red-400 font-bold uppercase tracking-wider mb-2">Loss (Serbuk)</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-white" x-text="(kerf * cutQty).toFixed(1)"></p>
                        <p class="text-xs text-gray-500 mt-1">mm (Total Kerf)</p>
                    </div>

                    <!-- Material Sisa (Remnant) -->
                    <div class="p-4 bg-green-50 dark:bg-green-900/10 text-center relative overflow-hidden">
                        <!-- Strip peringatan jika minus -->
                        <div x-show="getRemnant() < 0" class="absolute inset-0 bg-red-500/20"></div>
                        <p class="text-[10px] text-green-600 dark:text-green-400 font-bold uppercase tracking-wider mb-2 relative z-10">Sisa (Remnant)</p>
                        <p class="text-2xl font-black relative z-10" :class="getRemnant() < 0 ? 'text-red-600' : 'text-gray-900 dark:text-white'" x-text="getRemnant()"></p>
                        <p class="text-xs text-gray-500 mt-1 relative z-10">mm (Kembali ke Rak)</p>
                    </div>
                </div>
            </div>

            <!-- 3D Canvas Visualizer -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden relative">
                <div class="absolute top-4 left-4 z-10 bg-white/90 dark:bg-gray-900/90 backdrop-blur px-3 py-1.5 rounded-lg text-xs font-semibold shadow-sm border border-gray-200 dark:border-gray-700">
                    Live 3D Preview: 
                    <span class="uppercase" :class="material.type === 'plat' ? 'text-blue-600' : 'text-green-600'" x-text="material.type"></span>
                </div>
                
                <!-- Container Three.js -->
                <div id="cuttingCanvas" class="w-full h-[320px] bg-gradient-to-b from-gray-100 to-gray-200 dark:from-gray-900 dark:to-gray-800 cursor-move"></div>
            </div>

            <!-- Eksekusi Button -->
            <button @click="executeSplit()" :disabled="getRemnant() < 0" :class="getRemnant() < 0 ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-600 hover:bg-green-500 shadow-lg shadow-green-500/30'" class="w-full py-4 text-white font-bold rounded-xl transition text-lg flex items-center justify-center gap-2">
                <i class="fas fa-plus-circle"></i> Eksekusi Pecah Material
            </button>

        </div>
    </div>
</div>

<script>
// --- ALPINE.JS STATE DATA ---
document.addEventListener('alpine:init', () => {
    Alpine.data('splitMaterial', () => ({
        // 1. Data Dummy Incoming Material (Read-Only)
        material: {
            pn: 'PN-000049',
            type: 'plat', // Ubah ke 'tabung' untuk melihat efek silinder
            dim: {
                length: 1000,
                width: 500,
                thk: 13,
                diameter: 0 // Jika tabung, isi nilai ini
            }
        },

        // 2. Data Skenario Pemotongan
        splitMethod: 'width', 
        cutValue: 200,
        cutQty: 1,
        kerf: 3.5,

        // 3. Data Traceability
        childPnTaken: '',
        childPnRemnant: '',

        init() {
            // Setup default child PN
            this.childPnTaken = this.material.pn + '-A';
            this.childPnRemnant = this.material.pn + '-B';

            // Validasi awal method potong
            if (this.material.type === 'tabung') {
                this.splitMethod = 'length';
            }

            // Inisialisasi Three.js
            const container = document.getElementById('cuttingCanvas');
            if(container) {
                import('https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js').then(THREE => {
                    initialize3DVisualizer(THREE, container, () => ({
                        type: this.material.type,
                        dim: this.material.dim,
                        splitMethod: this.splitMethod,
                        cutValue: this.cutValue,
                        cutQty: this.cutQty,
                        kerf: this.kerf
                    }));
                });
            }
        },

        // Mendapatkan ukuran maksimal berdasarkan sumbu yang dipilih
        getMaxDimension() {
            if (this.splitMethod === 'length') return this.material.dim.length;
            if (this.splitMethod === 'width') return this.material.dim.width;
            return 1000;
        },

        // Mencegah nilai slider/input melebihi ukuran asli
        validateCutValue() {
            const max = this.getMaxDimension();
            if (this.cutValue > max) this.cutValue = max;
            if (this.cutValue < 1) this.cutValue = 1;
        },

        // Kalkulasi sisa bahan
        getRemnant() {
            const maxDim = this.getMaxDimension();
            const totalCut = (this.cutValue * this.cutQty) + (this.kerf * this.cutQty);
            return (maxDim - totalCut).toFixed(1);
        },

        executeSplit() {
            if(this.getRemnant() < 0) {
                alert("Gagal: Dimensi potong melebihi stok yang ada!");
                return;
            }
            alert(`Berhasil!\nItem Diambil: ${this.cutValue}mm x ${this.cutQty} pcs (${this.childPnTaken})\nSisa Kembali ke Rak: ${this.getRemnant()}mm (${this.childPnRemnant})`);
        }
    }));
});

// --- THREE.JS LOGIC ENGINE ---
function initialize3DVisualizer(THREE, containerElement, getState) {
    const scene = new THREE.Scene();
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(containerElement.clientWidth, containerElement.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    containerElement.appendChild(renderer.domElement);

    const camera = new THREE.PerspectiveCamera(45, containerElement.clientWidth / containerElement.clientHeight, 1, 5000);
    camera.position.set(150, 200, 250);

    const ambientLight = new THREE.AmbientLight(0xffffff, 0.7);
    scene.add(ambientLight);
    const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
    dirLight.position.set(100, 200, 100);
    scene.add(dirLight);

    const grid = new THREE.GridHelper(1000, 20, 0x000000, 0x000000);
    grid.material.opacity = 0.05;
    grid.material.transparent = true;
    grid.position.y = -50;
    scene.add(grid);

    const group = new THREE.Group();
    scene.add(group);

    function renderMaterial() {
        group.clear();
        const state = getState();
        
        // Auto-scale object so it fits the camera regardless of real dimensions
        const maxDim = Math.max(state.dim.length, state.dim.width || 0, state.dim.diameter || 0);
        const scale = 200 / maxDim; // Normalize to roughly 200 units wide
        
        const L = state.dim.length * scale;
        const W = state.dim.width * scale;
        const T = (state.dim.thk || 10) * scale;
        const D = state.dim.diameter * scale;

        const matTaken = new THREE.MeshStandardMaterial({ color: 0x3b82f6, metalness: 0.5, roughness: 0.5 }); // Blue
        const matRemnant = new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.5, roughness: 0.5 }); // Gray
        const matLoss = new THREE.MeshStandardMaterial({ color: 0xef4444, transparent: true, opacity: 0.6 }); // Red Kerf

        let totalOriginal = state.splitMethod === 'length' ? L : W;
        let cutValScaled = state.cutValue * scale;
        let kerfScaled = state.kerf * scale;
        
        let currentPos = -totalOriginal / 2; 

        for(let i=0; i < state.cutQty; i++) {
            // Validasi jangan gambar jika melebihi batas fisik
            if(currentPos + cutValScaled <= totalOriginal/2 + 0.1) {
                let mesh = createMesh(state, matTaken, cutValScaled, L, W, T, D);
                positionMesh(mesh, state.splitMethod, currentPos, cutValScaled);
                mesh.userData = { isTaken: true, startY: mesh.position.y };
                group.add(mesh);
                currentPos += cutValScaled;
            }

            if(kerfScaled > 0 && currentPos + kerfScaled <= totalOriginal/2 + 0.1) {
                let meshKerf = createMesh(state, matLoss, kerfScaled, L, W, T, D);
                positionMesh(meshKerf, state.splitMethod, currentPos, kerfScaled);
                group.add(meshKerf);
                currentPos += kerfScaled;
            }
        }

        let remnantScaled = (totalOriginal/2) - currentPos;
        if(remnantScaled > 0) {
            let meshRemnant = createMesh(state, matRemnant, remnantScaled, L, W, T, D);
            positionMesh(meshRemnant, state.splitMethod, currentPos, remnantScaled);
            group.add(meshRemnant);
        }

        camera.lookAt(0,0,0);
    }

    function createMesh(state, material, cutSize, L, W, T, D) {
        let geo;
        if(state.type === 'tabung') {
            geo = new THREE.CylinderGeometry(D/2, D/2, cutSize, 32);
            geo.rotateZ(Math.PI / 2); // Rebahkan sejajar sumbu X
        } else {
            let xl = state.splitMethod === 'length' ? cutSize : L;
            let zl = state.splitMethod === 'width' ? cutSize : W;     
            geo = new THREE.BoxGeometry(xl, T, zl);
        }
        return new THREE.Mesh(geo, material);
    }

    function positionMesh(mesh, splitMethod, startPos, size) {
        let centerPos = startPos + (size / 2);
        if(splitMethod === 'length') mesh.position.x = centerPos;
        if(splitMethod === 'width') mesh.position.z = centerPos;
    }

    let isDragging = false, prevMouse = {x:0, y:0}, rot = {x:0.5, y:0.5};
    renderer.domElement.addEventListener('mousedown', (e) => { isDragging = true; prevMouse = {x: e.clientX, y: e.clientY}; });
    renderer.domElement.addEventListener('mousemove', (e) => {
        if(isDragging) {
            rot.y += (e.clientX - prevMouse.x) * 0.01;
            rot.x += (e.clientY - prevMouse.y) * 0.01;
            prevMouse = {x: e.clientX, y: e.clientY};
        }
    });
    window.addEventListener('mouseup', () => isDragging = false);

    let lastStateStr = "";
    function animate() {
        requestAnimationFrame(animate);
        
        const currentStateStr = JSON.stringify(getState());
        if(currentStateStr !== lastStateStr) {
            renderMaterial();
            lastStateStr = currentStateStr;
        }

        camera.position.x = 250 * Math.cos(rot.y) * Math.cos(rot.x);
        camera.position.y = 250 * Math.sin(rot.x);
        camera.position.z = 250 * Math.sin(rot.y) * Math.cos(rot.x);
        camera.lookAt(0, 0, 0);

        const time = Date.now() * 0.003;
        group.children.forEach(child => {
            if(child.userData.isTaken) {
                child.position.y = child.userData.startY + Math.sin(time + child.position.x) * 3;
            }
        });

        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        camera.aspect = containerElement.clientWidth / containerElement.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(containerElement.clientWidth, containerElement.clientHeight);
    });
}
</script>
@endsection