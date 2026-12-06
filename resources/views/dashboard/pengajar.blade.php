
@extends('layouts.app', ['title' => 'Dashboard Pengajar - Sistem Penjadwalan'])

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
        <span>{{ $pengajar->nama }} · Guru Pengajar</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar</button>
        </form>
    </div>
</header>

<div class="app-shell">

    {{-- SIDEBAR PENGAJAR --}}
    <aside class="sidebar">

        <div class="sidebar-label">Menu Utama</div>

        <a class="nav-link active" href="{{ route('pengajar.dashboard') }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <a class="nav-link" href="{{ route('pengajar.data-pengajar.index') }}">
            <span class="nav-icon">♙</span>
            Data Pengajar
        </a>

        <a class="nav-link" href="{{ route('pengajar.penugasan.index') }}">
            <span class="nav-icon">☷</span>
            Data Penugasan
        </a>

        <a class="nav-link" href="{{ route('pengajar.ketersediaan.index') }}">
            <span class="nav-icon">▣</span>
            Ketersediaan Hari
        </a>

        <hr class="nav-separator">

        <div class="sidebar-label">Penjadwalan</div>

        <a class="nav-link" href="{{ route('pengajar.hasil-jadwal.index') }}">
            <span class="nav-icon">▧</span>
            Hasil Jadwal
        </a>

    </aside>

    {{-- KONTEN DASHBOARD --}}
    <main class="main">

        <div class="page-heading">
            <div>
                <h1>Dashboard Pengajar</h1>
                <p>
                    Selamat datang, {{ $pengajar->nama }}.
                    Berikut ringkasan aktivitas mengajar Anda.
                </p>
            </div>
        </div>

        {{-- INFORMASI PERIODE --}}
        <section class="panel period-panel">

            <div>
                <span class="period-label">Periode Pembelajaran Aktif</span>

                @if ($periodeAktif)
                    <h2>{{ $periodeAktif->nama_periode }}</h2>
                    <small>{{ $periodeAktif->kode_periode }}</small>
                @else
                    <h2>Belum ada periode aktif</h2>
                    <small>Hubungi Admin untuk informasi periode pembelajaran.</small>
                @endif
            </div>

            <div class="period-icon">▦</div>

        </section>

        {{-- RINGKASAN --}}
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon icon-teacher">☷</div>
                <div>
                    <span>Total Penugasan</span>
                    <strong>{{ $jumlahPenugasan }}</strong>
                    <small>Mata pelajaran yang ditugaskan</small>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-class">▦</div>
                <div>
                    <span>Jumlah Kelas</span>
                    <strong>{{ $jumlahKelas }}</strong>
                    <small>Kelas yang diajar</small>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-calendar">▣</div>
                <div>
                    <span>Ketersediaan Hari</span>
                    <strong>{{ $jumlahKetersediaan }}</strong>
                    <small>Hari yang tersedia untuk mengajar</small>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-schedule">◷</div>
                <div>
                    <span>Total Jadwal</span>
                    <strong>{{ $jumlahJadwal }}</strong>
                    <small>Jadwal pada periode aktif</small>
                </div>
            </div>

        </div>

        {{-- AKSES MENU --}}
        <section class="panel quick-panel">

            <div class="panel-heading">
                <h2>Akses Menu Pengajar</h2>
                <p>Pilih menu untuk mengelola atau melihat informasi Anda.</p>
            </div>

            <div class="quick-grid">

                <a href="{{ route('pengajar.data-pengajar.index') }}" class="quick-card">
                    <span class="quick-icon">♙</span>
                    <div>
                        <strong>Data Pengajar</strong>
                        <small>Lihat identitas dan informasi profil Anda.</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('pengajar.penugasan.index') }}" class="quick-card">
                    <span class="quick-icon">☷</span>
                    <div>
                        <strong>Data Penugasan</strong>
                        <small>Lihat kelas dan mata pelajaran yang ditugaskan.</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('pengajar.ketersediaan.index') }}" class="quick-card">
                    <span class="quick-icon">▣</span>
                    <div>
                        <strong>Ketersediaan Hari</strong>
                        <small>Kelola hari ketersediaan mengajar Anda.</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

                <a href="{{ route('pengajar.hasil-jadwal.index') }}" class="quick-card">
                    <span class="quick-icon">▧</span>
                    <div>
                        <strong>Hasil Jadwal</strong>
                        <small>Lihat jadwal mengajar berdasarkan periode.</small>
                    </div>
                    <span class="quick-arrow">›</span>
                </a>

            </div>
        </section>

        {{-- JADWAL MENGAJAR --}}
        <section class="panel schedule-panel">

            <div class="panel-heading schedule-heading">
                <div>
                    <h2>Jadwal Mengajar Saya</h2>
                    <p>Ringkasan jadwal pada periode pembelajaran aktif.</p>
                </div>

                <a href="{{ route('pengajar.hasil-jadwal.index') }}" class="view-all">
                    Lihat Semua
                </a>
            </div>

            <div class="table-wrap">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Hari</th>
                            <th>Slot Waktu</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse ($jadwals as $index => $jadwal)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ ucfirst($jadwal->hari) }}</strong>
                            </td>

                            <td>{{ $jadwal->slotWaktu?->kode_slot ?? '-' }}</td>

                            <td>
                                {{ $jadwal->penugasan?->kelas?->nama_kelas ?? '-' }}
                            </td>

                            <td>
                                {{ $jadwal->penugasan?->mataPelajaran?->nama_mapel ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                <strong>Belum ada jadwal mengajar.</strong>
                                Jadwal untuk periode aktif belum tersedia.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>
</div>

<style>
.main {
    min-width: 0;
}

.period-panel {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    background: #fff;
}

.period-label {
    color: #71806f;
    font-size: 12px;
    font-weight: 600;
}

.period-panel h2 {
    margin: 7px 0;
    color: #294b2d;
    font-size: 19px;
}

.period-panel small {
    color: #71806f;
}

.period-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #edf5e9;
    color: #347b3c;
    font-size: 25px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px;
    background: #fff;
    border: 1px solid #e0e9dc;
    border-radius: 10px;
}

.summary-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    font-size: 21px;
}

