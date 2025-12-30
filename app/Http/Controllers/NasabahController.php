<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nasabah; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; 

class NasabahController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->input('keyword'); 

    $nasabah_columns = [
        'nasabah.id', 
        'nasabah.nomor_induk',
        'nasabah.nama_lengkap', 
        'nasabah.alamat', 
        'nasabah.nomor_telepon', 
        'nasabah.nama_bank', 
        'nasabah.nomor_rekening', 
        'nasabah.saldo_awal',
        'nasabah.created_at',
        'nasabah.updated_at',
    ];

    $selects = array_merge($nasabah_columns, [
        DB::raw('COALESCE(SUM(transaksis.berat_kg), 0) as total_berat_kg')
    ]);

    $query = Nasabah::select($selects)
            ->leftJoin('transaksis', 'nasabah.nama_lengkap', '=', 'transaksis.nama_nasabah'); 

    if ($keyword) {
        $query->where(function($q) use ($keyword) {
            $q->where('nasabah.nama_lengkap', 'like', '%' . $keyword . '%')
              ->orWhere('nasabah.nomor_induk', 'like', '%' . $keyword . '%')
              ->orWhere('nasabah.alamat', 'like', '%' . $keyword . '%')
              ->orWhere('nasabah.nama_bank', 'like', '%' . $keyword . '%')
              ->orWhere('nasabah.nomor_rekening', 'like', '%' . $keyword . '%');
        });
    }

    $nasabah = $query->groupBy($nasabah_columns)
                     // MENGUBAH URUTAN: Data lama di atas, data baru di bawah
                     ->orderBy('nasabah.id', 'asc') 
                     ->get(); 

    return view('Halaman_Utama.data_nasabah', [
        'nasabah' => $nasabah 
    ]);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_induk'     => 'required|unique:nasabah,nomor_induk',
            'nama_lengkap'    => 'required|string|max:255',
            'alamat'          => 'required|string',
            'nomor_telepon'   => 'required|string|max:15',
            'nama_bank'       => 'nullable|string|max:100', 
            'nomor_rekening'  => 'nullable|string|max:50',  
            'saldo_awal'      => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            Nasabah::create([
                'nomor_induk'     => $request->nomor_induk,
                'nama_lengkap'    => $request->nama_lengkap,
                'alamat'          => $request->alamat,
                'nomor_telepon'   => $request->nomor_telepon,
                'nama_bank'       => $request->nama_bank, 
                'nomor_rekening'  => $request->nomor_rekening,
                'saldo_awal'      => $request->saldo_awal ?? 0, 
            ]);

            return response()->json(['success' => 'Data Nasabah berhasil ditambahkan!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menyimpan data: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            // PENTING: Tambahkan ignore ID agar bisa update tanpa ganti nomor induk
            'nomor_induk'     => 'required|unique:nasabah,nomor_induk,' . $id,
            'nama_lengkap'    => 'required|string|max:255',
            'alamat'          => 'required|string',
            'nomor_telepon'   => 'required|string|max:15',
            'nama_bank'       => 'nullable|string|max:100', 
            'nomor_rekening'  => 'nullable|string|max:50',  
            'saldo_awal'      => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $nasabah = Nasabah::findOrFail($id);
            
            $nasabah->update([
                'nomor_induk'     => $request->nomor_induk, // Pastikan ini juga diupdate
                'nama_lengkap'    => $request->nama_lengkap,
                'alamat'          => $request->alamat,
                'nomor_telepon'   => $request->nomor_telepon,
                'nama_bank'       => $request->nama_bank, 
                'nomor_rekening'  => $request->nomor_rekening,
                'saldo_awal'      => $request->saldo_awal ?? 0,
            ]);

            return response()->json(['success' => 'Data Nasabah berhasil diubah!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengubah data: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $nasabah = Nasabah::findOrFail($id);
            $nasabah->delete();
            return response()->json(['success' => 'Data Nasabah berhasil dihapus!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menghapus data.'], 404);
        }
    }

    public function cariNoInduk(Request $request)
    {
        $q = $request->q;

        $nasabah = Nasabah::where('nomor_induk', 'like', "%$q%")
            ->limit(5)
            ->get(['nomor_induk', 'nama_lengkap', 'nomor_telepon', 'alamat']);

        return response()->json($nasabah);
    }

}