<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang dikelola oleh model ini.
     * Karena nama modelnya 'JenisSampah', Laravel secara default akan mencari tabel 'jenis_sampahs'.
     * Menambahkan $table memastikan Laravel menggunakan nama tabel yang tepat.
     *
     * @var string
     */
    protected $table = 'jenis_sampah'; 

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * Sesuai dengan form pada view dan validasi di controller.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode', 
        'kategori', 
        'barang', 
        'harga_per_kg'
    ];

    /**
     * Jika Anda ingin memastikan tipe data harga selalu integer saat diambil,
     * Anda bisa menambahkan casting.
     */
    protected $casts = [
        'harga_per_kg' => 'integer',
    ];
}