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
       Schema::create('penjualans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('kode_barang');
    $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
    $table->integer('jumlah_jual');
    $table->string('total_harga');
    $table->timestamps();

    $table->foreign('kode_barang')->references('kode_barang')->on('barangs')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
