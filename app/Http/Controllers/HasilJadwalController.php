<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PeriodePembelajaran;
use App\Models\Pengajar;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use Throwable;

class HasilJadwalController extends Controller
{
    private const HARI = [
        ['key' => 'senin', 'label' => 'SENIN'],
        ['key' => 'selasa', 'label' => 'SELASA'],
        ['key' => 'rabu', 'label' => 'RABU'],
        ['key' => 'kamis', 'label' => 'KAMIS'],
        ['key' => 'jumat', 'label' => "JUM'AT"],
        ['key' => 'sabtu', 'label' => 'SABTU'],
    ];

    private const SLOT = [
        ['code' => 'JP1', 'label' => 'I'],
        ['code' => 'JP2', 'label' => 'II'],
    ];

    /**
     * Menampilkan hasil jadwal Admin berdasarkan jenjang dan periode.
     * Data identitas diambil dari snapshot, bukan relasi penugasan.
     */
    public function index(Request $request)
    {
        $jenjang = $this->getJenjang($request);
        $periodeList = $this->getAvailablePeriods();
        $periodeTerpilih = $this->resolvePeriode($request, $periodeList);

        $data = $this->buildScheduleData(
            $jenjang,
            $periodeTerpilih?->id
        );

        $data['periodeList'] = $periodeList;
        $data['periodeTerpilih'] = $periodeTerpilih;
        $data['periodeTerpilihId'] = $periodeTerpilih?->id;

        return view('hasil_jadwal.index', $data);
    }

    /**
     * Menampilkan jadwal periode terpilih milik Pengajar yang login.
     * Identitas pengajar dan jadwal berasal dari snapshot.
     */
    public function teacherIndex(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pengajar',
            403,
            'Halaman ini hanya dapat diakses Pengajar.'
        );

        $pengajar = Pengajar::query()
            ->where('user_id', auth()->id())
            ->first();

        abort_if(
            !$pengajar,
            403,
            'Data pengajar belum terhubung dengan akun Anda. Hubungi Admin.'
        );

        $periodeList = $this->getAvailablePeriods((int) $pengajar->id);
        $periodeTerpilih = $this->resolvePeriode($request, $periodeList);

        if ($periodeTerpilih) {
            $jadwals = Jadwal::query()
                ->with('slotWaktu')
                ->where('status', 'aktif')
                ->where('periode_pembelajaran_id', $periodeTerpilih->id)
                ->where('pengajar_id_snapshot', $pengajar->id)
                ->get();
        } else {
            $jadwals = new EloquentCollection();
        }

        $jadwals = $jadwals
            ->sortBy(function ($jadwal) {
                $urutanHari = [
                    'senin' => 1,
                    'selasa' => 2,
                    'rabu' => 3,
                    'kamis' => 4,
                    'jumat' => 5,
                    'sabtu' => 6,
                ];

                $hari = strtolower(trim((string) $jadwal->hari));
                $kodeSlot = strtoupper(trim(
                    (string) ($jadwal->slotWaktu?->kode_slot ?? '')
                ));

                $urutanSlot = $kodeSlot === 'JP1' ? 1 :
                    ($kodeSlot === 'JP2' ? 2 : 9);

                return (($urutanHari[$hari] ?? 9) * 10) + $urutanSlot;
            })
            ->values();

        /*
         * Kompatibilitas sementara dengan Blade Pengajar yang lama.
         * Blade yang masih membaca $jadwal->penugasan->kelas atau
         * $jadwal->penugasan->mataPelajaran tetap menerima objek snapshot.
         * Objek ini hanya untuk tampilan, bukan relasi yang disimpan ke DB.
         */
        foreach ($jadwals as $jadwal) {
            $jadwal->setRelation('penugasan', (object) [
                'pengajar_id' => $jadwal->pengajar_id_snapshot,
                'kelas_id' => $jadwal->kelas_id_snapshot,
                'mapel_id' => $jadwal->mapel_id_snapshot,
                'pengajar' => (object) [
                    'nama' => $jadwal->nama_pengajar_snapshot,
                ],
                'kelas' => (object) [
                    'nama_kelas' => $jadwal->nama_kelas_snapshot,
                    'jenjang' => $jadwal->jenjang_snapshot,
                ],
                'mataPelajaran' => (object) [
                    'nama_mapel' => $jadwal->nama_mapel_snapshot,
                ],
            ]);
        }

