<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    
    protected $fillable = [
        'nasabah_id',
        'nama_nasabah',
        'nomor_telepon',
        'alamat_nasabah',
        'jenis_sampah_id',
        'berat_kg',
        'nominal_tabungan',
        'tanggal_transaksi',
        'status',           // TAMBAHKAN INI
        'tipe_transaksi'    // TAMBAHKAN INI
    ];
    
    // Relasi ke Jenis Sampah (opsional)
    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id');
    }
}