<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\KetersediaanHari;
use App\Models\Pengajar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KetersediaanHariController extends Controller
{
    private const HARI = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    private function ensureAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );
    }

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

    /** Urutan hari menggunakan CASE agar kompatibel dengan SQL Server dan MySQL. */
    private function orderByHari($query)
    {
        return $query->orderByRaw(
            "CASE LOWER(hari)
                WHEN 'senin' THEN 1
                WHEN 'selasa' THEN 2
                WHEN 'rabu' THEN 3
                WHEN 'kamis' THEN 4
                WHEN 'jumat' THEN 5
                WHEN 'sabtu' THEN 6
                ELSE 7
            END"
        );
    }

    // ========================= ADMIN =========================

    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $kataKunci = trim((string) $request->query('q', ''));

        $pengajars = Pengajar::query()
            ->when($kataKunci !== '', function ($query) use ($kataKunci) {
                $query->where('nama', 'like', '%' . $kataKunci . '%');
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $hariTerpilih = KetersediaanHari::query()
            ->whereIn('pengajar_id', $pengajars->getCollection()->pluck('id'))
            ->get(['pengajar_id', 'hari'])
            ->groupBy('pengajar_id')
            ->map(function ($rows) {
                return $rows->map(function ($row) {
                    return strtolower(trim((string) $row->hari));
                })->unique()->values()->all();
            });

        $hariList = self::HARI;

        return view('ketersediaan_hari.index', compact(
            'pengajars',
            'hariTerpilih',
            'hariList',
            'kataKunci'
        ));
    }

    /** Simpan pilihan hari untuk satu pengajar dari matriks Admin. */
    public function updateTeacherMatrix(Request $request, Pengajar $pengajar): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'hari' => ['nullable', 'array'],
            'hari.*' => ['required', 'string', 'in:' . implode(',', self::HARI), 'distinct'],
        ], [
            'hari.*.in' => 'Pilihan hari tidak valid.',
            'hari.*.distinct' => 'Ada pilihan hari yang terduplikasi.',
        ]);

        $error = $this->syncTeacherAvailability($pengajar, $data['hari'] ?? []);

        if ($error !== null) {
            return redirect()->route('admin.ketersediaan.index', [
                'q' => $request->query('q'),
                'page' => $request->query('page'),
            ])->with('error', $pengajar->nama . ': ' . $error);
        }

        return redirect()->route('admin.ketersediaan.index', [
            'q' => $request->query('q'),
            'page' => $request->query('page'),
        ])->with('success', 'Ketersediaan hari ' . $pengajar->nama . ' berhasil disimpan.');
    }

    public function create(): View
    {
        $this->ensureAdmin();

        return view('ketersediaan_hari.form', [
            'mode' => 'create',
            'ketersediaanHari' => new KetersediaanHari(),
            'pengajars' => Pengajar::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $this->validateData($request);

        $sudahAda = KetersediaanHari::query()
            ->where('pengajar_id', $data['pengajar_id'])
            ->where('hari', $data['hari'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'hari' => 'Hari tersebut sudah terdaftar sebagai hari tersedia untuk pengajar ini.',
            ]);
        }

        KetersediaanHari::create($data);

        return redirect()->route('admin.ketersediaan.index')
            ->with('success', 'Data ketersediaan hari berhasil ditambahkan.');
    }

    public function edit(KetersediaanHari $ketersediaanHari): View
    {
        $this->ensureAdmin();
        $ketersediaanHari->load('pengajar');

        return view('ketersediaan_hari.form', [
            'mode' => 'edit',
            'ketersediaanHari' => $ketersediaanHari,
            'pengajars' => Pengajar::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, KetersediaanHari $ketersediaanHari): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $this->validateData($request);

        $duplikat = KetersediaanHari::query()
            ->where('pengajar_id', $data['pengajar_id'])
            ->where('hari', $data['hari'])
            ->where('id', '!=', $ketersediaanHari->id)
            ->exists();

        if ($duplikat) {
            return back()->withInput()->withErrors([
                'hari' => 'Hari tersebut sudah terdaftar sebagai hari tersedia untuk pengajar ini.',
            ]);
        }

        $hariLamaDihapus = (int) $ketersediaanHari->pengajar_id !== (int) $data['pengajar_id']
            || $ketersediaanHari->hari !== $data['hari'];

        if ($hariLamaDihapus && $this->hasScheduleOnDay((int) $ketersediaanHari->pengajar_id, $ketersediaanHari->hari)) {
            return redirect()->route('admin.ketersediaan.index')->with(
                'error',
                'Ketersediaan tidak dapat diubah karena hari tersebut sudah digunakan pada hasil jadwal. Hapus atau generate ulang jadwal terlebih dahulu.'
            );
        }

        $ketersediaanHari->update($data);

        return redirect()->route('admin.ketersediaan.index')
            ->with('success', 'Data ketersediaan hari berhasil diperbarui.');
    }

    public function destroy(KetersediaanHari $ketersediaanHari): RedirectResponse
    {
        $this->ensureAdmin();

        if ($this->hasScheduleOnDay((int) $ketersediaanHari->pengajar_id, $ketersediaanHari->hari)) {
            return redirect()->route('admin.ketersediaan.index')->with(
                'error',
                'Ketersediaan tidak dapat dihapus karena hari tersebut sudah digunakan pada hasil jadwal. Hapus atau generate ulang jadwal terlebih dahulu.'
            );
        }

        $ketersediaanHari->delete();

        return redirect()->route('admin.ketersediaan.index')
            ->with('success', 'Data ketersediaan hari berhasil dihapus.');
    }

    // ========================= PENGAJAR =========================

    public function teacherIndex(): View
    {
        $pengajar = $this->currentTeacher();

        $hariTerpilih = KetersediaanHari::query()
            ->where('pengajar_id', $pengajar->id)
            ->get(['hari'])
            ->map(function ($row) {
                return strtolower(trim((string) $row->hari));
            })
            ->unique()
            ->values()
            ->all();

        $hariList = self::HARI;

        return view('ketersediaan_hari.teacher-index', compact(
            'pengajar',
            'hariTerpilih',
            'hariList'
        ));
    }

    /** Simpan pilihan hari untuk pengajar yang sedang login. */
    public function teacherUpdateMatrix(Request $request): RedirectResponse
    {
        $pengajar = $this->currentTeacher();

        $data = $request->validate([
            'hari' => ['nullable', 'array'],
            'hari.*' => ['required', 'string', 'in:' . implode(',', self::HARI), 'distinct'],
        ], [
            'hari.*.in' => 'Pilihan hari tidak valid.',
            'hari.*.distinct' => 'Ada pilihan hari yang terduplikasi.',
        ]);

        $error = $this->syncTeacherAvailability($pengajar, $data['hari'] ?? []);

        if ($error !== null) {
            return redirect()->route('pengajar.ketersediaan.index')
                ->with('error', $error);
        }

        return redirect()->route('pengajar.ketersediaan.index')
            ->with('success', 'Ketersediaan hari berhasil disimpan.');
    }

    public function teacherCreate(): View
    {
        $pengajar = $this->currentTeacher();

        return view('ketersediaan_hari.teacher-form', [
            'mode' => 'create',
            'pengajar' => $pengajar,
            'ketersediaanHari' => new KetersediaanHari(),
        ]);
    }

    public function teacherStore(Request $request): RedirectResponse
    {
        $pengajar = $this->currentTeacher();

        $data = $request->validate([
            'hari' => ['required', 'in:' . implode(',', self::HARI)],
        ], [
            'hari.required' => 'Hari ketersediaan wajib dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
        ]);

        $sudahAda = KetersediaanHari::query()
            ->where('pengajar_id', $pengajar->id)
            ->where('hari', $data['hari'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'hari' => 'Hari tersebut sudah terdaftar sebagai hari tersedia Anda.',
            ]);
        }

        KetersediaanHari::create([
            'pengajar_id' => $pengajar->id,
            'hari' => $data['hari'],
        ]);

        return redirect()->route('pengajar.ketersediaan.index')
            ->with('success', 'Hari ketersediaan berhasil ditambahkan.');
    }

    public function teacherEdit(KetersediaanHari $ketersediaanHari): View
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $ketersediaanHari->pengajar_id === (int) $pengajar->id, 404);

        return view('ketersediaan_hari.teacher-form', [
            'mode' => 'edit',
            'pengajar' => $pengajar,
            'ketersediaanHari' => $ketersediaanHari,
        ]);
    }

    public function teacherUpdate(Request $request, KetersediaanHari $ketersediaanHari): RedirectResponse
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $ketersediaanHari->pengajar_id === (int) $pengajar->id, 404);

        $data = $request->validate([
            'hari' => ['required', 'in:' . implode(',', self::HARI)],
        ], [
            'hari.required' => 'Hari ketersediaan wajib dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
        ]);

        $duplikat = KetersediaanHari::query()
            ->where('pengajar_id', $pengajar->id)
            ->where('hari', $data['hari'])
            ->where('id', '!=', $ketersediaanHari->id)
            ->exists();

        if ($duplikat) {
            return back()->withInput()->withErrors([
                'hari' => 'Hari tersebut sudah terdaftar sebagai hari tersedia Anda.',
            ]);
        }

        if ($ketersediaanHari->hari !== $data['hari']
            && $this->hasScheduleOnDay((int) $pengajar->id, $ketersediaanHari->hari)) {
            return redirect()->route('pengajar.ketersediaan.index')->with(
                'error',
                'Hari tidak dapat diubah karena sudah digunakan pada hasil jadwal. Hubungi Admin untuk penjadwalan ulang.'
            );
        }

        $ketersediaanHari->update(['hari' => $data['hari']]);

        return redirect()->route('pengajar.ketersediaan.index')
            ->with('success', 'Hari ketersediaan berhasil diperbarui.');
    }

    public function teacherDestroy(KetersediaanHari $ketersediaanHari): RedirectResponse
    {
        $pengajar = $this->currentTeacher();
        abort_unless((int) $ketersediaanHari->pengajar_id === (int) $pengajar->id, 404);

        if ($this->hasScheduleOnDay((int) $pengajar->id, $ketersediaanHari->hari)) {
            return redirect()->route('pengajar.ketersediaan.index')->with(
                'error',
                'Hari tidak dapat dihapus karena sudah digunakan pada hasil jadwal. Hubungi Admin untuk penjadwalan ulang.'
            );
        }

        $ketersediaanHari->delete();

        return redirect()->route('pengajar.ketersediaan.index')
            ->with('success', 'Hari ketersediaan berhasil dihapus.');
    }

    // ========================= VALIDASI BERSAMA =========================

    /**
     * Menyelaraskan checkbox dengan tabel ketersediaan_haris.
     * Hari yang sudah dipakai jadwal tersimpan tidak boleh dihapus,
     * agar jadwal lama tidak melanggar constraint ketersediaan.
     */
    private function syncTeacherAvailability(Pengajar $pengajar, array $hariDipilih): ?string
    {
        $hariDipilih = collect($hariDipilih)
            ->map(fn ($hari) => strtolower(trim((string) $hari)))
            ->filter(fn ($hari) => in_array($hari, self::HARI, true))
            ->unique()
            ->values();

        $barisLama = KetersediaanHari::query()
            ->where('pengajar_id', $pengajar->id)
            ->get();

        $lamaByHari = $barisLama->keyBy(function ($row) {
            return strtolower(trim((string) $row->hari));
        });

        $hariDihapus = $lamaByHari->keys()->filter(function ($hari) use ($hariDipilih) {
            return !$hariDipilih->contains($hari);
        });

        foreach ($hariDihapus as $hari) {
            if ($this->hasScheduleOnDay((int) $pengajar->id, $hari)) {
                return 'Hari ' . ucfirst($hari) . ' tidak dapat dihapus karena sudah digunakan pada hasil jadwal. Hubungi Admin untuk penjadwalan ulang terlebih dahulu.';
            }
        }

        DB::transaction(function () use ($pengajar, $hariDipilih, $lamaByHari, $hariDihapus) {
            foreach ($hariDihapus as $hari) {
                $lamaByHari->get($hari)?->delete();
            }

            foreach ($hariDipilih as $hari) {
                if (!$lamaByHari->has($hari)) {
                    KetersediaanHari::create([
                        'pengajar_id' => $pengajar->id,
                        'hari' => $hari,
                    ]);
                }
            }
        });

        return null;
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'pengajar_id' => ['required', 'integer', 'exists:pengajars,id'],
            'hari' => ['required', 'in:' . implode(',', self::HARI)],
        ], [
            'pengajar_id.required' => 'Pengajar wajib dipilih.',
            'pengajar_id.exists' => 'Pengajar yang dipilih tidak ditemukan.',
            'hari.required' => 'Hari ketersediaan wajib dipilih.',
            'hari.in' => 'Hari yang dipilih tidak valid.',
        ]);
    }

    private function hasScheduleOnDay(int $pengajarId, string $hari): bool
    {
        return Jadwal::query()
            ->whereRaw('LOWER(hari) = ?', [strtolower(trim($hari))])
            ->whereHas('penugasan', function ($query) use ($pengajarId) {
                $query->where('pengajar_id', $pengajarId);
            })
            ->exists();
    }
}
