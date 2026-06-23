<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Kueri Riil Data KPI dari Database
        $kpi = [
            'stock_card' => DB::table('part_numbers')->count(),
            'incoming'   => DB::table('incoming_materials')->count(),
            'mtf'        => DB::table('mtf_forms')->count(),
            'cancel'     => 0, 
        ];

        // 2. Kueri Gabungan Transaksi Terbaru (Incoming & MTF)
        // Ambil 5 data penerimaan material terakhir
        $incomings = DB::table('incoming_materials')
            ->join('materials', 'incoming_materials.material_id', '=', 'materials.id')
            ->select(
                'incoming_materials.po_number as po_number',
                DB::raw("'Incoming Material' as description"),
                'materials.material_name',
                'incoming_materials.qty',
                DB::raw("'-' as l"),
                DB::raw("'-' as w"),
                DB::raw("'-' as thk"),
                DB::raw("'-' as diameter"),
                'incoming_materials.created_at as date',
                'incoming_materials.created_at'
            )->latest('incoming_materials.created_at')->limit(5)->get();

        // Ambil 5 data pengeluaran material (MTF) terakhir
        $mtfs = DB::table('mtf_forms')
            ->join('materials', 'mtf_forms.material_id', '=', 'materials.id')
            ->select(
                'mtf_forms.pe_number as po_number',
                DB::raw("concat('Transfer to ', mtf_forms.department) as description"),
                'materials.material_name',
                'mtf_forms.qty',
                DB::raw("'-' as l"),
                DB::raw("'-' as w"),
                DB::raw("'-' as thk"),
                DB::raw("'-' as diameter"),
                'mtf_forms.tanggal as date',
                'mtf_forms.created_at'
            )->latest('mtf_forms.created_at')->limit(5)->get();

        // Gabungkan kedua jenis transaksi dan ambil 5 teratas berdasarkan waktu dibuat
        $recentTransactions = $incomings->concat($mtfs)->sortByDesc('created_at')->take(5);

        // 3. Kueri Data Grafik Dinamis untuk 6 Bulan Terakhir
        $chartLabels = [];
        $chartIncomingData = [];
        $chartMtfData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartLabels[] = $month->format('M Y');

            // Hitung jumlah transaksi incoming di bulan terkait
            $chartIncomingData[] = DB::table('incoming_materials')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();

            // Hitung jumlah transaksi mtf di bulan terkait
            $chartMtfData[] = DB::table('mtf_forms')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }

        return view('dashboard', compact('kpi', 'recentTransactions', 'chartLabels', 'chartIncomingData', 'chartMtfData'));
    }
}