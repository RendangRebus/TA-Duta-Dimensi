<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\Supplier;
use App\Models\IncomingMaterial;
use App\Models\PartNumber;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IncomingMaterialController extends Controller
{
    public function index()
    {
        $materials = Material::all();
        
        $suppliers = Supplier::all()->map(function($supplier) {
            $supplier->po_history = IncomingMaterial::where('supplier_id', $supplier->id)
                                        ->pluck('po_number')
                                        ->unique()
                                        ->values()
                                        ->toArray();
            return $supplier;
        });

        $incomings = IncomingMaterial::with(['material', 'supplier', 'user', 'partNumbers'])
                        ->latest()
                        ->paginate(10);

        return view('incoming-material', compact('materials', 'suppliers', 'incomings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'           => 'required|date',
            'material_id'       => 'required|exists:materials,id',
            'po_number'         => 'required|string',
            'supplier_id'       => 'required|exists:suppliers,id',
            'precision_oil_gas' => 'required|in:precision,oil_gas',
            'dimensi_type'      => 'nullable|in:diameter,thickness',
            'qty'               => 'required|integer|min:1',
            'unit'              => 'required|string',
            'rack_no'           => 'required|string',
        ]);

        $material = Material::findOrFail($request->material_id);

        DB::beginTransaction();
        try {
            $tanggalFormat = Carbon::parse($request->tanggal)->format('ymd');
            $kodeMaterial  = 'MAT' . str_pad($material->id, 4, '0', STR_PAD_LEFT);

            $countToday = IncomingMaterial::where('material_id', $request->material_id)
                            ->whereDate('tanggal', $request->tanggal)
                            ->lockForUpdate()
                            ->count() + 1;
            $urutan = str_pad($countToday, 4, '0', STR_PAD_LEFT);

            $serialNumber = 'SN-' . $kodeMaterial . '-' . $tanggalFormat . '-' . $urutan;

            $dataToSave = [
                'serial_number'     => $serialNumber,
                'user_id'           => Auth::id(),
                'tanggal'           => $request->tanggal,
                'material_id'       => $request->material_id,
                'po_number'         => $request->po_number,
                'supplier_id'       => $request->supplier_id,
                'precision_oil_gas' => $request->precision_oil_gas,
                'dimensi_type'      => $request->dimensi_type,
                'qty'               => $request->qty,
                'unit'              => $request->unit,
                'rack_no'           => $request->rack_no,
                'price'             => $request->price ?? 0,
            ];

            if ($request->dimensi_type === 'diameter') {
                $dataToSave['diameter']        = $request->diameter;
                $dataToSave['diameter_length'] = $request->diameter_length;
                $dataToSave['diameter_uom']    = $request->diameter_uom;
            } elseif ($request->dimensi_type === 'thickness') {
                $dataToSave['thickness']        = $request->thickness;
                $dataToSave['width']            = $request->width;
                $dataToSave['thickness_length'] = $request->thickness_length;
                $dataToSave['thickness_uom']    = $request->thickness_uom;
            }

            $incoming = IncomingMaterial::create($dataToSave);

            $lastPartNumber = PartNumber::where('part_number', 'like', 'PN-' . $kodeMaterial . '-%')
                                ->orderByDesc('id')
                                ->first();

            $startSeq = 1;
            if ($lastPartNumber) {
                $lastSeq = (int) substr($lastPartNumber->part_number, -5);
                $startSeq = $lastSeq + 1;
            }

            for ($i = 0; $i < $request->qty; $i++) {
                $seq = str_pad($startSeq + $i, 5, '0', STR_PAD_LEFT);
                $partNumber = 'PN-' . $kodeMaterial . '-' . $tanggalFormat . '-' . $seq;

                PartNumber::create([
                    'incoming_material_id' => $incoming->id,
                    'part_number'           => $partNumber,
                    'status'                => 'available',
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Data Material berhasil di Tambah!!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal'           => 'required|date',
            'material_id'       => 'required|exists:materials,id',
            'po_number'         => 'required|string',
            'supplier_id'       => 'required|exists:suppliers,id',
            'precision_oil_gas' => 'required|in:precision,oil_gas',
            'dimensi_type'      => 'nullable|in:diameter,thickness',
            'qty'               => 'required|integer|min:1',
            'unit'              => 'required|string',
            'rack_no'           => 'required|string',
        ]);

        $incoming = IncomingMaterial::findOrFail($id);

        $dataToUpdate = [
            'tanggal'           => $request->tanggal,
            'material_id'       => $request->material_id,
            'po_number'         => $request->po_number,
            'supplier_id'       => $request->supplier_id,
            'precision_oil_gas' => $request->precision_oil_gas,
            'dimensi_type'      => $request->dimensi_type,
            'qty'               => $request->qty,
            'unit'              => $request->unit,
            'rack_no'           => $request->rack_no,
            'price'             => $request->price ?? 0,
        ];

        if ($request->dimensi_type === 'diameter') {
            $dataToUpdate['diameter']        = $request->diameter;
            $dataToUpdate['diameter_length'] = $request->diameter_length;
            $dataToUpdate['diameter_uom']    = $request->diameter_uom;

            $dataToUpdate['thickness']        = null;
            $dataToUpdate['width']            = null;
            $dataToUpdate['thickness_length'] = null;
            $dataToUpdate['thickness_uom']    = null;
        } elseif ($request->dimensi_type === 'thickness') {
            $dataToUpdate['thickness']        = $request->thickness;
            $dataToUpdate['width']            = $request->width;
            $dataToUpdate['thickness_length'] = $request->thickness_length;
            $dataToUpdate['thickness_uom']    = $request->thickness_uom;

            $dataToUpdate['diameter']        = null;
            $dataToUpdate['diameter_length'] = null;
            $dataToUpdate['diameter_uom']    = null;
        } else {
            $dataToUpdate['diameter'] = null; $dataToUpdate['diameter_length'] = null; $dataToUpdate['diameter_uom'] = null;
            $dataToUpdate['thickness'] = null; $dataToUpdate['width'] = null; $dataToUpdate['thickness_length'] = null; $dataToUpdate['thickness_uom'] = null;
        }

        $incoming->update($dataToUpdate);

        return redirect()->back()->with('success', 'Data Incoming Material berhasil diupdate!');
    }

    public function destroy($id)
    {
        $incoming = IncomingMaterial::findOrFail($id);
        $incoming->delete();
        return redirect()->back()->with('success', 'Data Incoming Material berhasil dihapus!');
    }
}