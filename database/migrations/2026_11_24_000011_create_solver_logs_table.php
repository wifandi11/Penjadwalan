<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solver_logs', function (Blueprint $table) {
            $table->id();
            $table->string('status_solusi', 30);
            $table->double('solve_time')->default(0);
            $table->unsignedInteger('total_kombinasi_awal')->default(0);
            $table->unsignedInteger('variabel_aktif')->default(0);
            $table->unsignedInteger('jumlah_cabang')->default(0);
            $table->unsignedInteger('jumlah_konflik')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solver_logs');
    }
};
