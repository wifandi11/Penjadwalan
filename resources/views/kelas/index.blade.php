
@extends('layouts.app', ['title' => 'Data Kelas - Sistem Penjadwalan'])

@section('body')
<header class="topbar">
    <div class="brand">
        <img
            class="brand-logo"
            src="{{ asset('images/logo-darul-mustofa.png') }}"
            alt="Logo Yayasan Darul Mustofa"
        >
    <span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user">
        <span>{{ auth()->user()->name }} · Admin</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form>
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="{{ route('admin.pengajar.index') }}"><span class="nav-icon">♙</span>Data Pengajar</a>
        <a class="nav-link active" href="{{ route('admin.kelas.index', ['jenjang' => $jenjang]) }}"><span class="nav-icon">▦</span>Data Kelas</a>
        <a class="nav-link" href="{{ route('admin.module', 'mapel') }}"><span class="nav-icon">▤</span>Data Mapel</a>
        <a class="nav-link" href="{{ route('admin.module', 'penugasan') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator">
        <div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>Data Kelas</h1>
                <p>Kelola daftar kelas Madrasah Diniyah berdasarkan jenjang Ula dan Wustho.</p>
            </div>

            <a class="btn btn-primary" href="{{ route('admin.kelas.create', ['jenjang' => $jenjang]) }}">
                <span class="btn-plus">+</span>Tambah
            </a>
        </div>

        <div class="tabs class-tabs" aria-label="Pilih jenjang">
            <a class="tab {{ $jenjang === 'ula' ? 'active' : '' }}"
               href="{{ route('admin.kelas.index', ['jenjang' => 'ula']) }}">Ula</a>

            <a class="tab {{ $jenjang === 'wustho' ? 'active' : '' }}"
               href="{{ route('admin.kelas.index', ['jenjang' => 'wustho']) }}">Wustho</a>
        </div>

        @if (session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="notice notice-error">{{ session('error') }}</div>
        @endif

        <section class="panel">
            <div class="panel-head">
                <h2>
                    Daftar Kelas {{ ucfirst($jenjang) }}
                    <span class="count-pill">{{ $kelasList->total() }}</span>
                </h2>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th class="number-column">No.</th>
                            <th>Nama Kelas</th>
                            <th class="capacity-heading">Kapasitas</th>
                            <th class="action-heading">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($kelasList as $index => $kelasItem)
                        <tr>
                            <td>{{ $kelasList->firstItem() + $index }}</td>

                            <td class="class-name">
                                {{ $kelasItem->nama_kelas }}
                            </td>

                            <td class="capacity-cell">
                                @if ($kelasItem->kapasitas !== null)
                                    {{ number_format($kelasItem->kapasitas, 0, ',', '.') }} Santri
                                @else
                                    -
                                @endif
                            </td>

                            <td class="action-cell">
                                <a
                                    class="btn-icon btn-edit"
                                    href="{{ route('admin.kelas.edit', $kelasItem) }}"
                                    title="Edit kelas"
                                    aria-label="Edit kelas"
                                >✎</a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.kelas.destroy', $kelasItem) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus kelas {{ $kelasItem->nama_kelas }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn-icon btn-delete"
                                        type="submit"
                                        title="Hapus kelas"
                                        aria-label="Hapus kelas"
                                    >▤</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <strong>Belum ada kelas {{ ucfirst($jenjang) }}.</strong>
                                Gunakan tombol Tambah untuk memasukkan data kelas.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($kelasList->hasPages())
                <div class="pagination-wrap">
                    {{ $kelasList->links() }}
                </div>
            @endif
        </section>
    </main>
</div>

<style>
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 16px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}
.btn-primary{background:#398c43;color:#fff;min-width:132px}
.btn-primary:hover{background:#2e7537}
.btn-plus{font-size:23px;line-height:15px;font-weight:400}

.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}
.notice-success{background:#eff8eb;border:1px solid #cfe5c7;color:#326b2e}
.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}

.count-pill{display:inline-block;margin-left:7px;background:#edf5e9;color:#347b3c;border-radius:20px;padding:3px 9px;font-size:12px;vertical-align:middle}

.class-tabs{display:inline-flex;margin:-5px 0 20px}
.panel-head{margin-bottom:15px}
.data-table{min-width:580px}
.data-table th{padding:15px 16px}
.data-table td{padding:15px 16px;font-size:14px}
.number-column{width:90px}
.class-name{font-weight:600}
.capacity-heading{text-align:center;width:180px}
.capacity-cell{text-align:center;font-weight:600;color:#347b3c}
.action-heading{text-align:center;width:150px}
.action-cell{display:flex;align-items:center;justify-content:center;gap:9px}
.action-cell form{margin:0}

.btn-icon{width:40px;height:38px;border:0;border-radius:7px;color:#fff;font-size:21px;cursor:pointer;display:inline-grid;place-items:center}
.btn-edit{background:#347ff0}
.btn-delete{background:#e53935}
.btn-icon:hover{filter:brightness(.93)}

.pagination-wrap{padding-top:18px}
.pagination-wrap nav{display:flex;justify-content:flex-end}
.pagination-wrap svg{width:18px;height:18px}
.pagination-wrap a,.pagination-wrap span{padding:7px 11px;border:1px solid #d8e2d3;border-radius:6px;margin-left:4px;font-size:13px}

@media(max-width:750px){
    .page-heading{flex-direction:column}
    .panel{padding:14px}
    .panel-head{align-items:flex-start;flex-direction:column}
}
</style>
@endsection
