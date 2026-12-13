<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 50)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_penerima', 150);
            $table->string('no_hp_penerima', 20);
            $table->text('alamat_pengiriman');
            $table->string('kode_pos', 10);
            $table->string('kurir', 50);
            $table->string('layanan_kurir', 100);
            $table->unsignedBigInteger('ongkir')->default(0);
            $table->unsignedBigInteger('total_harga');
            $table->enum('status_pesanan', [
                'menunggu_pembayaran',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan',
            ])->default('menunggu_pembayaran');
            $table->string('no_resi', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};