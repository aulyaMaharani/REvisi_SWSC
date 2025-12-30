<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\JenisSampah;
use App\Models\Nasabah;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $data_sampah = JenisSampah::all();
        return view('Transaksi.index', compact('data_sampah'));
    }

    /**
     * Fungsi ini dipanggil saat tombol "Simpan" di halaman Tunai/Transfer diklik
     */
    public function store(Request $request)
    {
        $validatedData = $request->session()->get('data_transaksi_sementara');

        if (!$validatedData) {
            return redirect()->route('laporan.penimbangan')
                ->with('error', 'Sesi transaksi hilang, mohon ulangi.');
        }

        // Tentukan jenis pembayaran berdasarkan tombol yang diklik atau data session
        // Kita tambahkan pengecekan agar status transfer tidak tertukar tunai
        $method = $request->input('payment_method', 'pembayaran_tunai'); 
        $validatedData['action'] = $method;

        return $this->_processTransactionSave($request, $validatedData);
    }

    // ... (bagian atas controller sama)

    public function simpanAwal(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'telp' => 'required|string|max:15',
            'alamat' => 'nullable|string|max:255',
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id', // Validasi ID Jenis Sampah
            'berat' => 'required|numeric|min:0.01',
            'total_nominal' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            $nasabah = Nasabah::firstOrNew(['nomor_telepon' => $validatedData['telp']]);
            if (!$nasabah->exists) {
                $nasabah->nama_lengkap = $validatedData['nama'];
                $nasabah->alamat = $validatedData['alamat'];
                $nasabah->saldo_awal = 0;
                $nasabah->total_berat_kg = 0;
            }
            $nasabah->total_berat_kg += $validatedData['berat'];
            $nasabah->save();

            // Simpan Data Transaksi Awal dengan status PENDING
            Transaksi::create([
                'nasabah_id' => $nasabah->id,
                'nama_nasabah' => $nasabah->nama_lengkap,
                'nomor_telepon' => $nasabah->nomor_telepon,
                'alamat_nasabah' => $nasabah->alamat,
                'jenis_sampah_id' => $validatedData['jenis_sampah_id'], // Pastikan tersimpan
                'berat_kg' => $validatedData['berat'],
                'nominal_tabungan' => $validatedData['total_nominal'],
                'tipe_transaksi' => 'pending',
                'status' => 'pending',
                'tanggal_transaksi' => now(),
            ]);

            DB::commit();
            return redirect()->route('laporan.penimbangan')
                ->with('success', 'Transaksi berhasil disimpan. Silakan pilih Tabung atau Bayar.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

// ... (sisa fungsi _processTransactionSave, konfirmasiTunai, dll tetap sama)

    /**
     * PERBAIKAN UTAMA: Menggunakan UPDATE, bukan CREATE
     */
    private function _processTransactionSave(Request $request, array $validatedData)
    {
        DB::beginTransaction();
        try {
            // Ambil ID dari Form (Request) atau dari Session
            $transaksiId = $request->input('transaksi_id') ?? ($validatedData['transaksi_id'] ?? null);
            
            $transaksi = Transaksi::find($transaksiId);

            if (!$transaksi) {
                throw new \Exception("Data transaksi asal tidak ditemukan (ID: " . $transaksiId . ")");
            }

            // Lanjut proses update...
            $aksi = $request->input('payment_method') ?? ($validatedData['action'] ?? 'pembayaran_tunai');
            
            $transaksi->status = 'dibayar';
            $transaksi->tipe_transaksi = $aksi;
            $transaksi->save();

            DB::commit();
            $request->session()->forget('data_transaksi_sementara');

            return redirect()->route('laporan.penimbangan')
                ->with('success', 'Pembayaran berhasil dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('laporan.penimbangan')->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function konfirmasiTunai(Request $request)
    {
        if (!$request->session()->has('data_transaksi_sementara')) {
            return redirect()->route('laporan.penimbangan')->with('error', 'Sesi habis.');
        }
        $transaksiData = $request->session()->get('data_transaksi_sementara');
        return view('Transaksi.tunai', compact('transaksiData'));
    }

    public function konfirmasiTransfer(Request $request)
    {
        if (!$request->session()->has('data_transaksi_sementara')) {
            return redirect()->route('laporan.penimbangan')->with('error', 'Sesi habis.');
        }

        $transaksiData = $request->session()->get('data_transaksi_sementara');
        $nasabah = Nasabah::where('nomor_telepon', $transaksiData['telp'])->first();

        if (!$nasabah || empty($nasabah->nomor_rekening)) {
            return redirect()->route('laporan.penimbangan')
                ->with('error', 'Nasabah belum memiliki nomor rekening di profilnya.');
        }

        return view('Transaksi.transfer', [
            'transaksiData' => $transaksiData,
            'nasabah' => $nasabah
        ]);
    }
}