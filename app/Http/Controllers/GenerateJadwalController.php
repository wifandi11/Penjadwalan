<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\PeriodePembelajaran;
use Illuminate\Validation\Rule;
use App\Models\Kelas;
use App\Models\KetersediaanHari;
use App\Models\KurikulumKelas;
use App\Models\Penugasan;
use App\Models\Pengajar;
use App\Models\SlotWaktu;
use App\Models\SolverLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;
use Throwable;

class GenerateJadwalController extends Controller
{
    private const HARI = [
        'senin',
        'selasa',
        'rabu',
        'kamis',
        'jumat',
        'sabtu'
    ];

    private const JUMLAH_SLOT_PER_KELAS = 12;

    public function index()
    {
        // Tampilkan periode yang boleh dipakai untuk generate:
        // periode aktif dan periode persiapan. Periode selesai hanya arsip.
        // Nama variabel $periodeAktif dipertahankan agar kompatibel dengan Blade lama.
        $periodeAktif = PeriodePembelajaran::query()
            ->whereIn('status', ['aktif', 'persiapan'])
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        return view('generate_jadwal.index', compact('periodeAktif'));
    }

    /**
     * Menjalankan solver CP-SAT, lalu menyimpan jadwal
     * hanya jika solusi valid ditemukan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode_pembelajaran_id' => [
                'required',
                'integer',
                Rule::exists('periode_pembelajaran', 'id')
                    ->where(function ($query) {
                        $query->whereIn('status', ['aktif', 'persiapan']);
                    }),
            ],
            'jenjang' => ['required', 'array', 'min:1'],
            'jenjang.*' => ['required', 'in:ula,wustho'],
        ], [
            'periode_pembelajaran_id.required' =>
                'Periode pembelajaran wajib dipilih.',
            'periode_pembelajaran_id.exists' =>
                'Periode tidak ditemukan atau statusnya tidak dapat digunakan untuk generate.',
            'jenjang.required' => 'Pilih minimal satu jenjang.',
            'jenjang.min' => 'Pilih minimal satu jenjang.',
            'jenjang.*.in' => 'Pilihan jenjang tidak valid.',
        ]);

        $jenjang = array_values(array_unique($validated['jenjang']));

        $periode = PeriodePembelajaran::whereKey(
            $validated['periode_pembelajaran_id']
        )
            ->whereIn('status', ['aktif', 'persiapan'])
            ->firstOrFail();

        $periodeId = (int) $periode->id;


        try {
            $input = $this->buildSolverInput($jenjang, $periodeId);
            $result = $this->runSolver($input);

            $status = strtoupper((string) ($result['status'] ?? 'UNKNOWN'));

            $logData = [
                'status_solusi' => substr($status, 0, 30),
                'solve_time' => (float) ($result['waktu_komputasi_detik'] ?? 0),
                'total_kombinasi_awal' => (int) ($result['total_kombinasi_awal'] ?? 0),
                'variabel_aktif' => (int) ($result['variabel_aktif'] ?? 0),
                'jumlah_cabang' => (int) ($result['jumlah_cabang'] ?? 0),
                'jumlah_konflik' => (int) ($result['jumlah_konflik'] ?? 0),
            ];

            if (!($result['success'] ?? false)) {
                SolverLog::create($logData);

                $message = match ($status) {
                    'INFEASIBLE' =>
                        'CP-SAT tidak menemukan jadwal yang memenuhi seluruh hard constraint. Periksa kembali penugasan, ketersediaan pengajar, dan data kurikulum. Jadwal lama tidak diubah.',

                    'UNKNOWN' =>
                        'Solver belum memperoleh solusi dalam batas waktu. Jadwal lama tidak diubah. Coba periksa data atau jalankan kembali.',

                    'MODEL_INVALID' =>
                        'Model CP-SAT tidak valid. Periksa konfigurasi data dan file solver.',

                    default =>
                        'Solver tidak berhasil menghasilkan jadwal. Jadwal lama tidak diubah.',
                };

                return redirect()
                    ->route('admin.generate-jadwal.index')
                    ->withErrors(['solver' => $message])
                    ->withInput();
            }

            // Validasi struktur hasil dari Python.
            $scheduleRows = $this->validateSolverSchedule($result, $input);

            // Audit ulang seluruh hard constraint C1-C9 sebelum penyimpanan.
            $audit = $this->auditSolverConstraints($result, $input);

            if (!($audit['success'] ?? false)) {
                $failedCodes = collect($audit['results'] ?? [])
                    ->filter(fn ($item) => ($item['jumlah_pelanggaran'] ?? 0) > 0)
                    ->keys()
                    ->implode(', ');

                throw new \RuntimeException(
                    'Audit hard constraint tidak terpenuhi pada: ' .
                    ($failedCodes !== '' ? $failedCodes : 'constraint tidak diketahui') .
                    '. Jadwal lama tidak diubah.'
                );
            }

            DB::transaction(function () use (
                $input,
                $scheduleRows,
                $logData,
                $periodeId
            ) {
                $selectedClassIds = collect($input['kelas'])
                    ->pluck('id')
                    ->all();

                // Hapus hanya jadwal pada periode dan kelas terpilih.
                // Gunakan snapshot kelas agar tetap tepat sasaran meskipun
                // penugasan pada jadwal lama sudah dihapus.
                Jadwal::where('periode_pembelajaran_id', $periodeId)
                    ->whereIn('kelas_id_snapshot', $selectedClassIds)
                    ->delete();

                // Simpan seluruh hasil baru.
                // Jenjang yang tidak dipilih tetap dipertahankan.
                Jadwal::insert($scheduleRows);

                SolverLog::create($logData);
            });

            $namaJenjang = collect($jenjang)
                ->map(fn ($item) => $item === 'ula' ? 'Ula' : 'Wustho')
                ->implode(' dan ');

            return redirect()
                ->route('admin.generate-jadwal.index')
                ->with(
                    'success',
                    'Generate jadwal berhasil untuk jenjang ' .
                    $namaJenjang .
                    ' pada periode ' .
                    $periode->nama_periode .
                    '.'
                )
                ->with('solver_result', [
                    'status' => $status,
                    'nama_periode' => $periode->nama_periode,
                    'jumlah_jadwal' => count($scheduleRows),
                    'jumlah_kelas' => count($input['kelas']),
                    'waktu_komputasi_detik' => $logData['solve_time'],
                    'variabel_aktif' => $logData['variabel_aktif'],
                    'jumlah_cabang' => $logData['jumlah_cabang'],
                    'jumlah_konflik' => $logData['jumlah_konflik'],
                    'audit_constraint' => $audit['results'],
                    'total_pelanggaran_constraint' => $audit['total_violations'],
                    
                ]);

        } catch (ValidationException $exception) {
            throw $exception;

        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.generate-jadwal.index')
                ->withErrors([
                    'solver' => 'Proses generate gagal: ' . $exception->getMessage()
                ])
                ->withInput();
        }
    }

    /**
     * Membaca dan memeriksa seluruh data DB
     * sebelum dikirim ke Python.
     */
    private function buildSolverInput(
        array $jenjang,
        int $periodeId
    ): array
    {
        $kelas = Kelas::query()
            ->whereIn('jenjang', $jenjang)
            ->orderBy('jenjang')
            ->orderBy('nama_kelas')
            ->get();

        if ($kelas->isEmpty()) {
            throw ValidationException::withMessages([
                'data' => 'Tidak ada data kelas untuk jenjang yang dipilih.',
            ]);
        }

        $kelasIds = $kelas->pluck('id')->all();

        $slotModels = SlotWaktu::query()
            ->orderBy('kode_slot')
            ->get();

        $slotCodes = $slotModels->pluck('kode_slot')->values()->all();

        sort($slotCodes);

        if ($slotCodes !== ['JP1', 'JP2']) {
            throw ValidationException::withMessages([
                'data' => 'Data Slot Waktu harus berisi tepat dua slot, yaitu JP1 dan JP2. Periksa menu Slot Waktu.',
            ]);
        }

        $kurikulum = KurikulumKelas::query()
            ->with(['kelas', 'mataPelajaran'])
            ->whereIn('kelas_id', $kelasIds)
            ->get();

        if ($kurikulum->isEmpty()) {
            throw ValidationException::withMessages([
                'data' => 'Data kurikulum kelas yang dipilih belum tersedia.',
            ]);
        }

        $errors = [];

        foreach ($kelas as $class) {
            $totalFrekuensi = (int) $kurikulum
                ->where('kelas_id', $class->id)
                ->sum('frekuensi_mingguan');

            if ($totalFrekuensi !== self::JUMLAH_SLOT_PER_KELAS) {
                $errors[] =
                    $class->nama_kelas .
                    ' memiliki total frekuensi kurikulum ' .
                    $totalFrekuensi .
                    ', seharusnya 12 pertemuan per minggu.';
            }
        }

        $penugasan = Penugasan::query()
            ->with(['pengajar', 'mataPelajaran', 'kelas'])
            ->whereIn('kelas_id', $kelasIds)
            ->get();

        $penugasanByCourse = $penugasan->groupBy(
            fn ($item) => $item->kelas_id . ':' . $item->mapel_id
        );

        foreach ($kurikulum as $item) {
            $key = $item->kelas_id . ':' . $item->mapel_id;

            if ($penugasanByCourse->get($key, collect())->isEmpty()) {
                $namaKelas = $item->kelas?->nama_kelas
                    ?? ('Kelas ID ' . $item->kelas_id);

                $namaMapel = $item->mataPelajaran?->nama_mapel
                    ?? ('Mapel ID ' . $item->mapel_id);

                $errors[] =
                    'Belum ada penugasan pengajar untuk ' .
                    $namaKelas . ' – ' . $namaMapel . '.';
            }

            $isTilawatiKhusus =
                strcasecmp(
                    trim((string) ($item->mataPelajaran?->nama_mapel ?? '')),
                    'Tilawati'
                ) === 0
                && in_array(
                    $item->kelas?->nama_kelas,
                    ['Ula 1', 'Ula 2', 'Ula 3'],
                    true
                );

            if (
                $isTilawatiKhusus &&
                (int) $item->frekuensi_mingguan !== 2
            ) {
                $errors[] =
                    $item->kelas->nama_kelas .
                    ' harus memiliki frekuensi Tilawati sebanyak 2 kali seminggu.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages([
                'data' => $errors
            ]);
        }

