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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            
            // Pastikan ini ada agar tidak error nasabah_id not found
            $table->foreignId('nasabah_id')->constrained('nasabah')->onDelete('cascade');
            $table->foreignId('jenis_sampah_id')->constrained('jenis_sampah')->onDelete('cascade');

            $table->string('nama_nasabah');
            $table->string('nomor_telepon')->nullable();
            $table->string('alamat_nasabah')->nullable();
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('nominal_tabungan', 15, 2);
            $table->dateTime('tanggal_transaksi');
            
            // Gabungkan di sini saja
            $table->string('tipe_transaksi')->default('pending'); 
            $table->enum('status', ['pending', 'ditabung', 'dibayar'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};