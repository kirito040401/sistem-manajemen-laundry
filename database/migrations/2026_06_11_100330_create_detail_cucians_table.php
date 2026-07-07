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
        Schema::create('detail_cucians', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('cucian_id')
                ->constrained('cucians')
                ->cascadeOnDelete();

            $table->foreignUuid('list_cucian_id')
                ->constrained('list_cucians')
                ->cascadeOnDelete();

            $table->integer('jumlah_pakaian');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_cucians');
    }
};
