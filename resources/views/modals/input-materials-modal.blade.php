<div id="inputMaterialModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4" onclick="handleModalBackdrop(event)">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">INPUT MATERIALS</h3>
            <button onclick="closeAddMaterialModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto flex-1 px-6 py-5 space-y-6">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300">Material List</h4>
                    <span class="text-xs text-gray-400 dark:text-gray-500" id="im_table_info"></span>
                </div>

                <div class="mb-3">
                    <input type="text" id="im_search" placeholder="Search material name..." oninput="searchMaterial(this.value)" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                <th class="px-4 py-2.5 text-left font-semibold">Material Name</th>
                                <th class="px-4 py-2.5 text-center font-semibold w-20">Thk</th>
                                <th class="px-4 py-2.5 text-center font-semibold w-20">Ø</th>
                                <th class="px-4 py-2.5 text-center font-semibold w-20">Satuan</th>
                            </tr>
                        </thead>
                        <tbody id="im_table_body">
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-400 text-sm">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between mt-3" id="im_pagination_wrap">
                    <span class="text-xs text-gray-500 dark:text-gray-400" id="im_pagination_info"></span>
                    <div class="flex items-center gap-1" id="im_pagination_btns"></div>
                </div>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
                <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-4">Tambah Material Baru</h4>

                <form id="formInputMaterial" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Material Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="material_name" id="im_material_name" placeholder="Material Name" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Dimensi <span class="text-red-500">*</span>
                            </label>
                            <select name="dimensi" id="im_dimensi" onchange="toggleDimensiField()" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                <option value="Dimensi">Dimensi</option>
                                <option value="THK">THK (Thickness)</option>
                                <option value="Diameter">Ø (Diameter)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Satuan Ukur <span class="text-red-500">*</span>
                            </label>
                            <select name="satuan_ukur" id="im_satuan_ukur" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                <option value="">-- Pilih Satuan --</option>
                                <option value="mm">mm</option>
                                <option value="cm">cm</option>
                                <option value="m">m</option>
                                <option value="inch">inch</option>
                            </select>
                        </div>
                    </div>

                    <div id="field_thk" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Thickness</label>
                        <input type="number" step="0.01" min="0" name="thk" id="im_thk" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>

                    <div id="field_diameter" class="hidden">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Diameter</label>
                        <input type="number" step="0.01" min="0" name="diameter" id="im_diameter" placeholder="0.00" class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>

                    <div id="im_errors" class="hidden bg-red-50 border border-red-300 text-red-700 rounded-lg px-4 py-3 text-sm"></div>
                </form>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 shrink-0">
            <button onclick="closeAddMaterialModal()" class="px-5 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">Cancel</button>
            <button onclick="submitInputMaterial()" id="im_submit_btn" class="px-5 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold transition">SEND IT</button>
        </div>
    </div>
</div>

