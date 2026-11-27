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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('total_biaya', 12, 2);
            $table->enum('status', ['Proses', 'Selesai'])->default('Proses');
            $table->enum('status_pembayaran', ['Belum Lunas', 'Lunas'])->default('Lunas');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
