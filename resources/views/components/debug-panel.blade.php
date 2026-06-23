{{-- ============================================================
     DEBUG PANEL - WMS Duta Dimensi
     Include di layouts/app.blade.php sebelum </body>
     Hanya aktif saat APP_DEBUG=true atau APP_ENV=local
     ============================================================ --}}

@if(config('app.debug') || app()->environment('local'))

{{-- Tombol Toggle --}}
<button id="dbg_toggle"
        title="Toggle Debug Panel"
        onclick="toggleDebugPanel()"
        class="fixed bottom-5 right-5 z-[9998] w-11 h-11 rounded-full
               bg-gray-900 text-green-400 shadow-lg border border-gray-700
               flex items-center justify-center hover:bg-gray-800 transition"
        style="font-size:18px; font-family:monospace;">
    ⚡
</button>

{{-- Panel --}}
<div id="dbg_panel"
     class="fixed bottom-20 right-5 z-[9999] w-[700px] max-w-[95vw]
            bg-gray-950 border border-gray-700 rounded-xl shadow-2xl
            flex flex-col overflow-hidden transition-all duration-300"
     style="height:420px; display:none;">

    {{-- ── Tab Bar ── --}}
    <div class="flex items-center bg-gray-900 border-b border-gray-700 shrink-0 px-2 pt-2 gap-1">

        <button onclick="switchTab('network')" id="tab_network"
                class="dbg-tab active px-4 py-2 text-xs font-semibold rounded-t-md transition">
            🌐 Network
        </button>

        <button onclick="switchTab('console')" id="tab_console"
                class="dbg-tab px-4 py-2 text-xs font-semibold rounded-t-md transition">
            🖥 Console
        </button>

        <button onclick="switchTab('laravel')" id="tab_laravel"
                class="dbg-tab px-4 py-2 text-xs font-semibold rounded-t-md transition">
            🐘 Laravel
        </button>

        {{-- spacer --}}
        <div class="flex-1"></div>

        {{-- Badge error count --}}
        <span id="dbg_err_badge"
              class="hidden bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full mr-2">
            0
        </span>

        {{-- Clear --}}
        <button onclick="clearDebugPanel()"
                class="text-gray-500 hover:text-gray-300 text-xs px-2 py-1 transition mr-1">
            Clear
        </button>

        {{-- Close --}}
        <button onclick="toggleDebugPanel()"
                class="text-gray-500 hover:text-red-400 text-lg leading-none px-1 transition mb-1">
            ×
        </button>
    </div>

    {{-- ── Filter bar ── --}}
    <div class="bg-gray-900 border-b border-gray-800 px-3 py-1.5 flex items-center gap-2 shrink-0">
        <input id="dbg_filter"
               type="text"
               placeholder="Filter URL / log..."
               oninput="filterDebug(this.value)"
               class="flex-1 bg-gray-800 border border-gray-700 rounded px-2 py-1
                      text-xs text-gray-300 placeholder-gray-600
                      focus:outline-none focus:border-cyan-600">
        <span id="dbg_req_count" class="text-[10px] text-gray-600">0 requests</span>
    </div>

    {{-- ── Content ── --}}

    {{-- Network Tab --}}
    <div id="tab_content_network" class="flex-1 overflow-y-auto">
        <table class="w-full text-[11px]" id="dbg_network_table">
            <thead class="sticky top-0 bg-gray-900 z-10">
                <tr class="text-gray-500 border-b border-gray-800">
                    <th class="px-3 py-1.5 text-left w-8">#</th>
                    <th class="px-3 py-1.5 text-left">Method</th>
                    <th class="px-3 py-1.5 text-left">URL</th>
                    <th class="px-3 py-1.5 text-center w-16">Status</th>
                    <th class="px-3 py-1.5 text-right w-16">Time</th>
                    <th class="px-3 py-1.5 text-right w-16">Size</th>
                </tr>
            </thead>
            <tbody id="dbg_network_body">
                <tr>
                    <td colspan="6" class="px-3 py-8 text-center text-gray-600">
                        Menunggu request...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Console Tab --}}
    <div id="tab_content_console" class="flex-1 overflow-y-auto hidden p-2 space-y-0.5 font-mono"
         id="dbg_console_body">
    </div>

    {{-- Laravel Tab --}}
    <div id="tab_content_laravel" class="flex-1 overflow-y-auto hidden">
        <div id="dbg_laravel_body" class="p-3 space-y-1 font-mono text-[11px]">
            <p class="text-gray-600">Klik "Refresh Log" untuk memuat log terbaru.</p>
        </div>
        <div class="sticky bottom-0 bg-gray-950 border-t border-gray-800 px-3 py-2">
            <button onclick="loadLaravelLog()"
                    class="text-xs bg-gray-800 hover:bg-gray-700 text-gray-300
                           px-3 py-1.5 rounded transition">
                🔄 Refresh Log
            </button>
        </div>
    </div>

    {{-- ── Status bar ── --}}
    <div class="bg-gray-900 border-t border-gray-800 px-3 py-1 flex items-center gap-3
                text-[10px] text-gray-600 shrink-0">
        <span id="dbg_status">Ready</span>
        <span class="flex-1"></span>
        <span id="dbg_env_badge"
              class="px-2 py-0.5 rounded font-bold
                     {{ app()->environment('local') ? 'bg-yellow-900 text-yellow-400' : 'bg-red-900 text-red-400' }}">
            {{ strtoupper(app()->environment()) }}
        </span>
        <span class="text-gray-700">{{ config('app.name') }}</span>
    </div>

