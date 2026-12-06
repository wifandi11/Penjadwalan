<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class KelasController extends Controller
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
        return in_array($jenjang, ['ula', 'wustho'], true)
            ? $jenjang
            : 'ula';
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang($request->query('jenjang'));

        $kelasList = Kelas::query()
            ->where('jenjang', $jenjang)
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        $jumlahUla = Kelas::where('jenjang', 'ula')->count();
        $jumlahWustho = Kelas::where('jenjang', 'wustho')->count();

        return view('kelas.index', compact(
            'kelasList',
            'jenjang',
            'jumlahUla',
            'jumlahWustho'
        ));
    }

    public function create(Request $request): View
    {
        $this->ensureAdmin();

        $jenjang = $this->validJenjang($request->query('jenjang'));

        return view('kelas.form', [
            'kelas' => new Kelas(['jenjang' => $jenjang]),
            'jenjang' => $jenjang,
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas'),
            ],
            'jenjang' => [
                'required',
                Rule::in(['ula', 'wustho']),
            ],
            'kapasitas' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas tersebut sudah digunakan.',
            'jenjang.required' => 'Jenjang kelas wajib ditentukan.',
            'jenjang.in' => 'Jenjang hanya boleh Ula atau Wustho.',
            'kapasitas.required' => 'Kapasitas kelas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas kelas harus berupa bilangan bulat.',
            'kapasitas.min' => 'Kapasitas kelas minimal 1 santri.',
        ]);

        Kelas::create($data);

        return redirect()
            ->route('admin.kelas.index', [
                'jenjang' => $data['jenjang'],
            ])
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas): View
    {
        $this->ensureAdmin();

        return view('kelas.form', [
            'kelas' => $kelas,
            'jenjang' => $kelas->jenjang,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
            'kapasitas' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas tersebut sudah digunakan.',
            'kapasitas.required' => 'Kapasitas kelas wajib diisi.',
            'kapasitas.integer' => 'Kapasitas kelas harus berupa bilangan bulat.',
            'kapasitas.min' => 'Kapasitas kelas minimal 1 santri.',
        ]);

        // Jenjang tetap tidak diubah pada form edit.
        // Hal ini untuk melindungi hubungan kelas dengan kurikulum dan penugasan.
        $kelas->update($data);

        return redirect()
            ->route('admin.kelas.index', [
                'jenjang' => $kelas->jenjang,
            ])
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        $this->ensureAdmin();

        // Lindungi relasi kurikulum dan penugasan.
        if (
            $kelas->kurikulum()->exists() ||
            $kelas->penugasans()->exists()
        ) {
            return redirect()
                ->route('admin.kelas.index', [
                    'jenjang' => $kelas->jenjang,
                ])
                ->with(
                    'error',
                    'Kelas tidak dapat dihapus karena sudah digunakan pada kurikulum atau penugasan. Hapus atau pindahkan relasi terkait terlebih dahulu.'
                );
        }

        $jenjang = $kelas->jenjang;

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index', [
                'jenjang' => $jenjang,
            ])
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
