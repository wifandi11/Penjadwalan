@extends('layouts.app', ['title' => 'Data Penugasan - Sistem Penjadwalan'])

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
        <a class="nav-link active" href="{{ route('admin.penugasan.index', ['jenjang' => $jenjang]) }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div><h1>Data Penugasan</h1><p>Kelola hubungan pengajar, mata pelajaran, dan kelas sesuai jenjang.</p></div>
            <a class="btn btn-primary" href="{{ route('admin.penugasan.create', ['jenjang' => $jenjang]) }}"><span class="btn-plus">+</span>Tambah Penugasan</a>
        </div>

        <div class="tabs assignment-tabs" aria-label="Pilih jenjang">
            <a class="tab {{ $jenjang === 'ula' ? 'active' : '' }}" href="{{ route('admin.penugasan.index', ['jenjang' => 'ula']) }}">Ula</a>
            <a class="tab {{ $jenjang === 'wustho' ? 'active' : '' }}" href="{{ route('admin.penugasan.index', ['jenjang' => 'wustho']) }}">Wustho</a>
        </div>

        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif

        <section class="panel">
            <div class="panel-head">
                <h2>Daftar Penugasan {{ ucfirst($jenjang) }} <span class="count-pill">{{ $penugasans->total() }}</span></h2>
                <form class="search-form" method="GET" action="{{ route('admin.penugasan.index') }}">
                    <input type="hidden" name="jenjang" value="{{ $jenjang }}">
                    <input class="form-control search-input" type="text" name="q" value="{{ $kataKunci }}" placeholder="Cari pengajar, mapel, atau kelas...">
                    <button class="btn btn-outline" type="submit">Cari</button>
                    @if ($kataKunci !== '')<a class="btn btn-light" href="{{ route('admin.penugasan.index', ['jenjang' => $jenjang]) }}">Reset</a>@endif
                </form>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th class="number-column">No.</th><th>Nama Pengajar</th><th>Mata Pelajaran</th><th>Kelas</th><th class="action-heading">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($penugasans as $index => $item)
                        <tr>
                            <td>{{ $penugasans->firstItem() + $index }}</td>
                            <td class="strong-cell">{{ $item->pengajar->nama ?? 'Pengajar tidak ditemukan' }}</td>
                            <td>{{ $item->mataPelajaran->nama_mapel ?? 'Mapel tidak ditemukan' }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}</td>
                            <td class="action-cell">
                                <a class="btn-icon btn-edit" href="{{ route('admin.penugasan.edit', $item) }}" title="Edit penugasan" aria-label="Edit penugasan">✎</a>
                                <form method="POST" action="{{ route('admin.penugasan.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus penugasan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-icon btn-delete" type="submit" title="Hapus penugasan" aria-label="Hapus penugasan">▤</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state"><strong>Data penugasan {{ ucfirst($jenjang) }} belum ditemukan.</strong>Tambahkan penugasan atau ubah kata kunci pencarian.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($penugasans->hasPages())<div class="pagination-wrap">{{ $penugasans->links() }}</div>@endif
        </section>
        <div class="info-note">Catatan: mata pelajaran yang dapat dipilih pada penugasan dibatasi pada kurikulum kelas yang dipilih. Satu pengajar tetap dianggap sebagai sumber daya yang sama pada jenjang Ula dan Wustho.</div>
    </main>
</div>

<style>
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 16px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-primary{background:#398c43;color:#fff;min-width:160px}.btn-primary:hover{background:#2e7537}.btn-plus{font-size:23px;line-height:15px;font-weight:400}.btn-outline{background:#fff;border:1px solid #cfdacb;color:#354235}.btn-light{background:#f2f6ef;color:#41533e}
.assignment-tabs{display:inline-flex;margin:-5px 0 20px}.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}.notice-success{background:#eff8eb;border:1px solid #cfe5c7;color:#326b2e}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:15px}.panel-head h2{margin:0;font-size:19px}.count-pill{display:inline-block;margin-left:7px;background:#edf5e9;color:#347b3c;border-radius:20px;padding:3px 9px;font-size:12px;vertical-align:middle}.search-form{display:flex;gap:8px;align-items:center}.search-input{min-width:260px;padding:10px 12px}.data-table{min-width:820px}.data-table th,.data-table td{padding:14px 13px}.number-column{width:65px}.strong-cell{font-weight:600}.action-heading{text-align:center;width:130px}.action-cell{display:flex;align-items:center;justify-content:center;gap:9px}.action-cell form{margin:0}.btn-icon{width:38px;height:36px;border:0;border-radius:7px;color:#fff;font-size:20px;cursor:pointer;display:inline-grid;place-items:center}.btn-edit{background:#347ff0}.btn-delete{background:#e53935}.btn-icon:hover{filter:brightness(.93)}.empty-state{padding:38px 16px;text-align:center;color:#687568}.empty-state strong{display:block;color:#344333;margin-bottom:7px}.pagination-wrap{padding-top:18px}.pagination-wrap nav{display:flex;justify-content:flex-end}.pagination-wrap svg{width:18px;height:18px}.pagination-wrap a,.pagination-wrap span{padding:7px 11px;border:1px solid #d8e2d3;border-radius:6px;margin-left:4px;font-size:13px}.info-note{margin-top:14px;padding:12px 14px;background:#f4f8f1;border:1px solid #dce9d7;border-radius:8px;color:#5c7058;font-size:12px}
@media(max-width:900px){.panel-head{align-items:flex-start;flex-direction:column}.search-form{width:100%;flex-wrap:wrap}.search-input{min-width:0;flex:1}}@media(max-width:750px){.page-heading{flex-direction:column}.panel{padding:14px}}
</style>
@endsection
