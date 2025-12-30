<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaksi;
use App\Models\Nasabah;
use PDF;

class LaporanController extends Controller
{
    public function index()
    {
        return redirect()->route('laporan.sampah');
    }

    /* =========================
     | LAPORAN DATA SAMPAH
     ========================= */
    public function dataSampah()
    {
        $laporan_sampah = DB::table('transaksis')
            ->join('jenis_sampah', 'transaksis.jenis_sampah_id', '=', 'jenis_sampah.id')
            ->select(
                'jenis_sampah.barang',
                'jenis_sampah.harga_per_kg',
                DB::raw('SUM(transaksis.berat_kg) as total_berat'),
                DB::raw('SUM(transaksis.nominal_tabungan) as total_pendapatan')
            )
            ->groupBy('jenis_sampah.barang', 'jenis_sampah.harga_per_kg')
            ->get();

        return view('Laporan.laporan_data_sampah', compact('laporan_sampah'));
    }

    /* =========================
     | LAPORAN PENIMBANGAN
     ========================= */
    public function dataPenimbangan()
    {
        $riwayat_penimbangan = Transaksi::with('jenisSampah')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        return view('Laporan.laporan_data_penimbangan', compact('riwayat_penimbangan'));
    }

    /* =========================
     | CETAK PDF
     ========================= */
    public function cetakPenimbangan($transaksi_id)
    {
        $transaksi = Transaksi::with('jenisSampah')->findOrFail($transaksi_id);
        $pdf = PDF::loadView('Laporan.cetak_penimbangan_pdf', compact('transaksi'));
        $filename = 'Transaksi_' . $transaksi->nama_nasabah . '_' . $transaksi->id . '.pdf';
        return $pdf->download($filename);
    }

    /* =========================
     | TABUNG (INI FIX UTAMA)
     ========================= */
     public function tabung($id)
     {
         DB::beginTransaction();
         try {
             $transaksi = Transaksi::findOrFail($id);
             
             // Cari nasabah (Aulya ID 1, Milda ID 2, Imel ID 3)
             $nasabah = Nasabah::where('id', $transaksi->nasabah_id)
                               ->orWhere('nama_lengkap', $transaksi->nama_nasabah)
                               ->first();
     
             if (!$nasabah) {
                 return back()->with('error', 'Gagal: Data nasabah tidak ditemukan.');
             }
     
             // 1. Tambah Saldo Nasabah
             $nasabah->saldo_awal += abs($transaksi->nominal_tabungan);
             $nasabah->save();
     
             // 2. Update Data Transaksi (Pakai cara manual agar lebih aman)
             $transaksi->status = 'ditabung'; // Pastikan pakai tanda kutip
             $transaksi->tipe_transaksi = 'tabung';
             $transaksi->nasabah_id = $nasabah->id;
             $transaksi->save();
     
             DB::commit();
     
             session()->flash('success', 'Berhasil! Saldo ' . $nasabah->nama_lengkap . ' telah diperbarui.');
             session()->save(); 
     
             return redirect()->route('laporan.penimbangan');
     
         } catch (\Exception $e) {
             DB::rollBack();
             return back()->with('error', 'Gagal Simpan: ' . $e->getMessage());
         }
     }

    /* =========================
     | BAYAR → HALAMAN METODE
     ========================= */
     public function bayar($id)
     {
         $transaksi = Transaksi::findOrFail($id);
         
         // Simpan data ke session termasuk ID-nya agar bisa di-UPDATE nanti
         session(['data_transaksi_sementara' => [
             'transaksi_id'  => $transaksi->id, // ID ini WAJIB ada
             'nama'          => $transaksi->nama_nasabah,
             'telp'          => $transaksi->nomor_telepon,
             'berat'         => $transaksi->berat_kg,
             'total_nominal' => abs($transaksi->nominal_tabungan),
             'jenis_sampah_id' => $transaksi->jenis_sampah_id,
         ]]);
     
         return view('Transaksi.metode', compact('transaksi'));
     }
}
