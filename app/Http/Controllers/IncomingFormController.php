<?php

namespace App\Http\Controllers;

use App\Models\IncomingMaterial; 
use Illuminate\Http\Request;

class IncomingFormController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN: Tambahkan 'user' dan 'partNumbers' ke dalam relasi
        $query = IncomingMaterial::with(['material', 'supplier', 'user', 'partNumbers']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $incomings = $query->latest()->get();

        return view('incoming-form', compact('incomings'));
    }
}