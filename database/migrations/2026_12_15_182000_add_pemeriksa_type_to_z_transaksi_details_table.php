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
        if (!Schema::hasColumn('z_transaksi_details', 'pemeriksa_type')) {
            Schema::table('z_transaksi_details', function (Blueprint $table) {
                $table->string('pemeriksa_type', 20)->default('user')->after('pemeriksa_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('z_transaksi_details', 'pemeriksa_type')) {
            Schema::table('z_transaksi_details', function (Blueprint $table) {
                $table->dropColumn('pemeriksa_type');
            });
        }
    }
};
