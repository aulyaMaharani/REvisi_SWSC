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
    Schema::table('nasabah', function (Blueprint $table) {
        // Menambahkan kolom nomor_induk setelah kolom ID
        // Unique agar tidak ada nomor induk yang kembar
        $table->string('nomor_induk')->unique()->after('id')->nullable();
    });
}

public function down()
{
    Schema::table('nasabah', function (Blueprint $table) {
        $table->dropColumn('nomor_induk');
    });
}
};
