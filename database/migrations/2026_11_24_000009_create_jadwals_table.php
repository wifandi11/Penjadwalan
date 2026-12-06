<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->constrained('penugasans')->cascadeOnDelete();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']);
            $table->foreignId('slot_waktu_id')->constrained('slot_waktus')->restrictOnDelete();
            $table->string('status', 30)->default('aktif');
            $table->timestamps();
            $table->index(['hari', 'slot_waktu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
