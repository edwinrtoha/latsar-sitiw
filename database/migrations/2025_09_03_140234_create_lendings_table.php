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
        Schema::create('lendings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('division_id')->constrained('divisions')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('nomor_perkara')->index();
            $table->string('tujuan_peminjaman')->nullable();
            $table->integer('durasi_peminjaman')->nullable();
            $table->dateTime('tanggal_peminjaman')->nullable();
            $table->dateTime('tanggal_pengembalian')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lendings');
    }
};
