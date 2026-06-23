<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan-rak');
    }

public function process(Request $request)
{
    $rackNo = $request->input('rack_no');

    // Ambil dari part_numbers yang masih available
    $items = DB::table('incoming_materials')
        ->join('materials', 'incoming_materials.material_id', '=', 'materials.id')
        ->join('part_numbers', 'incoming_materials.id', '=', 'part_numbers.incoming_material_id')
        ->select(
            'part_numbers.part_number',
            'materials.material_name',
            DB::raw('1 as qty'),
            'incoming_materials.rack_no'
        )
        ->where('part_numbers.status', 'available')
        ->where('incoming_materials.rack_no', $rackNo)
        ->get();

    if ($items->isEmpty()) {
        return response()->json([
            'status' => 'empty',
            'rack' => $rackNo,
            'message' => 'Rak ini kosong atau tidak ditemukan',
            'data' => []
        ]);
    }

    return response()->json([
        'status' => 'success',
        'rack' => $rackNo,
        'data' => $items
    ]);
}
}