<?php

namespace App\Http\Controllers;

use App\Models\MtfForm;
use App\Models\PartNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MtfFormController extends Controller
{
    public function index(Request $request)
    {
        $partNumbers = PartNumber::with(['incomingMaterial.material'])
            ->where('balance', '>', 0)
            ->get()
            ->map(function($part) {
                $incoming = $part->incomingMaterial;
                $dimensi = '-';
                if ($incoming) {
                    if ($incoming->dimensi_type === 'thickness' || $incoming->dimension_type === 'THK') {
                        $dimensi = "{$incoming->thickness} x {$incoming->width} x {$incoming->thickness_length}";
                    } elseif ($incoming->dimensi_type === 'diameter' || $incoming->dimension_type === 'Ø') {
                        $dimensi = "Ø {$incoming->diameter}";
                    }
                }
                
                return [
                    'id' => $part->id,
                    'part_number' => $part->part_number,
                    'material_name' => $incoming->material->material_name ?? '-',
                    'dimensi_string' => $dimensi,
                    'balance' => $part->balance
                ];
            });

        $query = MtfForm::with(['material', 'user']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('pe_number', 'like', "%{$search}%")
                  ->orWhere('no_drawing', 'like', "%{$search}%") // Tambah search berdasarkan no_drawing
                  ->orWhere('car_no', 'like', "%{$search}%")
                  ->orWhere('remark', 'like', "%{$search}%")
                  ->orWhereHas('material', function($m) use ($search) {
                      $m->where('material_name', 'like', "%{$search}%");
                  });
            });
        }

        $mtfForms = $query->latest()->paginate(10)->appends($request->query());

        return view('mtf-form', compact('mtfForms', 'partNumbers'));
    }

    public function store(Request $request)
    {
        // 1. Cek apakah input PE Number atau No Drawing adalah duplikat dari data sebelumnya
        $isDuplicate = false;
        if ($request->filled('pe_number') || $request->filled('no_drawing')) {
            $isDuplicate = MtfForm::checkDuplicate($request->pe_number, $request->no_drawing);
        }

        // 2. Validasi Form
        $request->validate([
            'pe_number'      => 'required|string',
            'no_drawing'     => 'required|string', // Kolom baru (diisi user)
            'part_number_id' => 'required|exists:part_numbers,id',
            'qty'            => 'required|integer|min:1',
            'department'     => 'required|in:Turning,CNC Milling,Milling Manual',
            // car_no WAJIB diisi jika $isDuplicate true
            'car_no'         => $isDuplicate ? 'required|string' : 'nullable|string',
            'remark'         => 'nullable|string',
            'tanggal'        => 'required|date',
        ], [
            // Custom error message jika validasi car_no gagal (berarti duplikat terdeteksi)
            'car_no.required' => 'Ditemukan riwayat MTF dengan PO atau No Drawing yang sama. CAR Number wajib diisi!'
        ]);

        $partNumber = PartNumber::with('incomingMaterial')->findOrFail($request->part_number_id);

        if ($request->qty > $partNumber->balance) {
            return back()->withInput()->with('error', 'Qty melebihi stok yang tersedia');
        }

        DB::beginTransaction();
        try {
            $incoming = $partNumber->incomingMaterial;
            $dimensiStr = '-';
            if ($incoming->dimensi_type === 'thickness' || $incoming->dimension_type === 'THK') {
                $dimensiStr = "{$incoming->thickness} x {$incoming->width} x " . ($incoming->thickness_length ?? $incoming->length);
            } elseif ($incoming->dimensi_type === 'diameter' || $incoming->dimension_type === 'Ø') {
                $dimensiStr = "Ø {$incoming->diameter}";
            }

            // 3. Simpan data beserta no_drawing
            MtfForm::create([
                'pe_number'      => $request->pe_number,
                'no_drawing'     => $request->no_drawing, // Simpan no drawing baru
                'part_number_id' => $partNumber->id,
                'material_id'    => $incoming->material_id,
                'dimensi'        => $dimensiStr,
                'qty'            => $request->qty,
                'department'     => $request->department,
                'car_no'         => $request->car_no,
                'remark'         => $request->remark,
                'user_id'        => Auth::id(), 
                'tanggal'        => $request->tanggal,
            ]);

            $partNumber->mtf += $request->qty;
            $partNumber->balance = $partNumber->incoming - $partNumber->issuing - $partNumber->mtf;
            $partNumber->save();

            DB::commit();
            return redirect()->route('mtf-form.index')->with('success', 'MTF Form berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    // Method API untuk diakses via Alpine.js Frontend (Mengecek duplikasi real-time)
    public function checkDuplicate(Request $request)
    {
        $peNumber = $request->pe_number;
        $noDrawing = $request->no_drawing;

        if (empty($peNumber) && empty($noDrawing)) {
            return response()->json(['is_duplicate' => false]);
        }

        $isDuplicate = MtfForm::checkDuplicate($peNumber, $noDrawing);

        return response()->json(['is_duplicate' => $isDuplicate]);
    }

    public function exportExcel(Request $request) { /* ... */ }
    public function exportPdf(Request $request) { /* ... */ }
}