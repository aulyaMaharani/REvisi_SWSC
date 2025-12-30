<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisSampah;

class JenisSampahController extends Controller
{
    /**
     * Menampilkan daftar sampah.
     * Diurutkan agar data baru muncul di bawah (berurutan).
     */
    public function index(Request $request)
    {
        $searchQuery = $request->query('search');
        $query = JenisSampah::query();

        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('kode', 'like', '%' . $searchQuery . '%')
                  ->orWhere('kategori', 'like', '%' . $searchQuery . '%')
                  ->orWhere('barang', 'like', '%' . $searchQuery . '%');
            });
        }

        // PERUBAHAN: Urutkan berdasarkan ID secara ASC agar data baru ada di bawah
        $jenisSampah = $query->orderBy('id', 'asc')->get(); 
        
        return response()->json($jenisSampah);
    }

    /**
     * Menyimpan data sampah baru (Hanya Huruf untuk Kategori & Barang).
     */
    public function store(Request $request)
    {
        // PERUBAHAN: Tambahkan validasi regex agar hanya huruf (konsisten dengan update)
        $validatedData = $request->validate([
            'kode'         => 'required|string|max:20|unique:jenis_sampah,kode',
            'kategori'     => 'required|regex:/^[a-zA-Z\s]+$/', 
            'barang'       => 'required|regex:/^[a-zA-Z\s,]+$/', 
            'harga_per_kg' => 'required|integer|min:0', 
        ], [
            'kategori.regex' => 'Kategori hanya boleh berisi huruf.',
            'barang.regex'   => 'Nama barang hanya boleh berisi huruf dan koma.',
        ]);

        try {
            $jenisSampah = JenisSampah::create($validatedData);
            return response()->json([
                'message' => 'Data Sampah berhasil ditambahkan.',
                'data'    => $jenisSampah
            ], 201); 
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menyimpan data.',
                'error'   => $e->getMessage()
            ], 500); 
        }
    }

    /**
     * Mengambil satu data sampah untuk keperluan Edit (Modal).
     */
    public function show($id)
    {
        $jenisSampah = JenisSampah::find($id);
        if (!$jenisSampah) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        return response()->json($jenisSampah); 
    }

    /**
     * Memperbarui data sampah yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $jenisSampah = JenisSampah::find($id);
        if (!$jenisSampah) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $validatedData = $request->validate([
            'kode'         => 'required|string|max:20|unique:jenis_sampah,kode,' . $id,
            'kategori'     => 'required|regex:/^[a-zA-Z\s]+$/', 
            'barang'       => 'required|regex:/^[a-zA-Z\s,]+$/', 
            'harga_per_kg' => 'required|integer|min:0', 
        ], [
            'kategori.regex' => 'Kategori hanya boleh berisi huruf.',
            'barang.regex'   => 'Nama barang hanya boleh berisi huruf dan koma.',
        ]);

        try {
            $jenisSampah->update($validatedData);
            return response()->json([
                'message' => 'Data Sampah berhasil diperbarui.',
                'data'    => $jenisSampah
            ], 200); 
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui data.',
                'error'   => $e->getMessage()
            ], 500); 
        }
    }

    /**
     * Menghapus data sampah.
     */
    public function destroy($id)
    {
        $jenisSampah = JenisSampah::find($id);
        if (!$jenisSampah) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        try {
            $jenisSampah->delete();
            return response()->json(['message' => 'Data Sampah berhasil dihapus.'], 200); 
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus data.',
                'error'   => $e->getMessage()
            ], 500); 
        }
    }
}