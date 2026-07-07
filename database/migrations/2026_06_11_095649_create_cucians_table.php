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
        Schema::create('cucians', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_cucian')->unique();
            $table->foreignUuid('pelanggan_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('paket_cucian_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('created_by')->constrained('pegawais')->onDelete('cascade');



            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();

            $table->integer('berat_pakaian');
            $table->double('total_harga', 15, 2);

            $table->enum('status', ['batal', 'proses', 'selesai'])->default('proses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cucians');
    }
};
