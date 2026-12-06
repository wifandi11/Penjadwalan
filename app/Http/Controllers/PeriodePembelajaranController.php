<?php

namespace App\Http\Controllers;

use App\Models\PeriodePembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodePembelajaranController extends Controller
{
    /**
     * Menampilkan seluruh data periode pembelajaran.
     */
    public function index()
    {
        $periodePembelajaran = PeriodePembelajaran::withCount('jadwals')
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'admin.periode-pembelajaran.index',
            compact('periodePembelajaran')
        );
    }

    /**
     * Menampilkan halaman tambah periode pembelajaran.
     */
    public function create()
    {
        return view('admin.periode-pembelajaran.create');
    }

    /**
     * Menyimpan periode pembelajaran baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePeriode($request);

        DB::transaction(function () use ($validated) {

            // Pastikan hanya ada satu periode dengan status aktif.
            if ($validated['status'] === 'aktif') {
                PeriodePembelajaran::where('status', 'aktif')
                    ->update([
                        'status' => 'selesai',
                        'updated_at' => now(),
                    ]);
            }

            PeriodePembelajaran::create($validated);
        });

        return redirect()
            ->route('admin.periode-pembelajaran.index')
            ->with('success', 'Periode pembelajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit periode pembelajaran.
     */
    public function edit(PeriodePembelajaran $periodePembelajaran)
    {
        return view(
            'admin.periode-pembelajaran.edit',
            compact('periodePembelajaran')
        );
    }

    /**
     * Memperbarui data periode pembelajaran.
     */
    public function update(
        Request $request,
        PeriodePembelajaran $periodePembelajaran
    ) {
        $validated = $this->validatePeriode(
            $request,
            $periodePembelajaran
        );

        DB::transaction(function () use (
            $validated,
            $periodePembelajaran
        ) {

            // Jika periode ini diaktifkan, selesaikan periode aktif lainnya.
            if ($validated['status'] === 'aktif') {
                PeriodePembelajaran::where('status', 'aktif')
                    ->where('id', '!=', $periodePembelajaran->id)
                    ->update([
                        'status' => 'selesai',
                        'updated_at' => now(),
                    ]);
            }

            $periodePembelajaran->update($validated);
        });

        return redirect()
            ->route('admin.periode-pembelajaran.index')
            ->with('success', 'Periode pembelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus periode pembelajaran.
     */
    public function destroy(PeriodePembelajaran $periodePembelajaran)
    {
        // Periode yang sudah memiliki jadwal tidak boleh dihapus.
        if ($periodePembelajaran->jadwals()->exists()) {
            return redirect()
                ->route('admin.periode-pembelajaran.index')
                ->with(
                    'error',
                    'Periode tidak dapat dihapus karena sudah memiliki data jadwal.'
                );
        }

        // Periode aktif harus diselesaikan terlebih dahulu.
        if ($periodePembelajaran->status === 'aktif') {
            return redirect()
                ->route('admin.periode-pembelajaran.index')
                ->with(
                    'error',
                    'Periode yang sedang aktif tidak dapat dihapus.'
                );
        }

        $periodePembelajaran->delete();

        return redirect()
            ->route('admin.periode-pembelajaran.index')
            ->with('success', 'Periode pembelajaran berhasil dihapus.');
    }

    /**
     * Validasi data periode pembelajaran.
     */
    private function validatePeriode(
        Request $request,
        ?PeriodePembelajaran $periodePembelajaran = null
    ): array {
        // Kode periode disimpan dalam huruf kapital.
        $request->merge([
            'kode_periode' => strtoupper(
                trim((string) $request->input('kode_periode'))
            ),
            'status' => $request->input('status', 'persiapan'),
        ]);

        return $request->validate([
            'kode_periode' => [
                'required',
                'string',
                'max:30',
                Rule::unique('periode_pembelajaran', 'kode_periode')
                    ->ignore($periodePembelajaran?->id),
            ],

            'nama_periode' => [
                'required',
                'string',
                'max:150',
            ],

            'tanggal_mulai' => [
                'nullable',
                'date',
            ],

            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],

            'status' => [
                'required',
                Rule::in([
                    'persiapan',
                    'aktif',
                    'selesai',
                ]),
            ],
        ], [
            'kode_periode.required' => 'Kode periode wajib diisi.',
            'kode_periode.unique' => 'Kode periode tersebut sudah digunakan.',
            'nama_periode.required' => 'Nama periode wajib diisi.',
            'tanggal_selesai.after_or_equal' =>
                'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'status.in' => 'Status periode tidak valid.',
        ]);
    }
}
