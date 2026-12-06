<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pengajar;
use App\Models\PeriodePembelajaran;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard khusus Admin.
     */
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );

        $jenjang = $request->query('jenjang', 'ula');

        if (!in_array($jenjang, ['ula', 'wustho'], true)) {
            $jenjang = 'ula';
        }

        $jumlahPengajar = Pengajar::count();
        $jumlahKelasUla = Kelas::where('jenjang', 'ula')->count();
        $jumlahKelasWustho = Kelas::where('jenjang', 'wustho')->count();
        $jumlahMapel = MataPelajaran::count();

        $queryJadwal = Jadwal::query()
            ->with([
                'penugasan.pengajar',
                'penugasan.kelas',
                'penugasan.mataPelajaran',
                'slotWaktu',
            ])
            ->where('status', 'aktif')
            ->whereHas('penugasan.kelas', function ($query) use ($jenjang) {
                $query->where('jenjang', $jenjang);
            });

        $jumlahJadwalJenjang = (clone $queryJadwal)->count();

        $jadwals = $queryJadwal
            ->orderByRaw("
                CASE hari
                    WHEN 'senin' THEN 1
                    WHEN 'selasa' THEN 2
                    WHEN 'rabu' THEN 3
                    WHEN 'kamis' THEN 4
                    WHEN 'jumat' THEN 5
                    WHEN 'sabtu' THEN 6
                    ELSE 7
                END
            ")
            ->orderBy('slot_waktu_id')
            ->limit(12)
            ->get();

        return view('dashboard.index', compact(
            'jenjang',
            'jumlahPengajar',
            'jumlahKelasUla',
            'jumlahKelasWustho',
            'jumlahMapel',
            'jumlahJadwalJenjang',
            'jadwals'
        ));
    }

    /**
     * Dashboard khusus Pengajar.
     */
    public function teacherDashboard()
    {
        abort_unless(
            auth()->user()->role === 'pengajar',
            403,
            'Halaman ini hanya dapat diakses Guru Pengajar.'
        );

        // Mengambil data pengajar berdasarkan akun yang sedang login.
        $pengajar = Pengajar::where('user_id', auth()->id())
            ->first();

        if (!$pengajar) {
            abort(
                403,
                'Data pengajar belum terhubung dengan akun Anda. Hubungi Admin.'
            );
        }

        // Mengambil periode pembelajaran yang aktif.
        $periodeAktif = PeriodePembelajaran::where('status', 'aktif')
            ->orderBy('tanggal_mulai')
            ->first();

        // Menghitung jumlah penugasan milik pengajar.
        $jumlahPenugasan = $pengajar->penugasans()->count();

        // Menghitung jumlah kelas yang menjadi tanggung jawab pengajar.
        $jumlahKelas = $pengajar->penugasans()
            ->distinct()
            ->count('kelas_id');

        // Menghitung jumlah hari ketersediaan pengajar.
        $jumlahKetersediaan = $pengajar->ketersediaanHari()->count();

        $jadwals = collect();
        $jumlahJadwal = 0;

        // Menampilkan jadwal hanya dari periode yang sedang aktif.
        if ($periodeAktif) {
            $queryJadwal = Jadwal::query()
                ->with([
                    'penugasan.kelas',
                    'penugasan.mataPelajaran',
                    'slotWaktu',
                ])
                ->where('status', 'aktif')
                ->where(
                    'periode_pembelajaran_id',
                    $periodeAktif->id
                )
                ->whereHas('penugasan', function ($query) use ($pengajar) {
                    $query->where('pengajar_id', $pengajar->id);
                });

            $jumlahJadwal = (clone $queryJadwal)->count();

            $jadwals = $queryJadwal
                ->orderByRaw("
                    CASE hari
                        WHEN 'senin' THEN 1
                        WHEN 'selasa' THEN 2
                        WHEN 'rabu' THEN 3
                        WHEN 'kamis' THEN 4
                        WHEN 'jumat' THEN 5
                        WHEN 'sabtu' THEN 6
                        ELSE 7
                    END
                ")
                ->orderBy('slot_waktu_id')
                ->limit(8)
                ->get();
        }

        return view('dashboard.pengajar', compact(
            'pengajar',
            'periodeAktif',
            'jumlahPenugasan',
            'jumlahKelas',
            'jumlahKetersediaan',
            'jumlahJadwal',
            'jadwals'
        ));
    }

    /**
     * Halaman modul yang belum tersedia untuk Admin.
     */
    public function moduleComingSoon(string $module)
    {
        abort_unless(
            auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );

        $modules = [
            'pengajar' => 'Data Pengajar',
            'kelas' => 'Data Kelas',
            'mapel' => 'Data Mapel',
            'penugasan' => 'Data Penugasan',
            'ketersediaan-hari' => 'Data Ketersediaan Hari',
            'slot-waktu' => 'Slot Waktu',
            'generate-jadwal' => 'Generate Jadwal',
            'hasil-jadwal' => 'Hasil Jadwal',
        ];

        abort_unless(array_key_exists($module, $modules), 404);

        return view('dashboard.coming-soon', [
            'moduleTitle' => $modules[$module],
        ]);
    }
}