        $teacherIds = $penugasan
            ->pluck('pengajar_id')
            ->unique()
            ->values()
            ->all();

        $availabilityModels = KetersediaanHari::query()
            ->whereIn('pengajar_id', $teacherIds)
            ->get(['pengajar_id', 'hari']);

        $availabilityByTeacher = $availabilityModels->groupBy('pengajar_id');

        $availableDays = [];

        foreach ($availabilityByTeacher as $teacherId => $rows) {
            $availableDays[(string) $teacherId] = $rows
                ->pluck('hari')
                ->unique()
                ->values()
                ->all();
        }

        // Jadwal aktif dari jenjang yang tidak dipilih menjadi blokir
        // berdasarkan snapshot, sehingga tetap terbaca walaupun penugasan
        // pada jadwal tersebut sudah dihapus (penugasan_id menjadi NULL).
        $blockedSchedules = Jadwal::query()
            ->where('status', 'aktif')
            ->where('periode_pembelajaran_id', $periodeId)
            ->whereNotNull('pengajar_id_snapshot')
            ->whereNotNull('jenjang_snapshot')
            ->whereNotIn('jenjang_snapshot', $jenjang)
            ->get([
                'pengajar_id_snapshot',
                'hari',
                'slot_waktu_id',
            ]);

        $blockedTeacherSlots = $blockedSchedules
            ->map(fn ($schedule) => [
                'pengajar_id' => (int) $schedule->pengajar_id_snapshot,
                'hari' => strtolower(trim((string) $schedule->hari)),
                'slot_waktu_id' => (int) $schedule->slot_waktu_id,
            ])
            ->values()
            ->all();

