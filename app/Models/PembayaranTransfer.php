<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranTransfer extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi menggunakan metode create/fill
    protected $fillable = [
        'nasabah_id',
        'bank_tujuan',
        'nomor_rekening',
        'nominal',
        'status',
        'tanggal_permintaan',
    ];

    // Relasi ke Nasabah (Opsional, tapi sangat dianjurkan)
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }
}