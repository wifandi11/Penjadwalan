<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ketersediaan_haris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajar_id')->constrained('pengajars')->cascadeOnDelete();
            $table->enum('hari', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']);
            $table->timestamps();
            $table->unique(['pengajar_id', 'hari'], 'ketersediaan_pengajar_hari_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ketersediaan_haris');
    }
};
