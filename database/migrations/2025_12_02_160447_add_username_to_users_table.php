<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom yang tidak digunakan
            if (Schema::hasColumn('users', 'email')) {
                $table->dropColumn('email');
            }

            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }

            // Tambahkan kolom username
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Rollback delete email & name
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable();
            }

            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable();
            }

            // Rollback username
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
        });
    }
};
