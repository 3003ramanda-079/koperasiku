<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }

            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // Migrasi nilai role lama agar user yang sudah ada tidak kehilangan akses
        DB::table('users')
            ->whereIn(DB::raw('LOWER(role)'), ['anggota', 'member'])
            ->update(['role' => 'user']);

        DB::table('users')
            ->whereIn(DB::raw('LOWER(role)'), ['bendahara', 'operator', 'staf', 'staff'])
            ->update(['role' => 'pengurus']);

        DB::table('users')
            ->where('role', 'admin')
            ->update(['role' => 'admin']);

        // Fallback jika ada nilai role kosong/tidak dikenal
        DB::table('users')
            ->whereNull('role')
            ->orWhereNotIn('role', ['admin', 'pengurus', 'user'])
            ->update(['role' => 'user']);
    }

    public function down(): void
    {
        // Opsional: kembalikan pemetaan jika diperlukan
        DB::table('users')->where('role', 'user')->update(['role' => 'anggota']);
        DB::table('users')->where('role', 'pengurus')->update(['role' => 'bendahara']);
    }
};