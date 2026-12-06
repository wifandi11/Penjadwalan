@extends('layouts.app', ['title' => 'Data Mapel - Sistem Penjadwalan'])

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
        <a class="nav-link active" href="{{ route('admin.mapel.index', ['jenjang' => $jenjang]) }}"><span class="nav-icon">▤</span>Data Mapel</a>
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
                <h1>Data Mapel</h1>
                <p>Kelola mata pelajaran yang menjadi bagian dari kurikulum setiap kelas.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.mapel.create', ['jenjang' => $jenjang]) }}"><span class="btn-plus">+</span>Tambah Mapel</a>
        </div>

        <div class="tabs mapel-tabs" aria-label="Pilih jenjang">
            <a class="tab {{ $jenjang === 'ula' ? 'active' : '' }}" href="{{ route('admin.mapel.index', ['jenjang' => 'ula']) }}">Ula</a>
            <a class="tab {{ $jenjang === 'wustho' ? 'active' : '' }}" href="{{ route('admin.mapel.index', ['jenjang' => 'wustho']) }}">Wustho</a>
        </div>

        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Kurikulum Kelas {{ ucfirst($jenjang) }}</h2>
                    <p class="subheading">Daftar mata pelajaran ditampilkan berdasarkan kelas.</p>
                </div>
                <span class="count-pill">{{ $jumlahMapelKelas }} relasi mapel-kelas</span>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th class="number-column">No.</th><th class="class-column">Kelas</th><th>Mata Pelajaran</th><th class="action-heading">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($kelasList as $index => $kelas)
                        <tr>
                            <td>{{ $kelasList->firstItem() + $index }}</td>
                            <td class="class-name">{{ $kelas->nama_kelas }}</td>
                            <td>
                                @if ($kelas->kurikulum->isEmpty())
                                    <span class="empty-inline">Belum ada mata pelajaran</span>
                                @else
                                    <div class="subject-list">
                                        @foreach ($kelas->kurikulum as $item)
                                            <span class="subject-chip">
                                                {{ $item->mataPelajaran->nama_mapel ?? 'Mapel tidak ditemukan' }}
                                                <small>{{ $item->frekuensi_mingguan }}×/minggu</small>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="action-cell">
                                <a class="btn-manage" href="{{ route('admin.mapel.kelas', $kelas) }}">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty-state"><strong>Belum ada kelas {{ ucfirst($jenjang) }}.</strong>Tambahkan data kelas terlebih dahulu melalui menu Data Kelas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kelasList->hasPages())<div class="pagination-wrap">{{ $kelasList->links() }}</div>@endif
        </section>
    </main>
</div>

<style>
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 16px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-primary{background:#398c43;color:#fff;min-width:145px}.btn-primary:hover{background:#2e7537}.btn-plus{font-size:23px;line-height:15px;font-weight:400}.mapel-tabs{display:inline-flex;margin:-5px 0 20px}.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}.notice-success{background:#eff8eb;border:1px solid #cfe5c7;color:#326b2e}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.panel-head{margin-bottom:15px}.panel-head h2{margin:0;font-size:19px}.subheading{margin:6px 0 0;color:#687568;font-size:13px}.count-pill{display:inline-block;background:#edf5e9;color:#347b3c;border-radius:20px;padding:6px 10px;font-size:12px;white-space:nowrap}.data-table{min-width:760px}.data-table th,.data-table td{padding:14px 13px}.number-column{width:70px}.class-column{width:150px}.class-name{font-weight:700}.action-heading{text-align:center;width:130px}.action-cell{text-align:center}.btn-manage{display:inline-flex;align-items:center;justify-content:center;background:#347ff0;color:white;padding:8px 14px;border-radius:7px;font-size:13px;font-weight:700}.btn-manage:hover{filter:brightness(.94)}.subject-list{display:flex;flex-wrap:wrap;gap:6px}.subject-chip{display:inline-flex;align-items:center;gap:6px;padding:5px 8px;background:#f0f6ed;border:1px solid #dce9d7;border-radius:6px;font-size:12px;color:#354b33}.subject-chip small{font-size:10px;color:#5d7b58;white-space:nowrap}.empty-inline{color:#8a9587;font-size:13px;font-style:italic}.pagination-wrap{padding-top:18px}.pagination-wrap nav{display:flex;justify-content:flex-end}.pagination-wrap svg{width:18px;height:18px}.pagination-wrap a,.pagination-wrap span{padding:7px 11px;border:1px solid #d8e2d3;border-radius:6px;margin-left:4px;font-size:13px}
@media(max-width:750px){.page-heading{flex-direction:column}.panel{padding:14px}.panel-head{align-items:flex-start;flex-direction:column}}
</style>
@endsection
