<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        if (!Schema::hasColumn('pesanans', 'biteship_order_id')) {
            $table->string('biteship_order_id', 100)->nullable()->after('no_resi');
        }
        if (!Schema::hasColumn('pesanans', 'tracking_link')) {
            $table->string('tracking_link')->nullable()->after('biteship_order_id');
        }
    });
}

public function down(): void
{
    Schema::table('pesanans', function (Blueprint $table) {
        $cols = [];
        if (Schema::hasColumn('pesanans', 'biteship_order_id')) {
            $cols[] = 'biteship_order_id';
        }
        if (Schema::hasColumn('pesanans', 'tracking_link')) {
            $cols[] = 'tracking_link';
        }
        if (!empty($cols)) {
            $table->dropColumn($cols);
        }
    });
}
};
