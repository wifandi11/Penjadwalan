<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KurikulumKelas;
use App\Models\MataPelajaran;
use App\Models\Pengajar;
use App\Models\Penugasan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenugasanController extends Controller
{
    /**
     * Memastikan pengguna adalah Admin.
     */
    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );
    }

    /**
     * Memastikan jenjang yang dipilih valid.
     */
    private function validJenjang(?string $jenjang): string
    {
        return in_array($jenjang, ['ula', 'wustho'], true)
            ? $jenjang
            : 'ula';
    }

    /**
     * Menampilkan seluruh data penugasan untuk Admin.
     */
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang(
            $request->query('jenjang')
        );

        $kataKunci = trim((string) $request->query('q', ''));

        $query = Penugasan::query()
            ->with(['pengajar', 'mataPelajaran', 'kelas'])
            ->whereHas('kelas', function (Builder $kelasQuery) use ($jenjang) {
                $kelasQuery->where('jenjang', $jenjang);
            });

        if ($kataKunci !== '') {
            $query->where(function (Builder $subQuery) use ($kataKunci) {

                $subQuery->whereHas('pengajar', function (Builder $pengajarQuery) use ($kataKunci) {
                    $pengajarQuery->where(
                        'nama',
                        'like',
                        "%{$kataKunci}%"
                    );
                })

                ->orWhereHas('mataPelajaran', function (Builder $mapelQuery) use ($kataKunci) {
                    $mapelQuery->where(
                        'nama_mapel',
                        'like',
                        "%{$kataKunci}%"
                    );
                })

                ->orWhereHas('kelas', function (Builder $kelasQuery) use ($kataKunci) {
                    $kelasQuery->where(
                        'nama_kelas',
                        'like',
                        "%{$kataKunci}%"
                    );
                });
            });
        }

        $penugasans = $query
            ->orderBy('kelas_id')
            ->orderBy('pengajar_id')
            ->orderBy('mapel_id')
            ->paginate(10)
            ->withQueryString();

        return view('penugasan.index', compact(
            'penugasans',
            'jenjang',
            'kataKunci'
        ));
    }

    /**
     * Menampilkan penugasan milik Pengajar yang sedang login.
     */
    public function teacherIndex(): View
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pengajar',
            403,
            'Halaman ini hanya dapat diakses Pengajar.'
        );

        // Mengambil data pengajar berdasarkan akun yang login.
        $pengajar = Pengajar::query()
            ->where('user_id', auth()->id())
            ->first();

        if (!$pengajar) {
            abort(
                403,
                'Data pengajar belum terhubung dengan akun Anda. Hubungi Admin.'
            );
        }

        // Pengajar hanya melihat penugasan miliknya sendiri.
        $penugasans = Penugasan::query()
            ->with(['kelas', 'mataPelajaran'])
            ->where('pengajar_id', $pengajar->id)
            ->orderBy('kelas_id')
            ->orderBy('mapel_id')
            ->paginate(10);

        return view('penugasan.teacher-index', compact(
            'pengajar',
            'penugasans'
        ));
    }

    /**
     * Menampilkan form tambah penugasan untuk Admin.
     */
    public function create(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang(
            $request->query('jenjang')
        );

        $kelasList = Kelas::query()
            ->where('jenjang', $jenjang)
            ->with(['kurikulum.mataPelajaran'])
            ->orderBy('nama_kelas')
            ->get();

        $selectedKelasId = $request->query('kelas_id');

        if (
            $selectedKelasId &&
            !$kelasList->contains('id', (int) $selectedKelasId)
        ) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas tidak ditemukan pada jenjang yang dipilih.',
            ]);
        }

        return view('penugasan.form', [
            'mode' => 'create',
            'jenjang' => $jenjang,
            'kelasList' => $kelasList,
            'pengajars' => Pengajar::query()
                ->orderBy('nama')
                ->get(),
            'penugasan' => new Penugasan(),
            'selectedKelasId' => $selectedKelasId,
            'selectedMapelId' => null,
        ]);
    }

    /**
     * Menyimpan data penugasan baru oleh Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $this->validateAssignment($request);

        $this->assertCurriculumCombination(
            $data['kelas_id'],
            $data['mapel_id']
        );

        $this->assertNotDuplicate(
            $data['pengajar_id'],
            $data['mapel_id'],
            $data['kelas_id']
        );

        DB::transaction(function () use ($data) {
            Penugasan::create([
                'pengajar_id' => $data['pengajar_id'],
                'mapel_id' => $data['mapel_id'],
                'kelas_id' => $data['kelas_id'],
            ]);
        });

        return redirect()
            ->route('admin.penugasan.index', [
                'jenjang' => $data['jenjang'],
            ])
            ->with(
                'success',
                'Data penugasan pengajar berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan form edit penugasan untuk Admin.
     */
    public function edit(Penugasan $penugasan): View
    {
        $this->ensureAdmin();

        $penugasan->load([
            'kelas',
            'pengajar',
            'mataPelajaran'
        ]);

        $jenjang = $penugasan->kelas->jenjang;

        $kelasList = Kelas::query()
            ->where('jenjang', $jenjang)
            ->with(['kurikulum.mataPelajaran'])
            ->orderBy('nama_kelas')
            ->get();

        return view('penugasan.form', [
            'mode' => 'edit',
            'jenjang' => $jenjang,
            'kelasList' => $kelasList,
            'pengajars' => Pengajar::query()
                ->orderBy('nama')
                ->get(),
            'penugasan' => $penugasan,
            'selectedKelasId' => $penugasan->kelas_id,
            'selectedMapelId' => $penugasan->mapel_id,
        ]);
    }

    /**
     * Memperbarui penugasan oleh Admin.
     */
    public function update(
        Request $request,
        Penugasan $penugasan
    ): RedirectResponse {
        $this->ensureAdmin();

        $data = $this->validateAssignment($request);

        $this->assertCurriculumCombination(
            $data['kelas_id'],
            $data['mapel_id']
        );

        $this->assertNotDuplicate(
            $data['pengajar_id'],
            $data['mapel_id'],
            $data['kelas_id'],
            $penugasan->id
        );

        if ($penugasan->jadwals()->exists()) {
            return redirect()
                ->route('admin.penugasan.index', [
                    'jenjang' => $penugasan->kelas->jenjang,
                ])
                ->with(
                    'error',
                    'Penugasan tidak dapat diubah karena sudah digunakan pada hasil jadwal. Hapus/generate ulang jadwal terlebih dahulu.'
                );
        }

        $penugasan->update([
            'pengajar_id' => $data['pengajar_id'],
            'mapel_id' => $data['mapel_id'],
            'kelas_id' => $data['kelas_id'],
        ]);

        return redirect()
            ->route('admin.penugasan.index', [
                'jenjang' => $data['jenjang'],
            ])
            ->with(
                'success',
                'Data penugasan pengajar berhasil diperbarui.'
            );
    }

    /**
     * Menghapus penugasan oleh Admin.
     */
    public function destroy(Penugasan $penugasan): RedirectResponse
    {
        $this->ensureAdmin();

        $jenjang = $penugasan->kelas->jenjang;

        if ($penugasan->jadwals()->exists()) {
            return redirect()
                ->route('admin.penugasan.index', [
                    'jenjang' => $jenjang,
                ])
                ->with(
                    'error',
                    'Penugasan tidak dapat dihapus karena sudah digunakan pada hasil jadwal.'
                );
        }

        $penugasan->delete();

        return redirect()
            ->route('admin.penugasan.index', [
                'jenjang' => $jenjang,
            ])
            ->with(
                'success',
                'Data penugasan berhasil dihapus.'
            );
    }

    /** Mengambil profil Pengajar yang terhubung dengan akun login. */
    private function currentTeacher(): Pengajar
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

        return $pengajar;
    }

    /** Form tambah penugasan oleh Pengajar untuk dirinya sendiri. */
    public function teacherCreate(): View
    {
        $pengajar = $this->currentTeacher();

        $kelasList = Kelas::query()
            ->with(['kurikulum.mataPelajaran'])
            ->orderBy('jenjang')
            ->orderBy('nama_kelas')
            ->get();

        return view('penugasan.teacher-form', [
            'mode' => 'create',
            'pengajar' => $pengajar,
            'kelasList' => $kelasList,
            'penugasan' => new Penugasan(),
            'selectedKelasId' => old('kelas_id'),
            'selectedMapelId' => old('mapel_id'),
            'selectedJenjang' => old('jenjang', 'ula'),
        ]);
    }

    /** Simpan penugasan dengan pengajar_id dari akun login, bukan dari form. */
    public function teacherStore(Request $request): RedirectResponse
    {
        $pengajar = $this->currentTeacher();

        $data = $request->validate([
            'jenjang' => ['required', 'in:ula,wustho'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mapel_id' => ['required', 'integer', 'exists:mata_pelajarans,id'],
        ], [
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak ditemukan.',
        ]);

        $this->assertCurriculumCombination(
            (int) $data['kelas_id'],
            (int) $data['mapel_id']
        );

        $this->assertNotDuplicate(
            (int) $pengajar->id,
            (int) $data['mapel_id'],
            (int) $data['kelas_id']
        );

        Penugasan::create([
            'pengajar_id' => $pengajar->id,
            'kelas_id' => $data['kelas_id'],
            'mapel_id' => $data['mapel_id'],
        ]);

        return redirect()
            ->route('pengajar.penugasan.index')
            ->with('success', 'Penugasan berhasil ditambahkan. Admin juga dapat melihat data ini.');
    }

    /** Form edit hanya untuk penugasan milik Pengajar yang login. */
    public function teacherEdit(Penugasan $penugasan): View
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $penugasan->pengajar_id === (int) $pengajar->id, 404);

        if ($penugasan->jadwals()->exists()) {
            return redirect()
                ->route('pengajar.penugasan.index')
                ->with('error', 'Penugasan tidak dapat diubah karena sudah digunakan pada hasil jadwal. Hubungi Admin untuk penjadwalan ulang.');
        }

        $penugasan->load(['kelas', 'mataPelajaran']);

        $kelasList = Kelas::query()
            ->with(['kurikulum.mataPelajaran'])
            ->orderBy('jenjang')
            ->orderBy('nama_kelas')
            ->get();

        return view('penugasan.teacher-form', [
            'mode' => 'edit',
            'pengajar' => $pengajar,
            'kelasList' => $kelasList,
            'penugasan' => $penugasan,
            'selectedKelasId' => old('kelas_id', $penugasan->kelas_id),
            'selectedMapelId' => old('mapel_id', $penugasan->mapel_id),
            'selectedJenjang' => old('jenjang', $penugasan->kelas?->jenjang ?? 'ula'),
        ]);
    }

    /** Perbarui penugasan dengan tetap mengunci pemiliknya ke akun login. */
    public function teacherUpdate(Request $request, Penugasan $penugasan): RedirectResponse
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $penugasan->pengajar_id === (int) $pengajar->id, 404);

        if ($penugasan->jadwals()->exists()) {
            return redirect()
                ->route('pengajar.penugasan.index')
                ->with('error', 'Penugasan tidak dapat diubah karena sudah digunakan pada hasil jadwal.');
        }

        $data = $request->validate([
            'jenjang' => ['required', 'in:ula,wustho'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mapel_id' => ['required', 'integer', 'exists:mata_pelajarans,id'],
        ], [
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak ditemukan.',
        ]);

        $this->assertCurriculumCombination(
            (int) $data['kelas_id'],
            (int) $data['mapel_id']
        );

        $this->assertNotDuplicate(
            (int) $pengajar->id,
            (int) $data['mapel_id'],
            (int) $data['kelas_id'],
            (int) $penugasan->id
        );

        $penugasan->update([
            'kelas_id' => $data['kelas_id'],
            'mapel_id' => $data['mapel_id'],
        ]);

        return redirect()
            ->route('pengajar.penugasan.index')
            ->with('success', 'Penugasan berhasil diperbarui.');
    }

    /** Hapus hanya penugasan milik Pengajar yang belum dipakai jadwal. */
    public function teacherDestroy(Penugasan $penugasan): RedirectResponse
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $penugasan->pengajar_id === (int) $pengajar->id, 404);

        if ($penugasan->jadwals()->exists()) {
            return redirect()
                ->route('pengajar.penugasan.index')
                ->with('error', 'Penugasan tidak dapat dihapus karena sudah digunakan pada hasil jadwal.');
        }

        $penugasan->delete();

        return redirect()
            ->route('pengajar.penugasan.index')
            ->with('success', 'Penugasan berhasil dihapus.');
    }

    /**
     * Validasi data penugasan.
     */
    private function validateAssignment(Request $request): array
    {
        return $request->validate([
            'jenjang' => [
                'required',
                'in:ula,wustho',
            ],

            'pengajar_id' => [
                'required',
                'integer',
                'exists:pengajars,id',
            ],

            'kelas_id' => [
                'required',
                'integer',
                'exists:kelas,id',
            ],

            'mapel_id' => [
                'required',
                'integer',
                'exists:mata_pelajarans,id',
            ],
        ], [
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'pengajar_id.required' => 'Pengajar wajib dipilih.',
            'pengajar_id.exists' => 'Pengajar yang dipilih tidak ditemukan.',
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'mapel_id.required' => 'Mata pelajaran wajib dipilih.',
            'mapel_id.exists' => 'Mata pelajaran yang dipilih tidak ditemukan.',
        ]);
    }

    /**
     * Memastikan mata pelajaran sesuai kurikulum kelas.
     */
    private function assertCurriculumCombination(
        int $kelasId,
        int $mapelId
    ): void {
        $valid = KurikulumKelas::query()
            ->where('kelas_id', $kelasId)
            ->where('mapel_id', $mapelId)
            ->exists();

        if (!$valid) {
            throw ValidationException::withMessages([
                'mapel_id' =>
                    'Mata pelajaran tersebut belum terdaftar pada kurikulum kelas yang dipilih. Tambahkan terlebih dahulu melalui menu Data Mapel.',
            ]);
        }

        $kelas = Kelas::findOrFail($kelasId);

        request()->validate([
            'jenjang' => [
                function ($attribute, $value, $fail) use ($kelas) {
                    if ($kelas->jenjang !== $value) {
                        $fail(
                            'Jenjang tidak sesuai dengan kelas yang dipilih.'
                        );
                    }
                },
            ],
        ]);
    }

    /**
     * Mencegah kombinasi pengajar, mata pelajaran,
     * dan kelas yang sama terdaftar dua kali.
     */
    private function assertNotDuplicate(
        int $pengajarId,
        int $mapelId,
        int $kelasId,
        ?int $ignoreId = null
    ): void {
        $query = Penugasan::query()
            ->where('pengajar_id', $pengajarId)
            ->where('mapel_id', $mapelId)
            ->where('kelas_id', $kelasId);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'pengajar_id' =>
                    'Kombinasi pengajar, mata pelajaran, dan kelas tersebut sudah terdaftar.',
            ]);
        }
    }
}
