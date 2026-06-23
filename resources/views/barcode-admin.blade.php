@extends('layouts.app')
@section('title', 'Generate Barcode Rak - Admin')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-extrabold text-[#1e3a8a] tracking-tight uppercase">Generate Barcode Rak</h1>

    {{-- BAGIAN ATAS: Preview Single Barcode --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form method="GET" action="{{ route('barcode.index') }}" class="flex items-end gap-4 mb-6">
            <div>
                <label class="block text-xs font-bold uppercase mb-2">Pilih Rack Number</label>
                <select name="rack_no" class="w-64 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Rak --</option>
                    @foreach($racks as $rack)
                        <option value="{{ $rack }}" {{ $selectedRack == $rack ? 'selected' : '' }}>{{ $rack }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow">
                Generate Preview
            </button>
        </form>

        @if($previewBarcode)
            <div class="mt-8 border-t pt-8 flex flex-col items-center">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-4">Preview Barcode:</h3>
                <div class="p-6 border-2 border-dashed border-gray-400 inline-block bg-white text-center rounded">
                    <p class="text-[10px] font-bold text-gray-800 mb-2 uppercase">PT Duta Dimensi</p>
                    <div class="mb-1 flex justify-center">{!! $previewBarcode !!}</div>
                    <p class="text-lg font-black text-black tracking-widest">{{ $selectedRack }}</p>
                </div>
            </div>
        @endif
    </div>

    {{-- BAGIAN BAWAH: Tombol Print Semua --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex flex-col items-center justify-center">
        <h2 class="text-lg font-bold mb-2">Cetak Label Fisik</h2>
        <p class="text-sm text-gray-500 mb-6 text-center">Generate dan cetak seluruh barcode rak (RN01 - RN35) dalam format grid yang siap dipotong.</p>
        <a href="{{ route('barcode.print') }}" target="_blank" class="px-8 py-3 bg-gray-900 hover:bg-black text-white font-bold rounded-lg shadow-lg flex items-center gap-2">
            <i class="fas fa-print"></i> Print Semua Barcode
        </a>
    </div>
</div>
@endsection