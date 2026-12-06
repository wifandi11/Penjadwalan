@extends('layouts.app', ['title' => 'Kelola Mapel - Sistem Penjadwalan'])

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
        <a class="nav-link active" href="{{ route('admin.mapel.index', ['jenjang' => $kelas->jenjang]) }}"><span class="nav-icon">▤</span>Data Mapel</a>
        <a class="nav-link" href="{{ route('admin.module', 'penugasan') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>Kelola Mapel</h1>
                <p>Kelas <strong>{{ $kelas->nama_kelas }}</strong> · Jenjang {{ ucfirst($kelas->jenjang) }}</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.mapel.create', ['jenjang' => $kelas->jenjang, 'kelas_id' => $kelas->id]) }}"><span class="btn-plus">+</span>Tambah Mapel</a>
        </div>

        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif

        <section class="panel">
            <div class="panel-head"><h2>Daftar Mata Pelajaran <span class="count-pill">{{ $kelas->kurikulum->count() }}</span></h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th class="number-column">No.</th><th>Mata Pelajaran</th><th class="frequency-column">Frekuensi</th><th class="action-heading">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($kelas->kurikulum as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="subject-name">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->frekuensi_mingguan }} kali per minggu</td>
                            <td class="action-cell">
                                <a class="btn-icon btn-edit" href="{{ route('admin.mapel.edit', $item) }}" title="Edit mapel">✎</a>
                                <form method="POST" action="{{ route('admin.mapel.destroy', $item) }}" onsubmit="return confirm('Hapus mata pelajaran ini dari kurikulum {{ $kelas->nama_kelas }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon btn-delete" type="submit" title="Hapus mapel">▤</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state"><strong>Belum ada mata pelajaran.</strong>Gunakan tombol Tambah Mapel untuk mengisi kurikulum kelas ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="bottom-actions"><a class="btn btn-cancel" href="{{ route('admin.mapel.index', ['jenjang' => $kelas->jenjang]) }}">Kembali ke Data Mapel</a></div>
        </section>
        <div class="info-note">Catatan: mata pelajaran yang sudah digunakan pada Data Penugasan tidak dapat dihapus dari kurikulum kelas. Frekuensi disimpan pada relasi kurikulum kelas.</div>
    </main>
</div>

<style>
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 16px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-primary{background:#398c43;color:#fff;min-width:145px}.btn-primary:hover{background:#2e7537}.btn-plus{font-size:23px;line-height:15px;font-weight:400}.panel-head{margin-bottom:16px}.panel-head h2{margin:0;font-size:19px}.count-pill{display:inline-block;margin-left:7px;background:#edf5e9;color:#347b3c;border-radius:20px;padding:3px 9px;font-size:12px;vertical-align:middle}.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}.notice-success{background:#eff8eb;border:1px solid #cfe5c7;color:#326b2e}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.data-table{min-width:640px}.data-table th,.data-table td{padding:14px 13px}.number-column{width:70px}.frequency-column{width:190px}.subject-name{font-weight:600}.action-heading{text-align:center;width:150px}.action-cell{display:flex;align-items:center;justify-content:center;gap:9px}.action-cell form{margin:0}.btn-icon{width:38px;height:36px;border:0;border-radius:7px;color:#fff;font-size:20px;cursor:pointer;display:inline-grid;place-items:center}.btn-edit{background:#347ff0}.btn-delete{background:#e53935}.btn-icon:hover{filter:brightness(.93)}.empty-state{padding:38px 16px;text-align:center;color:#687568}.empty-state strong{display:block;color:#344333;margin-bottom:7px}.bottom-actions{display:flex;justify-content:flex-end;margin-top:20px}.btn-cancel{background:#f0f3ee;color:#41533e}.info-note{margin-top:14px;padding:12px 14px;background:#f4f8f1;border:1px solid #dce9d7;border-radius:8px;color:#5c7058;font-size:12px}
@media(max-width:750px){.page-heading{flex-direction:column}.panel{padding:14px}}
</style>
@endsection
