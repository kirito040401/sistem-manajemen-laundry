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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_transaksi')->unique();
            $table->foreignUuid('cucian_id')->constrained('cucians')->onDelete('cascade');
            $table->enum('status_transaksi', ['tunai', 'non_tunai']);
            $table->double('total_bayar');
            $table->foreignUuid('created_by')->constrained('pegawais')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
