<?php

namespace App\Http\Controllers;

use App\Models\Pengajar;
use Illuminate\Http\Request;

class PengajarController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengajar untuk Admin.
     */
    public function index(Request $request)
    {
        $kataKunci = trim($request->query('q', ''));

        $pengajars = Pengajar::query()
            ->when($kataKunci !== '', function ($query) use ($kataKunci) {
                $query->where(function ($subQuery) use ($kataKunci) {
                    $subQuery->where('nama', 'like', "%{$kataKunci}%")
                        ->orWhere('alamat', 'like', "%{$kataKunci}%")
                        ->orWhere('no_tlp', 'like', "%{$kataKunci}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('pengajars.index', compact(
            'pengajars',
            'kataKunci'
        ));
    }

    /**
     * Menampilkan profil pengajar yang sedang login.
     * Pengajar hanya dapat melihat datanya sendiri.
     */
    public function teacherProfile()
    {
        $pengajar = Pengajar::query()
            ->where('user_id', auth()->id())
            ->first();

        if (!$pengajar) {
            abort(
                403,
                'Data pengajar belum terhubung dengan akun login Anda. Hubungi Admin.'
            );
        }

        return view('pengajars.teacher-profile', compact('pengajar'));
    }

    /**
     * Menampilkan form tambah pengajar untuk Admin.
     */
    public function create()
    {
        $pengajar = new Pengajar();

        return view('pengajars.form', [
            'mode' => 'create',
            'pengajar' => $pengajar,
        ]);
    }

    /**
     * Menyimpan data pengajar baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
            'no_tlp' => ['nullable', 'string', 'max:30'],
        ], [
            'nama.required' => 'Nama pengajar wajib diisi.',
            'alamat.required' => 'Alamat pengajar wajib diisi.',
            'no_tlp.max' => 'Nomor telepon maksimal 30 karakter.',
        ]);

        Pengajar::create($validated);

        return redirect()
            ->route('admin.pengajar.index')
            ->with('success', 'Data pengajar berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengajar untuk Admin.
     */
    public function edit(Pengajar $pengajar)
    {
        return view('pengajars.form', [
            'mode' => 'edit',
            'pengajar' => $pengajar,
        ]);
    }

    /**
     * Memperbarui data pengajar oleh Admin.
     */
    public function update(Request $request, Pengajar $pengajar)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
            'no_tlp' => ['nullable', 'string', 'max:30'],
        ], [
            'nama.required' => 'Nama pengajar wajib diisi.',
            'alamat.required' => 'Alamat pengajar wajib diisi.',
            'no_tlp.max' => 'Nomor telepon maksimal 30 karakter.',
        ]);

        $pengajar->update([
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'no_tlp' => $validated['no_tlp'] ?? null,
        ]);

        return redirect()
            ->route('admin.pengajar.index')
            ->with('success', 'Data pengajar berhasil diperbarui.');
    }

    /**
     * Menghapus data pengajar oleh Admin.
     */
    public function destroy(Pengajar $pengajar)
    {
        if ($pengajar->penugasans()->exists()) {
            return redirect()
                ->route('admin.pengajar.index')
                ->with(
                    'error',
                    'Data pengajar tidak dapat dihapus karena masih digunakan dalam data penugasan.'
                );
        }

        if ($pengajar->ketersediaanHari()->exists()) {
            return redirect()
                ->route('admin.pengajar.index')
                ->with(
                    'error',
                    'Data pengajar tidak dapat dihapus karena masih memiliki data ketersediaan hari.'
                );
        }

        $pengajar->delete();

        return redirect()
            ->route('admin.pengajar.index')
            ->with('success', 'Data pengajar berhasil dihapus.');
    }
}
