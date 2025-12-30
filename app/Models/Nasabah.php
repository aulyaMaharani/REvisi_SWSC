<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;
    
    // Sesuaikan dengan nama tabel Anda jika berbeda
    protected $table = 'nasabah';
    
    protected $fillable = [
        'nasabah_id',
        'nomor_induk',
        'nama_lengkap', 
        'alamat', 
        'nomor_telepon', 
        'saldo_awal',
        'total_berat_kg',
        // FIX: Tambahkan kolom baru agar Laravel mengizinkan pengisian data
        'nama_bank',       // Kolom Nama Bank
        'nomor_rekening'   // Kolom Nomor Rekening
    ];
}