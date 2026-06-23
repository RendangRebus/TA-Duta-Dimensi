<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncomingMaterial;
use App\Models\SplitMaterial;
use App\Models\Material;

class StockCardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua master material untuk isi dropdown
        $masterMaterials = Material::orderBy('material_name', 'asc')->get();
        $stocks = [];

        // Hanya jalankan jika user sudah memilih material dari dropdown
        if ($request->has('material_id') && $request->material_id != '') {
            
            $incomingMaterials = IncomingMaterial::with(['material', 'user'])
                ->where('material_id', $request->material_id)
                ->latest()
                ->get();

            // Petakan histori pemotongan
            $stocks = $incomingMaterials->map(function ($item) {
                $isBulat = ($item->dimensi_type === 'diameter' || $item->diameter > 0);

                $splits = SplitMaterial::where('incoming_material_id', $item->id)
                                       ->orderBy('created_at', 'asc')
                                       ->get();

                // Hitung Dimensi Awal
                $totalPotonganLength = $splits->where('split_method', 'length')->sum('cut_value');
                $totalPotonganWidth = $splits->where('split_method', 'width')->sum('cut_value');

                $initialLength = ($isBulat ? $item->diameter_length : $item->thickness_length) + $totalPotonganLength;
                $initialWidth = $item->width + $totalPotonganWidth;

                $incomingDim = $isBulat ? "Ø{$item->diameter} x {$initialLength}" 
                                        : "{$item->thickness} x {$initialWidth} x {$initialLength}";

                $history = [];

                // Baris 1: Penerimaan
                $history[] = [
                    'no' => 1,
                    'date' => \Carbon\Carbon::parse($item->tanggal)->format('d M Y'),
                    'incoming' => $incomingDim,
                    'issuing' => '-',
                    'mtf' => '-',
                    'balance' => $incomingDim,
                    'remark' => 'Initial Stock'
                ];

                // Baris berikutnya: Pemotongan
                $currentL = $initialLength;
                $currentW = $initialWidth;
                $no = 2;

                foreach ($splits as $split) {
                    $cutDim = $split->split_method === 'length'
                                ? ($isBulat ? "Ø{$item->diameter} x {$split->cut_value}" : "{$item->thickness} x {$currentW} x {$split->cut_value}")
                                : "{$item->thickness} x {$split->cut_value} x {$currentL}";

                    $balDim = $split->split_method === 'length'
                                ? ($isBulat ? "Ø{$item->diameter} x {$split->remnant}" : "{$item->thickness} x {$currentW} x {$split->remnant}")
                                : "{$item->thickness} x {$split->remnant} x {$currentL}";

                    $history[] = [
                        'no' => $no++,
                        'date' => $split->created_at->format('d M Y'),
                        'incoming' => '-',
                        'issuing' => $cutDim,
                        'mtf' => '-',
                        'balance' => $balDim,
                        'remark' => 'Split ke P/N: ' . $split->part_number
                    ];

                    if ($split->split_method === 'length') $currentL = $split->remnant;
                    if ($split->split_method === 'width') $currentW = $split->remnant;
                }

                return [
                    'id' => $item->id,
                    'pn' => $item->serial_number,
                    'name' => $item->material->material_name ?? 'Unknown',
                    'qty' => $item->qty,
                    'rak' => $item->rack_no,
                    'history' => $history
                ];
            });
        }

        return view('stock-card', compact('stocks', 'masterMaterials'));
    }
}