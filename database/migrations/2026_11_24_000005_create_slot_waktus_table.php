<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slot_waktus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_slot')->unique();
            // Opsional: antarmuka tetap cukup menampilkan JP1 dan JP2.
            // Isi jam hanya jika pembagian jam yang tepat sudah ditetapkan pondok.
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_waktus');
    }
};
