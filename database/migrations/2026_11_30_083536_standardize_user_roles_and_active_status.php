<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')
                ->where('role', 'bendahara')
                ->update(['role' => 'pengurus']);

            DB::table('users')
                ->where('role', 'anggota')
                ->update(['role' => 'user']);
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan role lama agar tidak mengubah
        // hak akses pengguna secara tidak sengaja.
    }
};