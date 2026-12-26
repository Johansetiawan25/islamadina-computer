<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        if (!Schema::hasColumn('pesanans', 'tanggal_kirim')) {
            $table->timestamp('tanggal_kirim')->nullable()->after('no_resi');
        }
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        if (Schema::hasColumn('pesanans', 'tanggal_kirim')) {
            $table->dropColumn('tanggal_kirim');
        }
    });
}
};
