<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PendaftaranPengajarController extends Controller
{
    /** Menampilkan akun yang menunggu persetujuan Admin. */
    public function index(): View
    {
        $pendaftaran = User::query()
            ->where('role', 'pending')
            ->orderBy('created_at')
            ->paginate(10);

        $pengajarsTersedia = Pengajar::query()
            ->whereNull('user_id')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return view('admin.pendaftaran-pengajar.index', compact(
            'pendaftaran',
            'pengajarsTersedia'
        ));
    }

    /** Menyetujui akun dan menghubungkannya ke data pengajar pilihan Admin. */
    public function approve(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'pengajar_id' => ['required', 'integer', 'exists:pengajars,id'],
        ], [
            'pengajar_id.required' => 'Pilih data pengajar yang sesuai sebelum menyetujui akun.',
            'pengajar_id.exists' => 'Data pengajar yang dipilih tidak ditemukan.',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $akun = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($akun->role !== 'pending') {
                throw ValidationException::withMessages([
                    'pengajar_id' => 'Akun ini tidak lagi berstatus menunggu verifikasi.',
                ]);
            }

            // Satu akun hanya boleh terhubung ke satu data pengajar.
            $sudahTerhubung = Pengajar::query()
                ->where('user_id', $akun->id)
                ->exists();

            if ($sudahTerhubung) {
                throw ValidationException::withMessages([
                    'pengajar_id' => 'Akun ini sudah terhubung dengan data pengajar lain.',
                ]);
            }

            $pengajar = Pengajar::query()
                ->whereKey($validated['pengajar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajar->user_id !== null) {
                throw ValidationException::withMessages([
                    'pengajar_id' => 'Data pengajar tersebut sudah terhubung dengan akun lain. Pilih data pengajar yang belum memiliki akun.',
                ]);
            }

            $pengajar->user_id = $akun->id;
            $pengajar->save();

            // Nama akun mengikuti identitas yang dipilih dan diverifikasi Admin.
            $akun->name = $pengajar->nama;
            $akun->role = 'pengajar';
            $akun->save();
        });

        return redirect()
            ->route('admin.pendaftaran-pengajar.index')
            ->with('success', 'Akun berhasil disetujui dan dihubungkan dengan data pengajar.');
    }

    /** Menghapus pengajuan yang ditolak; hanya akun pending yang dapat dihapus. */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->role !== 'pending') {
            return redirect()
                ->route('admin.pendaftaran-pengajar.index')
                ->with('error', 'Hanya akun yang masih menunggu verifikasi yang dapat ditolak.');
        }

        $user->delete();

        return redirect()
            ->route('admin.pendaftaran-pengajar.index')
            ->with('success', 'Pendaftaran akun berhasil ditolak dan dihapus.');
    }
}
