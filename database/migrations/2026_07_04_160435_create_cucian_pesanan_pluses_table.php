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
        Schema::create('cucian_pesanan_pluses', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('cucian_id')
                ->constrained('cucians')
                ->cascadeOnDelete();

            $table->foreignUuid('pesanan_plus_id')
                ->constrained('pesanan_pluses')
                ->cascadeOnDelete();

            $table->integer('jumlah_pesanan_plus')->default(0);

            $table->decimal('harga_pesanan_plus', 15, 2);

            $table->decimal('total_harga_pesanan_plus', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cucian_pesanan_pluses');
    }
};
