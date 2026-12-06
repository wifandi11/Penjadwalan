<?php

use App\Http\Controllers\GenerateJadwalController;

// Letakkan kedua route ini DI DALAM Route::middleware('auth')->group(...)
Route::get('/admin/generate-jadwal', [GenerateJadwalController::class, 'index'])
    ->name('admin.generate-jadwal.index');

Route::post('/admin/generate-jadwal', [GenerateJadwalController::class, 'store'])
    ->name('admin.generate-jadwal.store');