        return [
            // Metadata periode untuk penyimpanan jadwal oleh Laravel.
            'periode_pembelajaran_id' => $periodeId,

            'hari' => self::HARI,

            'slot_waktu' => $slotModels->map(fn ($slot) => [
                'id' => (int) $slot->id,
                'kode_slot' => $slot->kode_slot,
            ])->values()->all(),

            'kelas' => $kelas->map(fn ($item) => [
                'id' => (int) $item->id,
                'nama_kelas' => $item->nama_kelas,
                'jenjang' => $item->jenjang,
            ])->values()->all(),

            'kurikulum_kelas' => $kurikulum->map(fn ($item) => [
                'kelas_id' => (int) $item->kelas_id,
                'mapel_id' => (int) $item->mapel_id,
                'nama_mapel' => $item->mataPelajaran->nama_mapel,
                'frekuensi_mingguan' => (int) $item->frekuensi_mingguan,
                'nama_kelas' => $item->kelas->nama_kelas,
            ])->values()->all(),

            'penugasan' => $penugasan->map(fn ($item) => [
                'id' => (int) $item->id,
                'pengajar_id' => (int) $item->pengajar_id,
                'nama_pengajar' => $item->pengajar->nama,
                'mapel_id' => (int) $item->mapel_id,
                'nama_mapel' => $item->mataPelajaran->nama_mapel,
                'kelas_id' => (int) $item->kelas_id,
            ])->values()->all(),

            'ketersediaan' => $availableDays,

            'blokir_pengajar' => $blockedTeacherSlots,
        ];
    }

    /**
     * Menjalankan solver Python melalui virtual environment proyek.
     * Mewariskan environment Windows dari proses PHP agar Python
     * tetap dapat menemukan SystemRoot, PATH, TEMP, dan konfigurasi pengguna.
     */
    private function runSolver(array $input): array
    {
        $scriptPath = base_path('solver/run_solver_cli.py');

        if (!is_file($scriptPath)) {
            throw new \RuntimeException(
                'File solver/run_solver_cli.py tidak ditemukan. Salin folder solver dari paket Tahap 2I.'
            );
        }

        // Prioritaskan Python dari virtual environment proyek.
        $pythonInVenv = base_path('.venv/Scripts/python.exe');

        $pythonBinary = is_file($pythonInVenv)
            ? $pythonInVenv
            : env('PYTHON_EXECUTABLE', 'python');

        $workDirectory = storage_path('app/solver');

        File::ensureDirectoryExists($workDirectory);

        $token = bin2hex(random_bytes(8));

        $inputPath = $workDirectory .
            DIRECTORY_SEPARATOR .
            'input_' . $token . '.json';

        $outputPath = $workDirectory .
            DIRECTORY_SEPARATOR .
            'output_' . $token . '.json';

        file_put_contents(
            $inputPath,
            json_encode(
                $input,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_THROW_ON_ERROR
            )
        );

        try {
            /*
             * Ambil seluruh environment yang diwarisi proses PHP.
             * Ini penting di Windows agar child process Python tetap
             * mendapatkan SystemRoot, PATH, TEMP, USERPROFILE, dll.
             */
            $environment = getenv();

            if (!is_array($environment)) {
                $environment = [];
            }

            // Windows biasanya menyediakan SystemRoot, tetapi siapkan fallback.
            $systemRoot = $environment['SystemRoot']
                ?? $environment['SYSTEMROOT']
                ?? 'C:\\Windows';

            $environment['SystemRoot'] = $systemRoot;
            $environment['WINDIR'] = $systemRoot;

            // Pertahankan seluruh PATH yang ada dan pastikan folder sistem tersedia.
            $existingPath = $environment['PATH']
                ?? $environment['Path']
                ?? '';

            $systemPaths = [
                $systemRoot . '\\System32',
                $systemRoot . '\\System32\\Wbem',
                $systemRoot . '\\System32\\WindowsPowerShell\\v1.0',
            ];

            $environment['PATH'] = $existingPath !== ''
                ? $existingPath . PATH_SEPARATOR . implode(PATH_SEPARATOR, $systemPaths)
                : implode(PATH_SEPARATOR, $systemPaths);

            // Python hash seed dibuat tetap untuk proses solver.
            $environment['PYTHONHASHSEED'] = '0';

            // Pastikan Python memiliki lokasi TEMP/TMP yang valid.
            $temporaryDirectory = $environment['TEMP']
                ?? $environment['TMP']
                ?? sys_get_temp_dir();

            $environment['TEMP'] = $temporaryDirectory;
            $environment['TMP'] = $temporaryDirectory;

            $process = new Process(
                [
                    $pythonBinary,
                    $scriptPath,
                    $inputPath,
                    $outputPath,
                ],
                base_path(),
                $environment,
                null,
                180
            );

            $process->run();

            if (!$process->isSuccessful()) {
                $details = trim(
                    $process->getErrorOutput() .
                    "\n" .
                    $process->getOutput()
                );

                throw new \RuntimeException(
                    'Python OR-Tools gagal dijalankan. ' .
                    ($details !== ''
                        ? $details
                        : 'Periksa konfigurasi Python dan environment Windows.')
                );
            }

            if (!is_file($outputPath)) {
                throw new \RuntimeException(
                    'Solver selesai tetapi file hasil JSON tidak ditemukan.'
                );
            }

            $result = json_decode(
                file_get_contents($outputPath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (
                !is_array($result) ||
                !array_key_exists('success', $result)
            ) {
                throw new \RuntimeException(
                    'Format hasil dari Python solver tidak sesuai.'
                );
            }

            return $result;
        } finally {
            if (is_file($inputPath)) {
                @unlink($inputPath);
            }

            if (is_file($outputPath)) {
                @unlink($outputPath);
            }
        }
    }

    /**
     * Memastikan hasil Python lengkap dan
     * seluruh referensi masih ada di data input.
     */
    private function validateSolverSchedule(
        array $result,
        array $input
    ): array {
        $expected = (int) collect($input['kurikulum_kelas'])
            ->sum('frekuensi_mingguan');

        $schedule = $result['jadwal'] ?? null;

        if (
            !is_array($schedule) ||
            count($schedule) !== $expected
        ) {
            throw new \RuntimeException(
                'Jumlah jadwal hasil solver tidak sesuai dengan total kebutuhan kurikulum (' .
                $expected .
                ' slot). Jadwal lama tidak diubah.'
            );
        }

        // Siapkan lookup penugasan berdasarkan ID.
        $assignmentsById = [];
        foreach (($input['penugasan'] ?? []) as $assignment) {
            $assignmentsById[(int) $assignment['id']] = $assignment;
        }

        // Siapkan lookup kelas berdasarkan ID.
        $classesById = [];
        foreach (($input['kelas'] ?? []) as $class) {
            $classesById[(int) $class['id']] = $class;
        }

        $assignmentIds = array_keys($assignmentsById);

        $slotIds = collect($input['slot_waktu'] ?? [])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $allowedDays = self::HARI;
        $rows = [];
        $now = now();

        foreach ($schedule as $index => $item) {
            if (!is_array($item)) {
                throw new \RuntimeException(
                    'Baris jadwal ke-' . ($index + 1) . ' dari solver tidak valid.'
                );
            }

            $assignmentId = (int) ($item['penugasan_id'] ?? 0);
            $slotId = (int) ($item['slot_waktu_id'] ?? 0);
            $day = strtolower(trim((string) ($item['hari'] ?? '')));

            if (
                !in_array($assignmentId, $assignmentIds, true) ||
                !in_array($slotId, $slotIds, true) ||
                !in_array($day, $allowedDays, true)
            ) {
                throw new \RuntimeException(
                    'Solver mengembalikan referensi penugasan, hari, atau slot yang tidak dikenal. Jadwal lama tidak diubah.'
                );
            }

            $assignment = $assignmentsById[$assignmentId];
            $classId = (int) ($assignment['kelas_id'] ?? 0);
            $class = $classesById[$classId] ?? null;

            if ($class === null) {
                throw new \RuntimeException(
                    'Data kelas untuk penugasan ID ' . $assignmentId .
                    ' tidak ditemukan. Jadwal lama tidak diubah.'
                );
            }

            // Identitas ini disalin ke jadwals sebagai snapshot historis.
            $teacherId = (int) ($assignment['pengajar_id'] ?? 0);
            $teacherName = trim((string) ($assignment['nama_pengajar'] ?? ''));
            $className = trim((string) ($class['nama_kelas'] ?? ''));
            $jenjang = strtolower(trim((string) ($class['jenjang'] ?? '')));
            $mapelId = (int) ($assignment['mapel_id'] ?? 0);
            $mapelName = trim((string) ($assignment['nama_mapel'] ?? ''));

            if (
                $teacherId <= 0 ||
                $mapelId <= 0 ||
                $teacherName === '' ||
                $className === '' ||
                !in_array($jenjang, ['ula', 'wustho'], true) ||
                $mapelName === ''
            ) {
                throw new \RuntimeException(
                    'Snapshot identitas pengajar, kelas, jenjang, atau mata pelajaran tidak lengkap pada penugasan ID ' .
                    $assignmentId . '. Jadwal lama tidak diubah.'
                );
            }

            $rows[] = [
                'penugasan_id' => $assignmentId,

                'pengajar_id_snapshot' => $teacherId,
                'nama_pengajar_snapshot' => $teacherName,

                'kelas_id_snapshot' => $classId,
                'nama_kelas_snapshot' => $className,
                'jenjang_snapshot' => $jenjang,

                'mapel_id_snapshot' => $mapelId,
                'nama_mapel_snapshot' => $mapelName,

                'hari' => $day,
                'slot_waktu_id' => $slotId,
                'periode_pembelajaran_id' => (int) $input['periode_pembelajaran_id'],
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return $rows;
    }

    /**
     * Audit independen terhadap hard constraint C1-C9.
     *
     * Audit dilakukan terhadap jadwal hasil solver sebelum database diubah.
     * Untuk C1, jadwal aktif dari jenjang lain yang tidak sedang digenerate
     * ikut diperhitungkan melalui data blokir_pengajar.
     */
    private function auditSolverConstraints(
        array $result,
        array $input
    ): array {
        $schedule = $result['jadwal'] ?? [];

        if (!is_array($schedule)) {
            throw new \RuntimeException(
                'Format daftar jadwal dari solver tidak valid untuk proses audit.'
            );
        }

        $assignmentsById = [];
        foreach (($input['penugasan'] ?? []) as $assignment) {
            $assignmentsById[(int) $assignment['id']] = $assignment;
        }

        $classesById = [];
        foreach (($input['kelas'] ?? []) as $class) {
            $classesById[(int) $class['id']] = $class;
        }

        $curriculumKeys = [];
        foreach (($input['kurikulum_kelas'] ?? []) as $course) {
            $key = (int) $course['kelas_id'] . ':' . (int) $course['mapel_id'];
            $curriculumKeys[$key] = $course;
        }

        $slotCodeById = [];
        foreach (($input['slot_waktu'] ?? []) as $slot) {
            $slotCodeById[(int) $slot['id']] = strtoupper(
                trim((string) $slot['kode_slot'])
            );
        }

        $violations = [
            'C1' => [],
            'C2' => [],
            'C3' => [],
            'C4' => [],
            'C5' => [],
            'C6' => [],
            'C7' => [],
            'C8' => [],
            'C9' => [],
        ];

        $normalizedSchedule = [];

        /*
         * Normalisasi hasil solver dan pemeriksaan C2, C3, C7, dan C9.
         * Identitas pengajar/kelas/mapel selalu diambil dari data penugasan
         * sebagai sumber data, bukan hanya mempercayai nilai keluaran Python.
         */
        foreach ($schedule as $index => $item) {
            if (!is_array($item)) {
                $violations['C2'][] =
                    'Baris jadwal ke-' . ($index + 1) . ' bukan data jadwal yang valid.';
                continue;
            }

            $assignmentId = (int) ($item['penugasan_id'] ?? 0);
            $assignment = $assignmentsById[$assignmentId] ?? null;

            if ($assignment === null) {
                $violations['C2'][] =
                    'Penugasan ID ' . $assignmentId .
                    ' pada hasil solver tidak ditemukan pada data masukan.';
                continue;
            }

            $teacherId = (int) $assignment['pengajar_id'];
            $classId = (int) $assignment['kelas_id'];
            $mapelId = (int) $assignment['mapel_id'];
            $day = strtolower(trim((string) ($item['hari'] ?? '')));
            $slotId = (int) ($item['slot_waktu_id'] ?? 0);

            // C2: data hasil solver harus sama dengan relasi penugasan.
            $outputTeacherId = (int) ($item['pengajar_id'] ?? 0);
            $outputClassId = (int) ($item['kelas_id'] ?? 0);
            $outputMapelId = (int) ($item['mapel_id'] ?? 0);

            if (
                $outputTeacherId !== $teacherId ||
                $outputClassId !== $classId ||
                $outputMapelId !== $mapelId
            ) {
                $violations['C2'][] =
                    'Identitas pengajar/kelas/mapel tidak sesuai dengan penugasan ID ' .
                    $assignmentId . '.';
            }

            // C3: pasangan kelas dan mata pelajaran wajib ada di kurikulum.
            $courseKey = $classId . ':' . $mapelId;
            if (!isset($curriculumKeys[$courseKey])) {
                $violations['C3'][] =
                    'Kelas ID ' . $classId .
                    ' tidak memiliki mapel ID ' . $mapelId .
                    ' pada kurikulum.';
            }

            $normalizedSchedule[] = [
                'penugasan_id' => $assignmentId,
                'pengajar_id' => $teacherId,
                'kelas_id' => $classId,
                'mapel_id' => $mapelId,
                'hari' => $day,
                'slot_waktu_id' => $slotId,
            ];

            // C7: hari jadwal harus termasuk ketersediaan pengajar.
            $teacherAvailability = $input['ketersediaan'][(string) $teacherId]
                ?? $input['ketersediaan'][$teacherId]
                ?? [];

            $teacherAvailability = array_map(
                fn ($availableDay) => strtolower(trim((string) $availableDay)),
                is_array($teacherAvailability) ? $teacherAvailability : []
            );

            if (!in_array($day, $teacherAvailability, true)) {
                $teacherName = $assignment['nama_pengajar']
                    ?? ('Pengajar ID ' . $teacherId);

                $violations['C7'][] =
                    $teacherName . ' dijadwalkan pada hari ' . $day .
                    ', padahal hari tersebut tidak tercatat sebagai hari tersedia.';
            }

            // C9: slot yang dipakai harus terdaftar sebagai JP1 atau JP2.
            $slotCode = $slotCodeById[$slotId] ?? null;
            if (!in_array($slotCode, ['JP1', 'JP2'], true)) {
                $violations['C9'][] =
                    'Jadwal menggunakan slot ID ' . $slotId .
                    ' dengan kode yang tidak termasuk JP1 atau JP2.';
            }
        }

        /*
         * C1: bentrokan pengajar.
         * Gabungkan jadwal baru dengan jadwal aktif jenjang lain yang
         * sebelumnya dikirim Laravel sebagai blokir_pengajar.
         */
        $teacherSlotCounts = [];

        foreach (($input['blokir_pengajar'] ?? []) as $blocked) {
            $teacherId = (int) ($blocked['pengajar_id'] ?? 0);
            $day = strtolower(trim((string) ($blocked['hari'] ?? '')));
            $slotId = (int) ($blocked['slot_waktu_id'] ?? 0);
            $key = $teacherId . ':' . $day . ':' . $slotId;

            $teacherSlotCounts[$key] = ($teacherSlotCounts[$key] ?? 0) + 1;
        }

        foreach ($normalizedSchedule as $item) {
            $key = $item['pengajar_id'] . ':' .
                $item['hari'] . ':' .
                $item['slot_waktu_id'];

            $teacherSlotCounts[$key] = ($teacherSlotCounts[$key] ?? 0) + 1;
        }

        foreach ($teacherSlotCounts as $key => $count) {
            if ($count > 1) {
                $violations['C1'][] =
                    'Ditemukan ' . $count .
                    ' penempatan pengajar pada kombinasi pengajar/hari/slot ' .
                    $key . '.';
            }
        }

        /*
         * C4: jumlah pertemuan tiap pasangan kelas dan mapel harus sama
         * dengan frekuensi pada kurikulum kelas.
         */
        foreach (($input['kurikulum_kelas'] ?? []) as $course) {
            $classId = (int) $course['kelas_id'];
            $mapelId = (int) $course['mapel_id'];
            $expectedFrequency = (int) $course['frekuensi_mingguan'];

            $actualFrequency = 0;
            foreach ($normalizedSchedule as $item) {
                if (
                    $item['kelas_id'] === $classId &&
                    $item['mapel_id'] === $mapelId
                ) {
                    $actualFrequency++;
                }
            }

            if ($actualFrequency !== $expectedFrequency) {
                $className = $classesById[$classId]['nama_kelas']
                    ?? ('Kelas ID ' . $classId);
                $mapelName = $course['nama_mapel']
                    ?? ('Mapel ID ' . $mapelId);

                $violations['C4'][] =
                    $className . ' - ' . $mapelName .
                    ': frekuensi seharusnya ' . $expectedFrequency .
                    ', tetapi ditemukan ' . $actualFrequency . '.';
            }
        }

        /*
         * C5: satu kelas tidak boleh memiliki lebih dari satu jadwal
         * pada hari dan slot waktu yang sama.
         */
        $classSlotCounts = [];
        foreach ($normalizedSchedule as $item) {
            $key = $item['kelas_id'] . ':' .
                $item['hari'] . ':' .
                $item['slot_waktu_id'];

            $classSlotCounts[$key] = ($classSlotCounts[$key] ?? 0) + 1;
        }

        foreach ($classSlotCounts as $key => $count) {
            if ($count > 1) {
                $violations['C5'][] =
                    'Kelas/hari/slot ' . $key .
                    ' memiliki ' . $count . ' kegiatan pembelajaran.';
            }
        }

        /*
         * C6: setiap kelas terpilih harus memiliki tepat satu jadwal
         * pada setiap kombinasi hari dan slot waktu.
         */
        $days = array_map(
            fn ($day) => strtolower(trim((string) $day)),
            $input['hari'] ?? self::HARI
        );
        $slotIds = array_map(
            fn ($slot) => (int) $slot['id'],
            $input['slot_waktu'] ?? []
        );

        foreach (($input['kelas'] ?? []) as $class) {
            $classId = (int) $class['id'];
            foreach ($days as $day) {
                foreach ($slotIds as $slotId) {
                    $key = $classId . ':' . $day . ':' . $slotId;
                    $count = $classSlotCounts[$key] ?? 0;

                    if ($count !== 1) {
                        $className = $class['nama_kelas']
                            ?? ('Kelas ID ' . $classId);

                        $violations['C6'][] =
                            $className . ' pada hari ' . $day .
                            ' dan slot ID ' . $slotId .
                            ' memiliki ' . $count .
                            ' jadwal, seharusnya tepat 1.';
                    }
                }
            }
        }

        /*
         * C8: Tilawati Ula 1, Ula 2, dan Ula 3 wajib dua kali
         * dalam satu minggu dan ditempatkan pada dua hari berbeda.
         */
        $specialTilawatiClasses = ['Ula 1', 'Ula 2', 'Ula 3'];

        foreach (($input['kelas'] ?? []) as $class) {
            $classId = (int) $class['id'];
            $className = trim((string) ($class['nama_kelas'] ?? ''));

            if (!in_array($className, $specialTilawatiClasses, true)) {
                continue;
            }

            $tilawatiCourse = null;
            foreach (($input['kurikulum_kelas'] ?? []) as $course) {
                if (
                    (int) $course['kelas_id'] === $classId &&
                    strtolower(trim((string) ($course['nama_mapel'] ?? ''))) === 'tilawati'
                ) {
                    $tilawatiCourse = $course;
                    break;
                }
            }

            if ($tilawatiCourse === null) {
                $violations['C8'][] =
                    $className . ' tidak memiliki mata pelajaran Tilawati pada kurikulum.';
                continue;
            }

            $mapelId = (int) $tilawatiCourse['mapel_id'];
            $tilawatiRows = array_values(array_filter(
                $normalizedSchedule,
                fn ($item) =>
                    $item['kelas_id'] === $classId &&
                    $item['mapel_id'] === $mapelId
            ));

            $tilawatiDays = array_values(array_unique(
                array_column($tilawatiRows, 'hari')
            ));

            if (
                (int) ($tilawatiCourse['frekuensi_mingguan'] ?? 0) !== 2 ||
                count($tilawatiRows) !== 2 ||
                count($tilawatiDays) !== 2
            ) {
                $violations['C8'][] =
                    $className .
                    ' harus memiliki dua jadwal Tilawati pada dua hari berbeda; ditemukan ' .
                    count($tilawatiRows) . ' jadwal pada ' .
                    count($tilawatiDays) . ' hari.';
            }
        }

        /*
         * Pemeriksaan tambahan C9: daftar slot masukan harus tepat
         * terdiri atas JP1 dan JP2.
         */
        $slotCodes = array_values($slotCodeById);
        sort($slotCodes);

        if ($slotCodes !== ['JP1', 'JP2']) {
            $violations['C9'][] =
                'Data slot waktu tidak terdiri tepat dari JP1 dan JP2.';
        }

        $auditResults = [];
        $totalViolations = 0;

        foreach ($violations as $code => $items) {
            $count = count($items);
            $totalViolations += $count;

            $auditResults[$code] = [
                'jumlah_pelanggaran' => $count,
                'status' => $count === 0 ? 'TERPENUHI' : 'TIDAK TERPENUHI',
                'detail' => $items,
            ];
        }

        return [
            'success' => $totalViolations === 0,
            'total_violations' => $totalViolations,
            'results' => $auditResults,
        ];
    }

}
