<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('nasabah', function (Blueprint $table) {
            // Kolom baru untuk Nama Bank (bisa null)
            $table->string('nama_bank', 100)->nullable()->after('nomor_telepon'); 
            // Kolom baru untuk Nomor Rekening (bisa null)
            $table->string('nomor_rekening', 50)->nullable()->after('nama_bank'); 
        });
    }

    public function down()
    {
        Schema::table('nasabah', function (Blueprint $table) {
            // Ini untuk menghapus kolom jika Anda rollback migrasi
            $table->dropColumn(['nama_bank', 'nomor_rekening']);
        });
    }
};