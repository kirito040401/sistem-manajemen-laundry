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
        Schema::create('cabanglandries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_cabang')->unique();
            $table->string('nama_cabang');
            $table->string('alamat_cabang');
            $table->string('telp_cabang');
            $table->string('photo_cabang')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabanglandries');
    }
};
