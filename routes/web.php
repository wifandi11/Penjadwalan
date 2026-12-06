<?php

use App\Http\Controllers\PeriodePembelajaranController;
use App\Http\Controllers\HasilJadwalController;
use App\Http\Controllers\GenerateJadwalController;
use App\Http\Controllers\SlotWaktuController;
use App\Http\Controllers\KetersediaanHariController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\PendaftaranPengajarController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\PenugasanController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'pengajar' => redirect()->route('pengajar.dashboard'),
        default => abort(403, 'Role pengguna tidak dikenali.'),
    };
});

/*
|--------------------------------------------------------------------------
| LOGIN DAN PENDAFTARAN
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');

/*
|--------------------------------------------------------------------------
| ROUTE PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | AREA ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(EnsureUserRole::class . ':admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // VERIFIKASI PENDAFTARAN AKUN PENGAJAR
            Route::get('/pendaftaran-pengajar', [PendaftaranPengajarController::class, 'index'])
                ->name('pendaftaran-pengajar.index');

            Route::post('/pendaftaran-pengajar/{user}/setujui', [PendaftaranPengajarController::class, 'approve'])
                ->name('pendaftaran-pengajar.approve');

            Route::delete('/pendaftaran-pengajar/{user}', [PendaftaranPengajarController::class, 'destroy'])
                ->name('pendaftaran-pengajar.destroy');

            // CRUD DATA PENGAJAR
            Route::get('/pengajar', [PengajarController::class, 'index'])
                ->name('pengajar.index');

            Route::get('/pengajar/tambah', [PengajarController::class, 'create'])
                ->name('pengajar.create');

            Route::post('/pengajar', [PengajarController::class, 'store'])
                ->name('pengajar.store');

            Route::get('/pengajar/{pengajar}/edit', [PengajarController::class, 'edit'])
                ->name('pengajar.edit');

            Route::put('/pengajar/{pengajar}', [PengajarController::class, 'update'])
                ->name('pengajar.update');

            Route::delete('/pengajar/{pengajar}', [PengajarController::class, 'destroy'])
                ->name('pengajar.destroy');

            // CRUD DATA KELAS
            Route::get('/kelas', [KelasController::class, 'index'])
                ->name('kelas.index');

            Route::get('/kelas/tambah', [KelasController::class, 'create'])
                ->name('kelas.create');

            Route::post('/kelas', [KelasController::class, 'store'])
                ->name('kelas.store');

            Route::get('/kelas/{kelas}/edit', [KelasController::class, 'edit'])
                ->name('kelas.edit');

            Route::put('/kelas/{kelas}', [KelasController::class, 'update'])
                ->name('kelas.update');

            Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])
                ->name('kelas.destroy');

            // CRUD DATA MAPEL
            Route::get('/mapel', [MapelController::class, 'index'])
                ->name('mapel.index');

            Route::get('/mapel/tambah', [MapelController::class, 'create'])
                ->name('mapel.create');

            Route::post('/mapel', [MapelController::class, 'store'])
                ->name('mapel.store');

            Route::get('/mapel/kelas/{kelas}', [MapelController::class, 'manage'])
                ->name('mapel.kelas');

            Route::get('/mapel/{kurikulum}/edit', [MapelController::class, 'edit'])
                ->name('mapel.edit');

            Route::put('/mapel/{kurikulum}', [MapelController::class, 'update'])
                ->name('mapel.update');

            Route::delete('/mapel/{kurikulum}', [MapelController::class, 'destroy'])
                ->name('mapel.destroy');

            // CRUD DATA PENUGASAN
            Route::get('/penugasan', [PenugasanController::class, 'index'])
                ->name('penugasan.index');

            Route::get('/penugasan/tambah', [PenugasanController::class, 'create'])
                ->name('penugasan.create');

            Route::post('/penugasan', [PenugasanController::class, 'store'])
                ->name('penugasan.store');

            Route::get('/penugasan/{penugasan}/edit', [PenugasanController::class, 'edit'])
                ->name('penugasan.edit');

            Route::put('/penugasan/{penugasan}', [PenugasanController::class, 'update'])
                ->name('penugasan.update');

            Route::delete('/penugasan/{penugasan}', [PenugasanController::class, 'destroy'])
                ->name('penugasan.destroy');

            // CRUD DATA KETERSEDIAAN HARI
            Route::get('/ketersediaan-hari', [KetersediaanHariController::class, 'index'])
                ->name('ketersediaan.index');

            Route::get('/ketersediaan-hari/tambah', [KetersediaanHariController::class, 'create'])
                ->name('ketersediaan.create');

            Route::post('/ketersediaan-hari', [KetersediaanHariController::class, 'store'])
                ->name('ketersediaan.store');

            Route::get('/ketersediaan-hari/{ketersediaanHari}/edit', [KetersediaanHariController::class, 'edit'])
                ->name('ketersediaan.edit');

            Route::put('/ketersediaan-hari/{ketersediaanHari}', [KetersediaanHariController::class, 'update'])
                ->name('ketersediaan.update');

            Route::delete('/ketersediaan-hari/{ketersediaanHari}', [KetersediaanHariController::class, 'destroy'])
                ->name('ketersediaan.destroy');

            // SIMPAN PILIHAN HARI CHECKBOX UNTUK SETIAP PENGAJAR (ADMIN)
            Route::put('/ketersediaan-hari/pengajar/{pengajar}/matrix', [KetersediaanHariController::class, 'updateTeacherMatrix'])
                ->name('ketersediaan.matrix.update');

            // CRUD PERIODE PEMBELAJARAN
            Route::resource(
                'periode-pembelajaran',
                PeriodePembelajaranController::class
            )->except(['show'])
                ->parameters([
                    'periode-pembelajaran' => 'periodePembelajaran'
                ]);

            // GENERATE JADWAL
            Route::get('/generate-jadwal', [GenerateJadwalController::class, 'index'])
                ->name('generate-jadwal.index');

            Route::post('/generate-jadwal', [GenerateJadwalController::class, 'store'])
                ->name('generate-jadwal.store');

            // SLOT WAKTU
            Route::get('/slot-waktu', [SlotWaktuController::class, 'index'])
                ->name('slot-waktu.index');

            // HASIL JADWAL ADMIN
            Route::get('/hasil-jadwal', [HasilJadwalController::class, 'index'])
                ->name('hasil-jadwal.index');

            Route::get('/hasil-jadwal/download/excel', [HasilJadwalController::class, 'exportExcel'])
                ->name('hasil-jadwal.excel');

            Route::get('/hasil-jadwal/download/pdf', [HasilJadwalController::class, 'exportPdf'])
                ->name('hasil-jadwal.pdf');

            // REDIRECT MENU MODUL LAMA
            Route::get('/modul/{module}', function ($module) {
                $tujuan = [
                    'dashboard' => 'admin.dashboard',
                    'pengajar' => 'admin.pengajar.index',
                    'data-pengajar' => 'admin.pengajar.index',
                    'kelas' => 'admin.kelas.index',
                    'data-kelas' => 'admin.kelas.index',
                    'mapel' => 'admin.mapel.index',
                    'data-mapel' => 'admin.mapel.index',
                    'penugasan' => 'admin.penugasan.index',
                    'data-penugasan' => 'admin.penugasan.index',
                    'ketersediaan' => 'admin.ketersediaan.index',
                    'ketersediaan-hari' => 'admin.ketersediaan.index',
                    'slot-waktu' => 'admin.slot-waktu.index',
                    'generate-jadwal' => 'admin.generate-jadwal.index',
                    'hasil-jadwal' => 'admin.hasil-jadwal.index',
                ];

                if (isset($tujuan[$module])) {
                    return redirect()->route($tujuan[$module]);
                }

                return redirect()
                    ->route('admin.dashboard')
                    ->with('error', 'Menu yang dipilih belum tersedia.');
            })->name('module');
        });

    /*
    |--------------------------------------------------------------------------
    | AREA PENGAJAR
    |--------------------------------------------------------------------------
    */

    Route::middleware(EnsureUserRole::class . ':pengajar')
        ->prefix('pengajar')
        ->name('pengajar.')
        ->group(function () {

            // DASHBOARD PENGAJAR
            Route::get('/dashboard', [AdminDashboardController::class, 'teacherDashboard'])
                ->name('dashboard');

            // DATA PENGAJAR: hanya profil milik sendiri
            Route::get('/data-pengajar', [PengajarController::class, 'teacherProfile'])
                ->name('data-pengajar.index');

            // DATA PENUGASAN PENGAJAR
            Route::get('/penugasan', [PenugasanController::class, 'teacherIndex'])
                ->name('penugasan.index');

            Route::get('/penugasan/tambah', [PenugasanController::class, 'teacherCreate'])
                ->name('penugasan.create');

            Route::post('/penugasan', [PenugasanController::class, 'teacherStore'])
                ->name('penugasan.store');

            Route::get('/penugasan/{penugasan}/edit', [PenugasanController::class, 'teacherEdit'])
                ->name('penugasan.edit');

            Route::put('/penugasan/{penugasan}', [PenugasanController::class, 'teacherUpdate'])
                ->name('penugasan.update');

            Route::delete('/penugasan/{penugasan}', [PenugasanController::class, 'teacherDestroy'])
                ->name('penugasan.destroy');

            // KETERSEDIAAN HARI: hanya data milik sendiri
            Route::get('/ketersediaan-hari', [KetersediaanHariController::class, 'teacherIndex'])
                ->name('ketersediaan.index');

            // SIMPAN PILIHAN HARI CHECKBOX UNTUK PENGAJAR YANG LOGIN
            Route::put('/ketersediaan-hari/matrix', [KetersediaanHariController::class, 'teacherUpdateMatrix'])
                ->name('ketersediaan.matrix.update');

            Route::get('/ketersediaan-hari/tambah', [KetersediaanHariController::class, 'teacherCreate'])
                ->name('ketersediaan.create');

            Route::post('/ketersediaan-hari', [KetersediaanHariController::class, 'teacherStore'])
                ->name('ketersediaan.store');

            Route::get('/ketersediaan-hari/{ketersediaanHari}/edit', [KetersediaanHariController::class, 'teacherEdit'])
                ->name('ketersediaan.edit');

            Route::put('/ketersediaan-hari/{ketersediaanHari}', [KetersediaanHariController::class, 'teacherUpdate'])
                ->name('ketersediaan.update');

            Route::delete('/ketersediaan-hari/{ketersediaanHari}', [KetersediaanHariController::class, 'teacherDestroy'])
                ->name('ketersediaan.destroy');

            // HASIL JADWAL: hanya jadwal milik pengajar yang login
            Route::get('/hasil-jadwal', [HasilJadwalController::class, 'teacherIndex'])
                ->name('hasil-jadwal.index');
        });
});