.icon-teacher {
    background: #edf3ff;
    color: #3478d4;
}

.icon-class {
    background: #edf5e9;
    color: #347b3c;
}

.icon-calendar {
    background: #fff4e5;
    color: #c47a20;
}

.icon-schedule {
    background: #f3edff;
    color: #8154bd;
}

.summary-card span {
    display: block;
    color: #687568;
    font-size: 12px;
}

.summary-card strong {
    display: block;
    color: #294b2d;
    font-size: 24px;
    margin: 4px 0;
}

.summary-card small {
    display: block;
    color: #899386;
    font-size: 10px;
}

.panel-heading {
    margin-bottom: 17px;
}

.panel-heading h2 {
    margin: 0;
    font-size: 18px;
}

.panel-heading p {
    margin: 6px 0 0;
    color: #71806f;
    font-size: 13px;
}

.quick-panel,
.schedule-panel {
    margin-bottom: 20px;
}

.quick-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.quick-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px;
    border: 1px solid #e1e9dd;
    border-radius: 9px;
    background: #fff;
    text-decoration: none;
    transition: .2s;
}

.quick-card:hover {
    border-color: #398c43;
    background: #f8fcf6;
}

.quick-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: grid;
    place-items: center;
    background: #edf5e9;
    color: #347b3c;
    border-radius: 8px;
    font-size: 21px;
}

.quick-card div {
    flex: 1;
    min-width: 0;
}

.quick-card strong {
    display: block;
    color: #294b2d;
    font-size: 14px;
}

.quick-card small {
    display: block;
    margin-top: 5px;
    color: #71806f;
    font-size: 11px;
    line-height: 1.5;
}

.quick-arrow {
    color: #398c43;
    font-size: 24px;
}

.schedule-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.view-all {
    color: #347b3c;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
}

.data-table {
    min-width: 580px;
}

.data-table th,
.data-table td {
    padding: 13px 15px;
}

@media(max-width:1100px) {
    .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:700px) {
    .summary-grid,
    .quick-grid {
        grid-template-columns: 1fr;
    }

    .period-panel {
        align-items: flex-start;
    }
}
</style>

@endsection
