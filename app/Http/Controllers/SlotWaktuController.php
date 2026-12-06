<?php

namespace App\Http\Controllers;

use App\Models\SlotWaktu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SlotWaktuController extends Controller
{
    /**
     * Slot waktu penelitian ditetapkan tetap menjadi JP1 dan JP2.
     * Halaman ini hanya menampilkan dua slot tersebut; tidak menyediakan
     * tambah, ubah, atau hapus agar struktur waktu tidak berubah tanpa sengaja.
     */
    public function index(): View
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Halaman ini hanya dapat diakses Admin.'
        );

        $slotWaktus = SlotWaktu::query()
            ->whereIn('kode_slot', ['JP1', 'JP2'])
            ->orderByRaw("FIELD(kode_slot, 'JP1', 'JP2')")
            ->get();

        $slotBelumAda = collect(['JP1', 'JP2'])
            ->diff($slotWaktus->pluck('kode_slot'))
            ->values();

        return view('slot_waktu.index', compact('slotWaktus', 'slotBelumAda'));
    }
}
