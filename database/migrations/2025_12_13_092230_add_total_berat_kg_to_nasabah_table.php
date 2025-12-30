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
            $table->decimal('total_berat_kg', 8, 2)->default(0)->after('saldo_awal'); 
        });
    }
    
    public function down()
    {
        Schema::table('nasabah', function (Blueprint $table) {
            $table->dropColumn('total_berat_kg');
        });
    }
};
