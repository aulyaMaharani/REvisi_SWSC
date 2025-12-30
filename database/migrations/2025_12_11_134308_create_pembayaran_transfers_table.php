<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pembayaran_transfers', function (Blueprint $table) {
            $table->id();
            
            // Keterangan Pembayaran
            $table->unsignedBigInteger('nasabah_id'); // Kunci asing ke tabel nasabah
            $table->string('bank_tujuan', 100);
            $table->string('nomor_rekening', 50);
            $table->decimal('nominal', 15, 2); // Untuk menyimpan nilai uang
            $table->enum('status', ['Pending', 'Selesai', 'Gagal'])->default('Pending');
            $table->dateTime('tanggal_permintaan')->default(now());
            
            $table->timestamps();
            
            // Definisi Kunci Asing
            $table->foreign('nasabah_id')->references('id')->on('nasabah')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_transfers');
    }
};
