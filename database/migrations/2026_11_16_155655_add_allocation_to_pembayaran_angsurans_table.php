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
        Schema::table('pembayaran_angsurans', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran_angsurans', 'bunga_dibayar')) {
                $table->decimal('bunga_dibayar', 15, 2)->default(0)->after('jumlah_bayar');
            }
            if (!Schema::hasColumn('pembayaran_angsurans', 'pokok_dibayar')) {
                $table->decimal('pokok_dibayar', 15, 2)->default(0)->after('bunga_dibayar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran_angsurans', function (Blueprint $table) {
            $table->dropColumn(['bunga_dibayar', 'pokok_dibayar']);
        });
    }
};