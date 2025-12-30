<?php

// Contoh isi file migrasi Anda
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan nama tabel di sini adalah 'nasabah'
        Schema::create('nasabah', function (Blueprint $table) { 
            $table->id();
            // Kolom-kolom yang Anda insert:
            $table->string('nama_lengkap', 255);
            $table->text('alamat');
            $table->string('nomor_telepon', 15);
            $table->decimal('saldo_awal', 10, 2)->default(0); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nasabah');
    }
};