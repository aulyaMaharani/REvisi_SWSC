<?php

// database/migrations/xxxx_drop_jenis_sampahs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel yang salah (yang ada 's' nya)
        Schema::dropIfExists('jenis_sampahs'); 
    }

    public function down(): void
    {
        // Kosongkan method down, atau biarkan default. 
        // Karena ini adalah penghapusan yang disengaja.
    }
};