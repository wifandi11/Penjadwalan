
@extends('layouts.app', ['title' => 'Data Pengajar - Sistem Penjadwalan'])

@section('body')
<header class="topbar">
    <div class="brand">
        <img
            class="brand-logo"
            src="{{ asset('images/logo-darul-mustofa.png') }}"
            alt="Logo Yayasan Darul Mustofa"
        >
        <span>Sistem Penjadwalan Pengajar</span>
    </div>
    <div class="top-user">
        <span>{{ auth()->user()->name }} · Admin</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar</button>
        </form>
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>

        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <span class="nav-icon">⌂</span>Dashboard
        </a>

        <a class="nav-link active" href="{{ route('admin.pengajar.index') }}">
            <span class="nav-icon">♙</span>Data Pengajar
        </a>

        <a class="nav-link" href="{{ route('admin.kelas.index') }}">
            <span class="nav-icon">▦</span>Data Kelas
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'mapel') }}">
            <span class="nav-icon">▤</span>Data Mapel
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'penugasan') }}">
            <span class="nav-icon">☷</span>Data Penugasan
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}">
            <span class="nav-icon">▣</span>Data Ketersediaan Hari
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}">
            <span class="nav-icon">◷</span>Slot Waktu
        </a>

        <hr class="nav-separator">

        <div class="sidebar-label">Penjadwalan</div>

        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}">
            <span class="nav-icon">⚙</span>Generate Jadwal
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}">
            <span class="nav-icon">▧</span>Hasil Jadwal
        </a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>Data Pengajar</h1>
                <p>Kelola identitas pengajar Madrasah Diniyah jenjang Ula dan Wustho.</p>
            </div>

            <a class="btn btn-primary" href="{{ route('admin.pengajar.create') }}">
                <span class="btn-plus">+</span>Tambah
            </a>
        </div>

        @if (session('success'))
            <div class="notice notice-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="notice notice-error">
                {{ session('error') }}
            </div>
        @endif

        <section class="panel">
            <div class="panel-head">
                <h2>
                    Daftar Pengajar
                    <span class="count-pill">{{ $pengajars->total() }}</span>
                </h2>

                <form class="search-form" method="GET"
                    action="{{ route('admin.pengajar.index') }}">

                    <input
                        class="form-control search-input"
                        type="text"
                        name="q"
                        value="{{ $kataKunci }}"
                        placeholder="Cari nama, alamat, atau nomor telepon..."
                    >

                    <button class="btn btn-outline" type="submit">
                        Cari
                    </button>

                    @if ($kataKunci !== '')
                        <a class="btn btn-light"
                            href="{{ route('admin.pengajar.index') }}">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Pengajar</th>
                            <th>Alamat</th>
                            <th>No. Tlp</th>
                            <th class="action-heading">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($pengajars as $pengajar)
                        <tr>
                            <td class="teacher-name">
                                {{ $pengajar->nama }}
                            </td>

                            <td class="address-cell">
                                {{ $pengajar->alamat ?: '—' }}
                            </td>

                            <td>
                                {{ $pengajar->no_tlp ?: '—' }}
                            </td>

                            <td class="action-cell">
                                <a
                                    class="btn-icon btn-edit"
                                    href="{{ route('admin.pengajar.edit', $pengajar) }}"
                                    title="Edit data"
                                    aria-label="Edit data"
                                >✎</a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.pengajar.destroy', $pengajar) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus data pengajar ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn-icon btn-delete"
                                        type="submit"
                                        title="Hapus data"
                                        aria-label="Hapus data"
                                    >▤</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <strong>Data pengajar belum ditemukan.</strong>
                                Tambahkan pengajar atau ubah kata kunci pencarian.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $pengajars->links() }}
            </div>
        </section>
    </main>
</div>

<style>
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 0;
    border-radius: 8px;
    padding: 11px 16px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.btn-primary {
    background: #398c43;
    color: #fff;
    min-width: 132px;
}

.btn-primary:hover {
    background: #2e7537;
}

.btn-plus {
    font-size: 23px;
    line-height: 15px;
    font-weight: 400;
}

.btn-outline {
    background: #fff;
    border: 1px solid #cfdacb;
    color: #354235;
}

.btn-light {
    background: #f2f6ef;
    color: #41533e;
}

.notice {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 17px;
    font-size: 14px;
}

.notice-success {
    background: #eff8eb;
    border: 1px solid #cfe5c7;
    color: #326b2e;
}

.notice-error {
    background: #fff0ef;
    border: 1px solid #f0c6c2;
    color: #a3342d;
}

.count-pill {
    display: inline-block;
    margin-left: 7px;
    background: #edf5e9;
    color: #347b3c;
    border-radius: 20px;
    padding: 3px 9px;
    font-size: 12px;
    vertical-align: middle;
}

.search-form {
    display: flex;
    gap: 8px;
    align-items: center;
}

.search-input {
    min-width: 260px;
    padding: 10px 12px;
}

.data-table {
    min-width: 850px;
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    padding: 15px 16px;
    text-align: left;
}

.data-table td {
    padding: 15px 16px;
    font-size: 14px;
    border-bottom: 1px solid #e8eee5;
}

.teacher-name {
    font-weight: 600;
    min-width: 160px;
}

.address-cell {
    min-width: 250px;
    max-width: 420px;
    white-space: normal;
    overflow-wrap: anywhere;
}

.action-heading {
    text-align: center !important;
    width: 130px;
}

.action-cell {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
}

.action-cell form {
    margin: 0;
}

.btn-icon {
    width: 40px;
    height: 38px;
    border: 0;
    border-radius: 7px;
    color: #fff;
    font-size: 21px;
    cursor: pointer;
    display: inline-grid;
    place-items: center;
}

.btn-edit {
    background: #347ff0;
}

.btn-delete {
    background: #e53935;
}

.btn-icon:hover {
    filter: brightness(.93);
}

.empty-state {
    text-align: center;
    padding: 28px !important;
    color: #687568;
}

.empty-state strong {
    display: block;
    margin-bottom: 5px;
}

.pagination-wrap {
    padding-top: 18px;
}

.pagination-wrap nav {
    display: flex;
    justify-content: flex-end;
}

.pagination-wrap svg {
    width: 18px;
    height: 18px;
}

.pagination-wrap a,
.pagination-wrap span {
    padding: 7px 11px;
    border: 1px solid #d8e2d3;
    border-radius: 6px;
    margin-left: 4px;
    font-size: 13px;
}

@media(max-width:750px) {
    .page-heading {
        flex-direction: column;
    }

    .search-form {
        width: 100%;
        flex-wrap: wrap;
    }

    .search-input {
        min-width: 0;
        flex: 1;
    }

    .panel {
        padding: 14px;
    }

    .panel-head {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
@endsection
