<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncomingMaterial;
use App\Models\SplitMaterial;
use App\Models\PartNumber;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SplitMaterialController extends Controller
{
    public function index()
    {
        $incomingMaterials = IncomingMaterial::with('material')->latest()->get();

        $formattedMaterials = $incomingMaterials->map(function($item) {
            $isBulat = ($item->dimensi_type === 'diameter' || $item->diameter > 0);
            $dimString = $isBulat
                ? "Ø{$item->diameter}X{$item->diameter_length}"
                : "{$item->thickness}X{$item->width}X{$item->thickness_length}";

            return [
                'id'               => $item->id,
                'sn'               => $item->serial_number ?? '-',
                'material_code'    => $item->material_id ?? '-',
                'name'             => $item->material->material_name ?? 'Unknown',
                'dimensi_type'     => $item->dimensi_type ?? 'thickness',
                'qty'              => 1,
                'diameter'         => $item->diameter ?? 0,
                'diameter_length'  => $item->diameter_length ?? 0,
                'thickness'        => $item->thickness ?? 0,
                'width'            => $item->width ?? 0,
                'thickness_length' => $item->thickness_length ?? 0,
            ];
        });

        return view('split-material', compact('formattedMaterials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incoming_material_id' => 'required|exists:incoming_materials,id',
            'split_method'         => 'required|string',
            'cut_value'            => 'required|numeric|min:1',
            'cut_qty'              => 'required|integer|min:1',
            'remnant'              => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $incoming = IncomingMaterial::findOrFail($validated['incoming_material_id']);

            // ============================================================
            // GENERATE P/N SPLIT PROFESIONAL
            // Format: [SN INDUK]-S[urutan split ke-berapa]
            // Contoh: SN-MAT0012-260617-0001-S1, -S2, dst
            // Ini lebih jelas karena terlihat P/N split adalah 
            // turunan dari S/N material induk
            // ============================================================
            $splitCount = SplitMaterial::where('incoming_material_id', $incoming->id)->count() + 1;
            $autoPartNumber = $incoming->serial_number . '-S' . $splitCount;

            // 1. Catat Histori Pemotongan
            SplitMaterial::create([
                'incoming_material_id' => $validated['incoming_material_id'],
                'part_number'          => $autoPartNumber,
                'split_method'         => $validated['split_method'],
                'cut_value'            => $validated['cut_value'],
                'cut_qty'              => $validated['cut_qty'],
                'kerf'                 => 0,
                'remnant'              => $validated['remnant'],
                'user_id'              => Auth::id(),
            ]);

            // 2. Potong stok asli otomatis
            if ($validated['split_method'] === 'length') {
                if ($incoming->dimensi_type === 'diameter') {
                    $incoming->diameter_length = $validated['remnant'];
                } else {
                    $incoming->thickness_length = $validated['remnant'];
                }
            } elseif ($validated['split_method'] === 'width') {
                $incoming->width = $validated['remnant'];
            }
            $incoming->save();

            // 3. Update status P/N terkait jadi 'split' (jika ada relasi part_numbers)
            PartNumber::where('incoming_material_id', $incoming->id)
                ->where('status', 'available')
                ->limit(1)
                ->update(['status' => 'split']);

            DB::commit();
            return response()->json([
                'status'  => 'success',
                'message' => 'Sukses! Material terpotong. P/N Baru: ' . $autoPartNumber
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}