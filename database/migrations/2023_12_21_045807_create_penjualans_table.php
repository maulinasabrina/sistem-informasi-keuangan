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
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota');
            $table->string('nama');
            $table->date('jatuh_tempo');
            $table->string('nama_barang');
            $table->unsignedBigInteger('id_bahan');
            $table->string('bahan_terpakai');
            $table->integer('harga');
            $table->integer('qty');
            $table->integer('harga_total');
            $table->string('status');
            $table->timestamps();

            $table->foreign('id_bahan')->references('id')->on('bahan');
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
