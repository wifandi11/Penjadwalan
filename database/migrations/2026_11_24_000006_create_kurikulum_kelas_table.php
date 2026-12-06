<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('mapel_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->unsignedTinyInteger('frekuensi_mingguan')->default(1);
            $table->timestamps();
            $table->unique(['kelas_id', 'mapel_id'], 'kurikulum_kelas_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum_kelas');
    }
};
