<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_pembelajaran', function (Blueprint $table) {
            $table->id();

            // Kode unik periode, misalnya 2026-GANJIL
            $table->string('kode_periode', 30)->unique();

            // Nama periode, misalnya Tahun Ajaran 2026/2027 - Ganjil
            $table->string('nama_periode', 150);

            // Rentang tanggal pelaksanaan pembelajaran
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            // Status periode: persiapan, aktif, atau selesai
            $table->string('status', 20)->default('persiapan')->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_pembelajaran');
    }
};