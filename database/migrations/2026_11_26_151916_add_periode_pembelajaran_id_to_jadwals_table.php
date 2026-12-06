<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->foreignId('periode_pembelajaran_id')
                ->nullable()
                ->after('id')
                ->constrained('periode_pembelajaran')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropForeign(['periode_pembelajaran_id']);
            $table->dropColumn('periode_pembelajaran_id');
        });
    }
};