<script>
(function () {
    let imCurrentPage = 1;
    let imSearchTimer = null;

    window.openAddMaterialModal = function () {
        const modal = document.getElementById('inputMaterialModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        resetInputMaterialForm();
        loadMaterialTable(1, '');
    };

    window.closeAddMaterialModal = function () {
        const modal = document.getElementById('inputMaterialModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.handleModalBackdrop = function (event) {
        if (event.target === document.getElementById('inputMaterialModal')) {
            closeAddMaterialModal();
        }
    };

    window.toggleDimensiField = function () {
        const val = document.getElementById('im_dimensi').value;
        document.getElementById('field_thk').classList.toggle('hidden', val !== 'THK');
        document.getElementById('field_diameter').classList.toggle('hidden', val !== 'Diameter');
        if (val !== 'THK')      document.getElementById('im_thk').value = '';
        if (val !== 'Diameter') document.getElementById('im_diameter').value = '';
    };

    window.searchMaterial = function (keyword) {
        clearTimeout(imSearchTimer);
        imSearchTimer = setTimeout(() => loadMaterialTable(1, keyword), 400);
    };

    function loadMaterialTable(page, search) {
        imCurrentPage = page;
        const tbody = document.getElementById('im_table_body');
        const info  = document.getElementById('im_table_info');

        tbody.innerHTML = `<tr><td colspan="4" class="px-4 py-6 text-center text-gray-400 text-sm">Memuat data...</td></tr>`;

        const params = new URLSearchParams({ page, search: search ?? '' });

        fetch(`{{ route('materials.index') }}?${params}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(json => {
            const rows      = json.data         ?? [];
            const total     = json.total        ?? 0;
            const lastPage  = json.last_page    ?? 1;
            const perPage   = json.per_page     ?? 10;
            const curPage   = json.current_page ?? 1;

            if (!rows.length) {
                tbody.innerHTML = `<tr><td colspan="4" class="px-4 py-6 text-center text-gray-400 text-sm">Belum ada data material</td></tr>`;
            } else {
                tbody.innerHTML = rows.map(m => `
                    <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-2.5 text-gray-800 dark:text-gray-200">${escHtml(m.material_name)}</td>
                        <td class="px-4 py-2.5 text-center text-gray-600 dark:text-gray-400">${parseFloat(m.thk ?? 0).toFixed(2)}</td>
                        <td class="px-4 py-2.5 text-center text-gray-600 dark:text-gray-400">${parseFloat(m.diameter ?? 0).toFixed(2)}</td>
                        <td class="px-4 py-2.5 text-center text-gray-600 dark:text-gray-400">${escHtml(m.satuan_ukur)}</td>
                    </tr>
                `).join('');
            }

            const from = total ? (curPage - 1) * perPage + 1 : 0;
            const to   = Math.min(curPage * perPage, total);
            if (info) info.textContent = total ? `${from}–${to} dari ${total} data` : '';

            renderPagination(curPage, lastPage, search ?? '');
        })
        .catch(() => {
            tbody.innerHTML = `<tr><td colspan="4" class="px-4 py-6 text-center text-red-400 text-sm">Gagal memuat data. Pastikan route materials.index sudah terdaftar.</td></tr>`;
        });
    }

    function renderPagination(current, last, search) {
        const wrap = document.getElementById('im_pagination_btns');
        const pInfo = document.getElementById('im_pagination_info');
        if (!wrap) return;

        if (last <= 1) { wrap.innerHTML = ''; if (pInfo) pInfo.textContent = ''; return; }

        if (pInfo) pInfo.textContent = `Halaman ${current} dari ${last}`;

        let pages = new Set([1, last]);
        for (let p = Math.max(1, current - 1); p <= Math.min(last, current + 1); p++) pages.add(p);
        pages = Array.from(pages).sort((a, b) => a - b);

        let html = '';

        html += `<button onclick="imGoPage(${current - 1}, '${escAttr(search)}')" ${current === 1 ? 'disabled' : ''} class="px-2.5 py-1.5 border rounded text-xs ${current === 1 ? 'border-gray-200 text-gray-300 cursor-not-allowed dark:border-gray-700 dark:text-gray-600' : 'border-gray-300 hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 dark:text-gray-300'}">‹</button>`;

        let prev = null;
        for (const p of pages) {
            if (prev !== null && p - prev > 1) {
                html += `<span class="px-1 text-gray-400 text-xs">…</span>`;
            }
            const active = p === current;
            html += `<button onclick="imGoPage(${p}, '${escAttr(search)}')" class="px-2.5 py-1.5 border rounded text-xs font-medium transition ${active ? 'bg-blue-500 border-blue-500 text-white' : 'border-gray-300 hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 dark:text-gray-300'}">${p}</button>`;
            prev = p;
        }

        html += `<button onclick="imGoPage(${current + 1}, '${escAttr(search)}')" ${current === last ? 'disabled' : ''} class="px-2.5 py-1.5 border rounded text-xs ${current === last ? 'border-gray-200 text-gray-300 cursor-not-allowed dark:border-gray-700 dark:text-gray-600' : 'border-gray-300 hover:bg-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 dark:text-gray-300'}">›</button>`;

        wrap.innerHTML = html;
    }

    window.imGoPage = function (page, search) {
        loadMaterialTable(page, search);
    };

    function resetInputMaterialForm() {
        document.getElementById('formInputMaterial').reset();
        document.getElementById('field_thk').classList.add('hidden');
        document.getElementById('field_diameter').classList.add('hidden');
        document.getElementById('im_errors').classList.add('hidden');
        document.getElementById('im_errors').innerHTML = '';
        const btn = document.getElementById('im_submit_btn');
        btn.disabled    = false;
        btn.textContent = 'SEND IT';
        document.getElementById('im_search').value = '';
    }

        window.submitInputMaterial = function () {
        const btn    = document.getElementById('im_submit_btn');
        const formEl = document.getElementById('formInputMaterial');

        btn.disabled    = true;
        btn.textContent = 'Menyimpan...';

        fetch('{{ route("materials.store") }}', {
            method : 'POST',
            headers: {
                'X-CSRF-TOKEN': formEl.querySelector('[name="_token"]').value,
                'Accept'      : 'application/json',
            },
            body: new FormData(formEl),
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw data;
            return data;
        })
        .then(data => {
            if (typeof showAlert === 'function') {
                showAlert(data.message ?? 'Material berhasil ditambahkan!', 'Sukses', 'success');
            }
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        })
        .catch(err => {
            btn.disabled    = false;
            btn.textContent = 'SEND IT';

            if (err.errors) {
                const msgs = Object.values(err.errors).flat();
                if (typeof showAlert === 'function') {
                    showAlert(msgs[0], 'Validasi Gagal', 'error');
                } else {
                    alert(msgs[0]);
                }
            } else {
                if (typeof showAlert === 'function') {
                    showAlert(err.message ?? 'Terjadi kesalahan', 'Error', 'error');
                } else {
                    alert('Terjadi kesalahan server');
                }
            }
        });
    };

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function escAttr(str) {
        return String(str ?? '').replace(/'/g, "\\'");
    }

})();
</script>