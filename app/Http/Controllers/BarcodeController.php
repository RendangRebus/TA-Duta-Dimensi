<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorSVG;

class BarcodeController extends Controller
{
    private function getRacks()
    {
        $racks = [];
        for ($i = 1; $i <= 35; $i++) {
            $racks[] = 'RN' . str_pad($i, 2, '0', STR_PAD_LEFT);
        }
        return $racks;
    }

    public function index(Request $request)
    {
        $racks = $this->getRacks();
        $selectedRack = $request->input('rack_no');
        $previewBarcode = null;

        if ($selectedRack) {
            $generator = new BarcodeGeneratorSVG();
            // Format CODE128, isi HANYA kode rack
            $previewBarcode = $generator->getBarcode($selectedRack, $generator::TYPE_CODE_128, 2, 60, 'black');
        }

        return view('barcode-admin', compact('racks', 'selectedRack', 'previewBarcode'));
    }

    public function printAll()
    {
        $racks = $this->getRacks();
        $generator = new BarcodeGeneratorSVG();
        $barcodes = [];

        foreach ($racks as $rack) {
            $barcodes[$rack] = $generator->getBarcode($rack, $generator::TYPE_CODE_128, 2, 50, 'black');
        }

        return view('barcode-print', compact('barcodes'));
    }
}