</div>

<style>
    /* Tab styles */
    .dbg-tab {
        color: #6b7280;
        background: transparent;
        border-bottom: 2px solid transparent;
    }
    .dbg-tab:hover {
        color: #d1d5db;
    }
    .dbg-tab.active {
        color: #22d3ee;
        border-bottom: 2px solid #22d3ee;
        background: rgba(34, 211, 238, 0.05);
    }

    /* Network row hover */
    #dbg_network_body tr:hover td {
        background: rgba(255,255,255,0.03);
    }

    /* Scrollbar dark */
    #dbg_panel ::-webkit-scrollbar { width: 4px; height: 4px; }
    #dbg_panel ::-webkit-scrollbar-track { background: #111827; }
    #dbg_panel ::-webkit-scrollbar-thumb { background: #374151; border-radius: 2px; }

    /* Status badge */
    .dbg-status-2xx { color: #34d399; }
    .dbg-status-3xx { color: #60a5fa; }
    .dbg-status-4xx { color: #f87171; }
    .dbg-status-5xx { color: #fb923c; }
    .dbg-status-pending { color: #9ca3af; }

    /* Console log level colors */
    .dbg-log-error { background: rgba(239,68,68,0.1); color: #f87171; border-left: 2px solid #ef4444; }
    .dbg-log-warn  { background: rgba(245,158,11,0.1); color: #fbbf24; border-left: 2px solid #f59e0b; }
    .dbg-log-info  { background: transparent; color: #9ca3af; border-left: 2px solid #374151; }
    .dbg-log-log   { background: transparent; color: #6b7280; border-left: 2px solid #1f2937; }
</style>

<script>
(function () {

    // ── State ──────────────────────────────────────────────────────
    let networkLog   = [];  // semua request
    let consoleLog   = [];  // semua console entry
    let reqCounter   = 0;
    let errCount     = 0;
    let activeTab    = 'network';
    let filterVal    = '';
    let panelVisible = false;

    // ── Toggle panel ───────────────────────────────────────────────
    window.toggleDebugPanel = function () {
        panelVisible = !panelVisible;
        const panel = document.getElementById('dbg_panel');
        panel.style.display = panelVisible ? 'flex' : 'none';
        if (panelVisible) renderCurrentTab();
    };

    // ── Switch tab ─────────────────────────────────────────────────
    window.switchTab = function (tab) {
        activeTab = tab;
        ['network', 'console', 'laravel'].forEach(t => {
            document.getElementById(`tab_${t}`).classList.toggle('active', t === tab);
            document.getElementById(`tab_content_${t}`).classList.toggle('hidden', t !== tab);
        });
        renderCurrentTab();
    };

    // ── Clear ──────────────────────────────────────────────────────
    window.clearDebugPanel = function () {
        networkLog = [];
        consoleLog = [];
        reqCounter = 0;
        errCount   = 0;
        updateErrBadge();
        renderCurrentTab();
        setStatus('Cleared');
    };

    // ── Filter ─────────────────────────────────────────────────────
    window.filterDebug = function (val) {
        filterVal = val.toLowerCase();
        renderCurrentTab();
    };

    // ── Render ─────────────────────────────────────────────────────
    function renderCurrentTab() {
        if (activeTab === 'network') renderNetwork();
        if (activeTab === 'console') renderConsole();
    }

    function renderNetwork() {
        const tbody = document.getElementById('dbg_network_body');
        const countEl = document.getElementById('dbg_req_count');

        const filtered = networkLog.filter(r =>
            !filterVal || r.url.toLowerCase().includes(filterVal)
        );

        if (countEl) countEl.textContent = `${filtered.length} requests`;

        if (!filtered.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-3 py-8 text-center text-gray-600">
                ${networkLog.length ? 'Tidak ada hasil untuk filter ini' : 'Menunggu request...'}
            </td></tr>`;
            return;
        }

        tbody.innerHTML = filtered.map(r => {
            const statusClass = r.status >= 500 ? 'dbg-status-5xx'
                              : r.status >= 400 ? 'dbg-status-4xx'
                              : r.status >= 300 ? 'dbg-status-3xx'
                              : r.status >= 200 ? 'dbg-status-2xx'
                              : 'dbg-status-pending';

            const urlShort = r.url.replace(window.location.origin, '');
            const time  = r.duration != null ? `${r.duration}ms` : '—';
            const size  = r.size != null ? formatBytes(r.size) : '—';
            const meth  = r.method ?? 'GET';
            const methColor = meth === 'POST'   ? 'text-yellow-400'
                            : meth === 'DELETE' ? 'text-red-400'
                            : meth === 'PUT'    ? 'text-blue-400'
                            : 'text-gray-400';

            return `
            <tr class="border-b border-gray-900 cursor-pointer"
                onclick="expandRow(${r.id})" title="${escH(r.url)}">
                <td class="px-3 py-1.5 text-gray-600">${r.id}</td>
                <td class="px-3 py-1.5 font-bold ${methColor}">${meth}</td>
                <td class="px-3 py-1.5 text-gray-300 max-w-[260px] truncate">${escH(urlShort)}</td>
                <td class="px-3 py-1.5 text-center font-mono font-bold ${statusClass}">
                    ${r.status ?? '…'}
                </td>
                <td class="px-3 py-1.5 text-right text-gray-500 font-mono">${time}</td>
                <td class="px-3 py-1.5 text-right text-gray-500 font-mono">${size}</td>
            </tr>
            ${r.expanded ? renderRowDetail(r) : ''}
            `;
        }).join('');
    }

    function renderRowDetail(r) {
        let respPreview = '';
        if (r.responseText) {
            try {
                const parsed = JSON.parse(r.responseText);
                respPreview = JSON.stringify(parsed, null, 2);
            } catch {
                respPreview = r.responseText.slice(0, 500);
            }
        }
        return `
        <tr class="bg-gray-900">
            <td colspan="6" class="px-4 py-3">
                <div class="text-[10px] text-gray-500 mb-1 font-semibold uppercase tracking-wide">URL</div>
                <div class="text-[11px] text-cyan-400 mb-3 break-all">${escH(r.url)}</div>
                ${respPreview ? `
                <div class="text-[10px] text-gray-500 mb-1 font-semibold uppercase tracking-wide">Response</div>
                <pre class="text-[10px] text-gray-300 bg-gray-950 rounded p-2 overflow-x-auto max-h-32">${escH(respPreview)}</pre>
                ` : ''}
            </td>
        </tr>`;
    }

    window.expandRow = function (id) {
        const req = networkLog.find(r => r.id === id);
        if (req) { req.expanded = !req.expanded; renderNetwork(); }
    };

    function renderConsole() {
        const body = document.getElementById('tab_content_console');
        const filtered = consoleLog.filter(e =>
            !filterVal || e.msg.toLowerCase().includes(filterVal)
        );
        if (!filtered.length) {
            body.innerHTML = `<p class="text-gray-600 text-[11px] p-4 font-mono">
                ${consoleLog.length ? 'Tidak ada hasil' : 'Belum ada console output...'}
            </p>`;
            return;
        }
        body.innerHTML = filtered.map(e => `
            <div class="dbg-log-${e.level} px-3 py-1 text-[11px] font-mono rounded mb-0.5">
                <span class="text-gray-600 mr-2 select-none">${e.time}</span>
                ${escH(e.msg)}
            </div>
        `).join('');
        body.scrollTop = body.scrollHeight;
    }

    // ── Laravel Log ────────────────────────────────────────────────
    window.loadLaravelLog = function () {
        const body = document.getElementById('dbg_laravel_body');
        body.innerHTML = '<p class="text-gray-600">Memuat log...</p>';

        fetch('{{ route("debug.log") }}', {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': getToken() },
            credentials: 'same-origin',
        })
        .then(r => r.json())
        .then(data => {
            if (!data.lines || !data.lines.length) {
                body.innerHTML = '<p class="text-gray-600">Log kosong.</p>';
                return;
            }
            body.innerHTML = data.lines.map(line => {
                const isErr  = /error|exception|critical/i.test(line);
                const isWarn = /warning|deprecated/i.test(line);
                const color  = isErr ? 'text-red-400' : isWarn ? 'text-yellow-400' : 'text-gray-400';
                return `<div class="${color} border-b border-gray-900 py-0.5 break-all">${escH(line)}</div>`;
            }).join('');
        })
        .catch(() => {
            body.innerHTML = `<p class="text-red-500">
                Gagal memuat log. Tambahkan route debug.log dulu (lihat petunjuk di bawah panel).
            </p>`;
        });
    };

    // ── Intercept XHR ─────────────────────────────────────────────
    const OrigXHR = window.XMLHttpRequest;
    function PatchedXHR() {
        const xhr   = new OrigXHR();
        const entry = { id: ++reqCounter, method: 'XHR', url: '', status: null,
                        duration: null, size: null, responseText: '', expanded: false };
        networkLog.push(entry);

        const origOpen = xhr.open.bind(xhr);
        xhr.open = function (method, url) {
            entry.method = method;
            entry.url    = url;
            return origOpen(method, url);
        };

        const origSend = xhr.send.bind(xhr);
        xhr.send = function (body) {
            const t0 = performance.now();
            xhr.addEventListener('loadend', () => {
                entry.status       = xhr.status;
                entry.duration     = Math.round(performance.now() - t0);
                entry.size         = (xhr.response ?? '').length;
                entry.responseText = xhr.responseText?.slice(0, 2000) ?? '';
                if (xhr.status >= 400) bumpErr();
                setStatus(`${entry.method} ${entry.url.split('/').pop()} → ${entry.status}`);
                if (panelVisible && activeTab === 'network') renderNetwork();
            });
            return origSend(body);
        };
        return xhr;
    }
    PatchedXHR.prototype = OrigXHR.prototype;
    window.XMLHttpRequest = PatchedXHR;

    // ── Intercept fetch ────────────────────────────────────────────
    const origFetch = window.fetch;
    window.fetch = function (input, init = {}) {
        const url    = typeof input === 'string' ? input : input.url;
        const method = (init.method ?? 'GET').toUpperCase();
        const entry  = { id: ++reqCounter, method, url, status: null,
                         duration: null, size: null, responseText: '', expanded: false };
        networkLog.push(entry);

        const t0 = performance.now();
        return origFetch(input, init).then(async res => {
            entry.status   = res.status;
            entry.duration = Math.round(performance.now() - t0);
            const clone    = res.clone();
            const text     = await clone.text().catch(() => '');
            entry.size     = text.length;
            entry.responseText = text.slice(0, 2000);
            if (res.status >= 400) bumpErr();
            setStatus(`${method} ${url.split('/').pop()} → ${res.status}`);
            if (panelVisible && activeTab === 'network') renderNetwork();
            return res;
        }).catch(err => {
            entry.status = 'ERR';
            entry.responseText = String(err);
            bumpErr();
            if (panelVisible && activeTab === 'network') renderNetwork();
            throw err;
        });
    };

    // ── Intercept console ──────────────────────────────────────────
    ['log', 'info', 'warn', 'error'].forEach(level => {
        const orig = console[level].bind(console);
        console[level] = function (...args) {
            orig(...args);
            const msg = args.map(a => {
                try { return typeof a === 'object' ? JSON.stringify(a) : String(a); }
                catch { return String(a); }
            }).join(' ');
            consoleLog.push({
                level : level === 'log' ? 'log' : level,
                msg,
                time  : new Date().toLocaleTimeString('id-ID'),
            });
            if (level === 'error') bumpErr();
            if (panelVisible && activeTab === 'console') renderConsole();
        };
    });

    // ── Helpers ────────────────────────────────────────────────────
    function bumpErr() {
        errCount++;
        updateErrBadge();
    }

    function updateErrBadge() {
        const badge = document.getElementById('dbg_err_badge');
        if (!badge) return;
        if (errCount > 0) {
            badge.textContent = errCount;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    function setStatus(msg) {
        const el = document.getElementById('dbg_status');
        if (el) el.textContent = msg;
    }

    function formatBytes(n) {
        if (n < 1024) return `${n} B`;
        if (n < 1024 * 1024) return `${(n / 1024).toFixed(1)} kB`;
        return `${(n / 1024 / 1024).toFixed(1)} MB`;
    }

    function escH(s) {
        return String(s ?? '')
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function getToken() {
        const m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.content : '';
    }

    // Keyboard shortcut: Ctrl+Shift+D
    document.addEventListener('keydown', e => {
        if (e.ctrlKey && e.shiftKey && e.key === 'D') toggleDebugPanel();
    });

})();
</script>

@endif