<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncomingMaterial;

class ProcessMaterialController extends Controller
{
    public function index(Request $request)
    {
        $isSearched = $request->filled('date') && $request->filled('rack_no');
        $materials = collect(); 

        if ($isSearched) {
            $searchDate = $request->date;
            $searchRack = trim($request->rack_no); // Membersihkan spasi yang tidak sengaja terketik

            // Tarik data dengan pencarian yang lebih fleksibel/longgar
            $query = IncomingMaterial::with('material')
                ->whereDate('tanggal', $searchDate)
                ->where(function($q) use ($searchRack) {
                    $q->where('rack_no', $searchRack)
                    ->orWhere('rack_no', 'LIKE', "%{$searchRack}%")
                    ->orWhere('rack_no', 'LIKE', "%Rak {$searchRack}%");
                })
                ->latest()
                ->get(); 

            foreach ($query as $item) {
                // Memecah baris berdasarkan jumlah QTY
                $qty = $item->qty > 0 ? $item->qty : 1;
                
                for ($i = 0; $i < $qty; $i++) {
                    $clonedItem = clone $item;
                    $clonedItem->qty = 1; 
                    $materials->push($clonedItem);
                }
            }
        }

        return view('process-material', compact('materials', 'isSearched'));
    }
}