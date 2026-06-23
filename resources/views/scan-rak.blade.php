@extends('layouts.app')
@section('title', 'Scan Barcode Rak - WMS')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight uppercase">Scan Barcode Rak</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Kamera Scanner Area --}}
        <div class="md:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-sm font-bold uppercase mb-4 text-center">Kamera Scanner</h2>
            <div id="reader" class="w-full bg-gray-50 dark:bg-gray-700 border-2 border-dashed border-gray-300 rounded overflow-hidden"></div>
            
            <div class="mt-4">
                <label class="block text-xs font-bold mb-1">Manual / Fisik Scanner Input:</label>
                <input type="text" id="manualInput" placeholder="Scan atau ketik RN01..." class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        {{-- Tabel Hasil Area --}}
        <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold mb-2 uppercase">Hasil Scan: <span id="rackResultName" class="text-blue-600">-</span></h2>
            
            <div class="overflow-x-auto mt-4">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="py-2 px-3">Part Number</th>
                            <th class="py-2 px-3">Material Name</th>
                            <th class="py-2 px-3 text-center">Qty</th>
                            <th class="py-2 px-3 text-center">Rack No</th>
                        </tr>
                    </thead>
                    <tbody id="resultTableBody">
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">Silakan scan barcode rak terlebih dahulu.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const csrfToken = '{{ csrf_token() }}';
    const resultBody = document.getElementById('resultTableBody');
    const rackLabel = document.getElementById('rackResultName');
    const manualInput = document.getElementById('manualInput');

    function fetchRackData(rackNo) {
        rackLabel.textContent = "Mencari...";
        fetch('{{ route('scan.process') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ rack_no: rackNo })
        })
        .then(response => response.json())
        .then(data => {
            rackLabel.textContent = data.rack;
            resultBody.innerHTML = '';
            
            if(data.data.length === 0) {
                resultBody.innerHTML = `<tr><td colspan="4" class="py-4 text-center text-red-500 font-bold">Rak Kosong / Tidak Ditemukan</td></tr>`;
                return;
            }

            data.data.forEach(item => {
                resultBody.innerHTML += `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2 px-3 font-mono font-bold">${item.part_number}</td>
                        <td class="py-2 px-3">${item.material_name}</td>
                        <td class="py-2 px-3 text-center font-bold">${item.qty}</td>
                        <td class="py-2 px-3 text-center">${item.rack_no}</td>
                    </tr>`;
            });
        })
        .catch(err => {
            console.error(err);
            rackLabel.textContent = "Error";
        });
    }

    // Manual / Physical Scanner Event (Listen for Enter key)
    manualInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const rackVal = this.value.trim().toUpperCase();
            if(rackVal) fetchRackData(rackVal);
            this.value = ''; // clear input after scan
        }
    });

    // Camera Scanner Initialization
    function onScanSuccess(decodedText, decodedResult) {
        // Stop scan to prevent multiple hits, wait 3 seconds before next scan
        html5QrcodeScanner.pause();
        fetchRackData(decodedText.trim().toUpperCase());
        setTimeout(() => html5QrcodeScanner.resume(), 3000);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: {width: 250, height: 100}, supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA] }, false);
    html5QrcodeScanner.render(onScanSuccess);
});
</script>
@endsection