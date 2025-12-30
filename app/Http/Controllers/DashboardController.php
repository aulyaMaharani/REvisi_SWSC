<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nasabah;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNasabah = Nasabah::count();
        $totalSampah = Transaksi::sum('berat_kg');
        $totalLaporan = Transaksi::count();

        // LOGIKA BARU:
        // orderBy('created_at', 'desc') -> Supaya yang paling baru di atas
        // take(5) -> Membatasi hanya 5 baris saja
        $transaksiTerbaru = Transaksi::orderBy('created_at', 'desc')
                                    ->take(5) 
                                    ->get();

        return view('Halaman_Utama.index', compact(
            'totalNasabah', 
            'totalSampah', 
            'totalLaporan', 
            'transaksiTerbaru'
        ));
    }
}