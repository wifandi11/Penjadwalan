@extends('layouts.app', ['title' => 'Slot Waktu - Sistem Penjadwalan'])

@section('body')
<header class="topbar">
    <div class="brand">
        <img
            class="brand-logo"
            src="{{ asset('images/logo-darul-mustofa.png') }}"
            alt="Logo Yayasan Darul Mustofa"
        >
        <span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user"><span>{{ auth()->user()->name }} · Admin</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form></div>
</header>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="{{ route('admin.pengajar.index') }}"><span class="nav-icon">♙</span>Data Pengajar</a>
        <a class="nav-link" href="{{ route('admin.kelas.index') }}"><span class="nav-icon">▦</span>Data Kelas</a>
        <a class="nav-link" href="{{ route('admin.mapel.index') }}"><span class="nav-icon">▤</span>Data Mapel</a>
        <a class="nav-link" href="{{ route('admin.penugasan.index') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.ketersediaan.index') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link active" href="{{ route('admin.slot-waktu.index') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>Slot Waktu</h1>
                <p>Sistem menggunakan dua slot pembelajaran pada setiap hari, yaitu JP1 dan JP2.</p>
            </div>
        </div>

        @if ($slotBelumAda->isNotEmpty())
            <div class="notice notice-error">
                <strong>Data slot belum lengkap.</strong>
                Slot berikut belum ditemukan pada database: {{ $slotBelumAda->implode(', ') }}.
                Periksa apakah seeder Tahap 1C sudah dijalankan.
            </div>
        @endif

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Daftar Slot Pembelajaran <span class="count-pill">{{ $slotWaktus->count() }} slot</span></h2>
                    <p class="panel-description">Slot ini menjadi acuan penempatan mata pelajaran pada jadwal Ula dan Wustho.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th class="number-column">No.</th><th>Kode Slot</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($slotWaktus as $index => $slot)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="slot-code">{{ $slot->kode_slot }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="empty-state"><strong>Data slot waktu belum ditemukan.</strong>Pastikan data awal JP1 dan JP2 sudah dimasukkan ke database.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="info-note">
            Slot JP1 dan JP2 ditetapkan sebagai data tetap sesuai ruang lingkup penelitian. Kolom jam mulai dan jam selesai tidak ditampilkan karena penelitian hanya menggunakan kode slot, bukan pembagian jam terperinci.
        </div>
    </main>
</div>

<style>
.panel-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:15px}.panel-head h2{margin:0;font-size:19px}.panel-description{margin:7px 0 0;color:#73816f;font-size:13px}.count-pill{display:inline-block;margin-left:7px;background:#edf5e9;color:#347b3c;border-radius:20px;padding:3px 9px;font-size:12px;vertical-align:middle}.data-table{min-width:420px;max-width:760px}.data-table th,.data-table td{padding:15px 14px}.number-column{width:75px}.slot-code{display:inline-block;min-width:58px;text-align:center;padding:7px 13px;border-radius:7px;background:#edf5e9;color:#286b34;font-weight:800;letter-spacing:.3px}.empty-state{padding:38px 16px;text-align:center;color:#687568}.empty-state strong{display:block;color:#344333;margin-bottom:7px}.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.info-note{margin-top:14px;padding:12px 14px;background:#f4f8f1;border:1px solid #dce9d7;border-radius:8px;color:#5c7058;font-size:12px}
</style>
@endsection
