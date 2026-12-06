<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\KurikulumKelas;
use App\Models\MataPelajaran;
use App\Models\Penugasan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MapelController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );
    }

    private function validJenjang(?string $jenjang): string
    {
        return in_array($jenjang, ['ula', 'wustho'], true) ? $jenjang : 'ula';
    }

    /**
     * Cari master mata pelajaran tanpa membedakan kapitalisasi.
     * Satu master mapel dapat digunakan oleh beberapa kelas/jenjang.
     */
    private function findOrCreateMapel(string $namaMapel): MataPelajaran
    {
        $namaMapel = trim($namaMapel);

        $mapel = MataPelajaran::query()
            ->whereRaw('LOWER(nama_mapel) = ?', [mb_strtolower($namaMapel)])
            ->first();

        if ($mapel) {
            return $mapel;
        }

        return MataPelajaran::create(['nama_mapel' => $namaMapel]);
    }

    /** Halaman ringkasan kurikulum per jenjang, sesuai rancangan Gambar 3.14. */
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang($request->query('jenjang'));

        $kelasList = Kelas::query()
            ->where('jenjang', $jenjang)
            ->with(['kurikulum.mataPelajaran'])
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $jumlahMapelKelas = KurikulumKelas::whereHas('kelas', function ($query) use ($jenjang) {
            $query->where('jenjang', $jenjang);
        })->count();

        return view('mapel.index', compact('kelasList', 'jenjang', 'jumlahMapelKelas'));
    }

    /** Menampilkan daftar mapel yang terkait dengan satu kelas. */
    public function manage(Kelas $kelas): View
    {
        $this->ensureAdmin();

        $kelas->load(['kurikulum.mataPelajaran']);

        return view('mapel.manage', compact('kelas'));
    }

    /** Form menambahkan mapel ke kurikulum kelas. */
    public function create(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang($request->query('jenjang'));
        $kelasList = Kelas::where('jenjang', $jenjang)->orderBy('nama_kelas')->get();
        $selectedKelasId = $request->query('kelas_id');

        if ($selectedKelasId) {
            $selectedKelas = $kelasList->firstWhere('id', (int) $selectedKelasId);
            abort_unless($selectedKelas, 404, 'Kelas tidak ditemukan pada jenjang yang dipilih.');
        }

        return view('mapel.form', [
            'mode' => 'create',
            'jenjang' => $jenjang,
            'kelasList' => $kelasList,
            'selectedKelasId' => $selectedKelasId,
            'kurikulum' => new KurikulumKelas(),
            'mapelName' => '',
        ]);
    }

    /** Simpan hubungan mapel dengan kelas pada tabel kurikulum_kelas. */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'jenjang' => ['required', 'in:ula,wustho'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'frekuensi_mingguan' => ['required', 'integer', 'min:1', 'max:6'],
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'frekuensi_mingguan.required' => 'Frekuensi mingguan wajib diisi.',
            'frekuensi_mingguan.min' => 'Frekuensi minimal 1 kali per minggu.',
            'frekuensi_mingguan.max' => 'Frekuensi maksimal 6 kali per minggu.',
        ]);

        $kelas = Kelas::findOrFail($data['kelas_id']);
        if ($kelas->jenjang !== $data['jenjang']) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas yang dipilih tidak sesuai dengan jenjang aktif.',
            ]);
        }

        DB::transaction(function () use ($data, $kelas) {
            $mapel = $this->findOrCreateMapel($data['nama_mapel']);

            $sudahAda = KurikulumKelas::where('kelas_id', $kelas->id)
                ->where('mapel_id', $mapel->id)
                ->exists();

            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'nama_mapel' => 'Mata pelajaran tersebut sudah terdaftar pada kelas ini.',
                ]);
            }

            KurikulumKelas::create([
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapel->id,
                'frekuensi_mingguan' => $data['frekuensi_mingguan'],
            ]);
        });

        return redirect()->route('admin.mapel.kelas', $kelas)
            ->with('success', 'Mata pelajaran berhasil ditambahkan ke kurikulum kelas.');
    }

    /** Form edit hubungan mapel-kelas dan frekuensinya. */
    public function edit(KurikulumKelas $kurikulum): View
    {
        $this->ensureAdmin();

        $kurikulum->load(['kelas', 'mataPelajaran']);

        return view('mapel.form', [
            'mode' => 'edit',
            'jenjang' => $kurikulum->kelas->jenjang,
            'kelasList' => collect([$kurikulum->kelas]),
            'selectedKelasId' => $kurikulum->kelas_id,
            'kurikulum' => $kurikulum,
            'mapelName' => $kurikulum->mataPelajaran->nama_mapel,
        ]);
    }

    /** Perbarui mapel pada satu kelas tanpa mengubah master mapel di kelas lain. */
    public function update(Request $request, KurikulumKelas $kurikulum): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama_mapel' => ['required', 'string', 'max:255'],
            'frekuensi_mingguan' => ['required', 'integer', 'min:1', 'max:6'],
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'frekuensi_mingguan.required' => 'Frekuensi mingguan wajib diisi.',
            'frekuensi_mingguan.min' => 'Frekuensi minimal 1 kali per minggu.',
            'frekuensi_mingguan.max' => 'Frekuensi maksimal 6 kali per minggu.',
        ]);

        $kelas = $kurikulum->kelas;
        $mapelBaru = $this->findOrCreateMapel($data['nama_mapel']);

        $duplikat = KurikulumKelas::where('kelas_id', $kelas->id)
            ->where('mapel_id', $mapelBaru->id)
            ->where('id', '!=', $kurikulum->id)
            ->exists();

        if ($duplikat) {
            throw ValidationException::withMessages([
                'nama_mapel' => 'Mata pelajaran tersebut sudah terdaftar pada kelas ini.',
            ]);
        }

        $kurikulum->update([
            'mapel_id' => $mapelBaru->id,
            'frekuensi_mingguan' => $data['frekuensi_mingguan'],
        ]);

        return redirect()->route('admin.mapel.kelas', $kelas)
            ->with('success', 'Data kurikulum kelas berhasil diperbarui.');
    }

    /** Hapus hubungan kurikulum hanya jika belum dipakai pada penugasan pengajar. */
    public function destroy(KurikulumKelas $kurikulum): RedirectResponse
    {
        $this->ensureAdmin();

        $kelas = $kurikulum->kelas;
        $digunakanPenugasan = Penugasan::where('kelas_id', $kurikulum->kelas_id)
            ->where('mapel_id', $kurikulum->mapel_id)
            ->exists();

        if ($digunakanPenugasan) {
            return redirect()->route('admin.mapel.kelas', $kelas)
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena sudah digunakan pada Data Penugasan.');
        }

        $kurikulum->delete();

        return redirect()->route('admin.mapel.kelas', $kelas)
            ->with('success', 'Mata pelajaran berhasil dihapus dari kurikulum kelas.');
    }
}
