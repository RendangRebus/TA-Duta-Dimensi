<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\PartListExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PartListInventoryController extends Controller
{
    private function getInventoryQuery(Request $request)
    {
        // JOIN ke tabel part_numbers karena material fisik ada di sana
        $query = DB::table('incoming_materials')
            ->join('materials', 'incoming_materials.material_id', '=', 'materials.id')
            ->join('part_numbers', 'incoming_materials.id', '=', 'part_numbers.incoming_material_id')
            ->select(
                'incoming_materials.serial_number',
                'part_numbers.part_number as p_n',
                'materials.material_name',
                
                // PERBAIKAN 1: Menyesuaikan nama kolom 'dimensi_type' dan mengubah valuenya agar cocok dengan Blade
                DB::raw("CASE 
                    WHEN incoming_materials.dimensi_type = 'thickness' THEN 'THK' 
                    WHEN incoming_materials.dimensi_type = 'diameter' THEN 'Ø' 
                    ELSE '-' 
                END as dimension_type"),
                
                'incoming_materials.thickness',
                'incoming_materials.width',
                
                // PERBAIKAN 2: Menyesuaikan nama kolom 'thickness_length' menjadi 'length'
                'incoming_materials.thickness_length as length',
                
                'incoming_materials.diameter',
                DB::raw('1 as qty'), // 1 baris P/N = 1 item utuh
                'incoming_materials.rack_no'
            )
            // Hanya tampilkan material yang masih utuh di rak
            ->where('part_numbers.status', 'available'); 

        // Logika Filter R/N (Rack Number)
        if ($request->filled('rack_no') && $request->rack_no !== 'ALL') {
            $query->where('incoming_materials.rack_no', $request->rack_no);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->getInventoryQuery($request);
        
        $inventories = $query->paginate(33)->appends($request->query());

        return view('part-list-inventory', compact('inventories'));
    }

    public function exportExcel(Request $request)
    {
        $query = $this->getInventoryQuery($request);
        $data = $query->get();
        
        return Excel::download(new PartListExport($data), 'part_list_inventory_' . date('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = $this->getInventoryQuery($request);
        $inventories = $query->get();
        
        $pdf = Pdf::loadView('exports.inventory-pdf', compact('inventories'))->setPaper('a4', 'landscape');
        return $pdf->download('part_list_inventory_' . date('Ymd') . '.pdf');
    }
}