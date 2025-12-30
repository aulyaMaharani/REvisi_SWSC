<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Digunakan untuk transaksi database (opsional, tapi baik untuk keuangan)
// use App\Models\PembayaranTransfer; // Asumsi Model untuk Pembayaran Transfer
// use App\Models\PembayaranTunai; // Asumsi Model untuk Pembayaran Tunai
// use App\Models\Nasabah; // Asumsi Model untuk Nasabah (jika diperlukan)

class PembayaranController extends Controller
{
    /**
     * Menampilkan halaman utama pilihan metode pembayaran (Tunai/Transfer).
     */
    public function metodeIndex()
    {
        return view('Transaksi.metode');
    }

    // =================================================================
    // LOGIKA PEMBAYARAN TUNAI
    // =================================================================

    /**
     * Menampilkan halaman form Pembayaran Tunai.
     */
    public function tunai()
    {
        return view('Transaksi.tunai'); 
    }
    
    /**
     * Memproses dan menyimpan data Pembayaran Tunai.
     * Rute yang diperlukan: Route::post('/transaksi/pembayaran/tunai', [PembayaranController::class, 'prosesTunai'])->name('pembayaran.proses.tunai');
     */
    public function prosesTunai(Request $request)
    {
        $validatedData = $request->validate([
            // Sesuaikan validasi dengan input di form Tunai Anda
            'nasabah_id' => 'required|exists:nasabahs,id', // Harus ada Nasabah ID
            'nominal' => 'required|numeric|min:1000',
        ]);
        
        try {
            // ** SIMULASI LOGIKA PENYIMPANAN **
            
            /* PembayaranTunai::create([
                'nasabah_id' => $validatedData['nasabah_id'],
                'nominal' => $validatedData['nominal'],
                'tanggal_bayar' => now(),
                // ... kolom lain
            ]);
            
            // LOGIKA LAIN: Mengurangi saldo nasabah, membuat record Mutasi Saldo, dll.
            // $nasabah = Nasabah::find($validatedData['nasabah_id']);
            // $nasabah->saldo -= $validatedData['nominal'];
            // $nasabah->save();
            */
            
        } catch (\Exception $e) {
            // Jika gagal di database
            return redirect()->back()->with('error', 'Gagal memproses Pembayaran Tunai: ' . $e->getMessage());
        }

        return redirect()->route('transaksi')->with('success', 'Pembayaran Tunai sebesar Rp ' . number_format($validatedData['nominal']) . ' berhasil diproses.');
    }


    // =================================================================
    // LOGIKA PEMBAYARAN TRANSFER
    // =================================================================

    /**
     * Menampilkan halaman form Pembayaran Transfer (Sesuai image_5220dd.png).
     */
    public function transfer()
    {
        return view('Transaksi.transfer'); 
    }
    
    /**
     * Memproses dan menyimpan data Pembayaran Transfer dari form.
     * Rute yang diperlukan: Route::post('/transaksi/pembayaran/transfer', [PembayaranController::class, 'prosesTransfer'])->name('pembayaran.proses.transfer');
     */
    public function prosesTransfer(Request $request)
    {
        // Pastikan Anda sudah mengimpor Model di bagian atas file:
        // use App\Models\PembayaranTransfer; 
        // use App\Models\Nasabah; 
        // use Illuminate\Support\Facades\DB;

        // --- 1. VALIDASI DATA ---
        $validatedData = $request->validate([
            'bank' => 'required|string|max:100',
            'rekening' => 'required|string|max:50',
            'nominal' => 'required|numeric|min:1000',
            // Asumsi nasabah_id dikirim melalui input tersembunyi (hidden input) di form
            'nasabah_id' => 'required|exists:nasabahs,id', 
        ]);

        // --- 2. CEK KETERSEDIAAN SALDO NASABAH ---
        // Logika ini dilakukan sebelum memulai transaksi database
        $nasabah = Nasabah::find($validatedData['nasabah_id']);
        
        if (!$nasabah) {
            return redirect()->back()->withInput()->with('error', 'Data nasabah tidak ditemukan.');
        }

        if ($nasabah->saldo_awal < $validatedData['nominal']) {
            return redirect()->back()->withInput()->with('error', 'Saldo nasabah tidak mencukupi untuk nominal transfer ini.');
        }

        // --- 3. PROSES TRANSAKSI DATABASE (MEMASTIKAN DUA AKSI BERHASIL SEMUA) ---
        DB::beginTransaction(); 
        try {
            
            // A. SIMPAN DATA PERMINTAAN TRANSFER BARU
            PembayaranTransfer::create([
                'nasabah_id' => $validatedData['nasabah_id'],
                'bank_tujuan' => $validatedData['bank'],
                'nomor_rekening' => $validatedData['rekening'],
                'nominal' => $validatedData['nominal'],
                'status' => 'Pending', // Status awal: Menunggu verifikasi/proses
                'tanggal_permintaan' => now(),
                // Tambahkan kolom lain jika ada, misalnya user_admin_id
            ]);
            
            // B. KURANGI SALDO NASABAH
            // Karena kita sudah memastikan saldo cukup di atas
            $nasabah->saldo_awal -= $validatedData['nominal'];
            $nasabah->save();
            
            DB::commit(); // Konfirmasi semua perubahan (Simpan Transfer DAN Kurangi Saldo)
            
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua perubahan jika terjadi error
            // Catat error ke log untuk debugging
            \Log::error('Transfer Gagal: ' . $e->getMessage(), ['request' => $request->all()]);

            return redirect()->back()->withInput()->with('error', 'Gagal memproses Pembayaran Transfer karena kesalahan sistem. Silakan coba lagi.');
        }

        // --- 4. REDIRECT DAN PESAN SUKSES ---
        return redirect()->route('transaksi')->with('success', 'Permintaan Pembayaran Transfer sebesar Rp ' . number_format($validatedData['nominal'], 0, ',', '.') . ' berhasil diajukan dan saldo telah dikurangi.');
    }
}