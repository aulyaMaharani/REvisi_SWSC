<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Gunakan Schema::create karena kita membangun ulang dari awal (fresh)
        Schema::create('jenis_sampah', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // Kolom Kode sebagai Primary/Unique Key
            $table->string('kategori');       // Sebelumnya nama_jenis
            $table->text('barang');           // Sebelumnya contoh_barang
            $table->integer('harga_per_kg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_sampah');
    }
};