        return view('hasil_jadwal.teacher-index', compact(
            'pengajar',
            'jadwals',
            'periodeList',
            'periodeTerpilih'
        ));
    }

    /** Mengunduh jadwal dalam format Excel (.xlsx). */
    public function exportExcel(Request $request)
    {
        return $this->downloadSchedule($request, 'xlsx');
    }

    /** Mengunduh jadwal dalam format PDF. */
    public function exportPdf(Request $request)
    {
        return $this->downloadSchedule($request, 'pdf');
    }

    private function getJenjang(Request $request): string
    {
        $jenjang = strtolower((string) $request->query('jenjang', 'ula'));

        abort_unless(in_array($jenjang, ['ula', 'wustho'], true), 404);

        return $jenjang;
    }

    /**
     * Mengambil periode yang benar-benar mempunyai jadwal snapshot.
     * Untuk halaman Pengajar, daftar dibatasi pada jadwal milik Pengajar itu.
     */
    private function getAvailablePeriods(?int $pengajarId = null): Collection
    {
        return PeriodePembelajaran::query()
            ->whereHas('jadwals', function ($query) use ($pengajarId) {
                $query->where('status', 'aktif')
                    ->whereNotNull('nama_pengajar_snapshot')
                    ->whereNotNull('nama_kelas_snapshot')
                    ->whereNotNull('nama_mapel_snapshot');

                if ($pengajarId !== null) {
                    $query->where('pengajar_id_snapshot', $pengajarId);
                }
            })
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Menentukan periode dari parameter URL.
     * Jika tidak dipilih, gunakan periode aktif; jika tidak ada,
     * gunakan periode terbaru yang mempunyai arsip jadwal.
     */
    private function resolvePeriode(
        Request $request,
        Collection $periodeList
    ): ?PeriodePembelajaran {
        $requestedId = $request->query('periode_pembelajaran_id');

        if ($requestedId !== null && $requestedId !== '') {
            abort_unless(
                filter_var($requestedId, FILTER_VALIDATE_INT) !== false,
                404,
                'Pilihan periode tidak valid.'
            );

            $periode = $periodeList->firstWhere('id', (int) $requestedId);

            abort_if(
                !$periode,
                404,
                'Periode tidak ditemukan atau belum memiliki arsip jadwal.'
            );

            return $periode;
        }

        return $periodeList->firstWhere('status', 'aktif')
            ?? $periodeList->first();
    }

    /**
     * Membaca jadwal berdasarkan snapshot dan menyusunnya menjadi matriks:
     * kelas -> hari -> JP1/JP2 -> mata pelajaran dan pengajar.
     */
    private function buildScheduleData(
        string $jenjang,
        ?int $periodeId
    ): array {
        $jadwals = $periodeId === null
            ? new EloquentCollection()
            : Jadwal::query()
                ->with('slotWaktu')
                ->where('status', 'aktif')
                ->where('periode_pembelajaran_id', $periodeId)
                ->where('jenjang_snapshot', $jenjang)
                ->whereNotNull('kelas_id_snapshot')
                ->get();

        // Bentuk daftar kelas dari snapshot, bukan dari tabel kelas.
        // Dengan demikian, arsip tetap tampil walau data kelas master berubah.
        $kelas = $jadwals
            ->map(function ($jadwal) use ($jenjang) {
                $nama = trim((string) $jadwal->nama_kelas_snapshot);
                $normalized = mb_strtolower($nama, 'UTF-8');

                $label = str_contains($normalized, $jenjang)
                    ? mb_strtoupper($nama, 'UTF-8')
                    : mb_strtoupper($nama . ' ' . $jenjang, 'UTF-8');

                return [
                    'id' => (int) $jadwal->kelas_id_snapshot,
                    'nama_kelas' => $nama,
                    'label' => $label,
                ];
            })
            ->unique('id')
            ->sort(fn ($a, $b) => strnatcasecmp(
                $a['nama_kelas'],
                $b['nama_kelas']
            ))
            ->values()
            ->all();

        $classIds = array_column($kelas, 'id');
        $matrix = [];

        foreach ($jadwals as $jadwal) {
            $classId = (int) $jadwal->kelas_id_snapshot;

            if (!in_array($classId, $classIds, true)) {
                continue;
            }

            $hari = strtolower(trim((string) $jadwal->hari));
            $slotCode = strtoupper(trim(
                (string) ($jadwal->slotWaktu?->kode_slot ?? '')
            ));

            if (!in_array($hari, array_column(self::HARI, 'key'), true)) {
                continue;
            }

            if (!in_array($slotCode, ['JP1', 'JP2'], true)) {
                continue;
            }

            $matrix[$classId][$hari][$slotCode] = [
                'mapel' => (string) ($jadwal->nama_mapel_snapshot ?? 'Belum tersedia'),
                'pengajar' => (string) ($jadwal->nama_pengajar_snapshot ?? 'Belum tersedia'),
            ];
        }

        $totalJadwal = $jadwals->count();

        return [
            'jenjang' => $jenjang,
            'namaJenjang' => ucfirst($jenjang),
            'kelas' => $kelas,
            'hariList' => self::HARI,
            'slotList' => self::SLOT,
            'matrix' => $matrix,
            'totalJadwal' => $totalJadwal,
            'jumlahKelas' => count($kelas),
            'jumlahTerisi' => $totalJadwal,
        ];
    }

    /** Menyiapkan file XLSX/PDF berdasarkan snapshot dan periode terpilih. */
    private function downloadSchedule(Request $request, string $format)
    {
        $jenjang = $this->getJenjang($request);
        $periodeList = $this->getAvailablePeriods();
        $periode = $this->resolvePeriode($request, $periodeList);

        if (!$periode) {
            return back()->withErrors([
                'hasil' => 'Belum ada periode yang mempunyai arsip jadwal.',
            ]);
        }

        $data = $this->buildScheduleData($jenjang, (int) $periode->id);

        if (empty($data['kelas'])) {
            return back()->withErrors([
                'hasil' => 'Belum ada jadwal untuk jenjang ' . ucfirst($jenjang) .
                    ' pada periode ' . $periode->nama_periode . '.',
            ]);
        }

        if ($data['totalJadwal'] === 0) {
            return back()->withErrors([
                'hasil' => 'Belum ada jadwal aktif untuk diunduh pada periode terpilih.',
            ]);
        }

        $scriptPath = base_path('solver/export_jadwal.py');
        if (!is_file($scriptPath)) {
            throw new \RuntimeException(
                'File solver/export_jadwal.py tidak ditemukan. Periksa folder solver.'
            );
        }

        $pythonBinary = base_path('.venv/Scripts/python.exe');
        if (!is_file($pythonBinary)) {
            $pythonBinary = (string) env('PYTHON_EXECUTABLE', 'python');
        }

        $exportDirectory = storage_path('app/exports');
        File::ensureDirectoryExists($exportDirectory);

        $token = bin2hex(random_bytes(8));
        $inputPath = $exportDirectory . DIRECTORY_SEPARATOR . 'jadwal_input_' . $token . '.json';
        $safePeriodCode = Str::slug((string) $periode->kode_periode) ?: 'periode';
        $outputPath = $exportDirectory . DIRECTORY_SEPARATOR .
            'jadwal_' . $jenjang . '_' . $safePeriodCode . '_' . $token . '.' . $format;

        $exportDays = [];
        foreach (self::HARI as $day) {
            $slotRows = [];

            foreach (self::SLOT as $slot) {
                $cells = [];

                foreach ($data['kelas'] as $class) {
                    $cells[] = $data['matrix'][$class['id']][$day['key']][$slot['code']] ?? [
                        'mapel' => '-',
                        'pengajar' => '-',
                    ];
                }

                $slotRows[] = [
                    'code' => $slot['code'],
                    'label' => $slot['label'],
                    'cells' => $cells,
                ];
            }

            $exportDays[] = [
                'key' => $day['key'],
                'label' => $day['label'],
                'slots' => $slotRows,
            ];
        }

        $payload = [
            'title' => 'Jadwal Pelajaran Jenjang ' . ucfirst($jenjang),
            'period' => $periode->nama_periode,
            'period_code' => $periode->kode_periode,
            'jenjang' => $jenjang,
            'classes' => $data['kelas'],
            'days' => $exportDays,
        ];

        file_put_contents(
            $inputPath,
            json_encode(
                $payload,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );

        try {
            $systemRoot = getenv('SystemRoot') ?: getenv('SYSTEMROOT') ?: 'C:\\Windows';
            $pathEnvironment = getenv('PATH') ?: getenv('Path') ?: ($systemRoot . '\\System32');
            $temporaryDirectory = getenv('TEMP') ?: getenv('TMP') ?: sys_get_temp_dir();

            $environment = [
                'PYTHONHASHSEED' => '0',
                'SystemRoot' => $systemRoot,
                'WINDIR' => $systemRoot,
                'PATH' => $pathEnvironment,
                'TEMP' => $temporaryDirectory,
                'TMP' => $temporaryDirectory,
            ];

            $process = new Process(
                [$pythonBinary, $scriptPath, $inputPath, $outputPath, $format],
                base_path(),
                $environment,
                null,
                90
            );

            $process->run();

            if (!$process->isSuccessful()) {
                $details = trim(
                    $process->getErrorOutput() . "\n" . $process->getOutput()
                );

                throw new \RuntimeException(
                    'Ekspor ' . strtoupper($format) . ' gagal: ' .
                    ($details ?: 'Periksa paket Python openpyxl dan reportlab.')
                );
            }

            if (!is_file($outputPath)) {
                throw new \RuntimeException('File hasil ekspor tidak ditemukan.');
            }
        } catch (Throwable $exception) {
            if (is_file($inputPath)) {
                @unlink($inputPath);
            }

            if (is_file($outputPath)) {
                @unlink($outputPath);
            }

            throw $exception;
        }

        if (is_file($inputPath)) {
            @unlink($inputPath);
        }

        $extension = $format === 'xlsx' ? 'xlsx' : 'pdf';
        $filename = 'jadwal_' . $jenjang . '_' . $safePeriodCode . '.' . $extension;

        return response()
            ->download($outputPath, $filename)
            ->deleteFileAfterSend(true);
    }
}
