
@extends('layouts.app', ['title' => 'Dashboard - Sistem Penjadwalan Pengajar'])

@section('body')

@php
    // Menghitung akun pengajar yang masih menunggu persetujuan
    $jumlahPendaftaranPending = \App\Models\User::where('role', 'pending')->count();
@endphp

{{-- HEADER --}}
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

        {{-- NOTIFIKASI PENDAFTARAN PENGAJAR --}}
        <a
            href="{{ route('admin.pendaftaran-pengajar.index') }}"
            title="Pendaftaran Pengajar"
            aria-label="Pendaftaran Pengajar"
            style="
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 44px;
                border: 1px solid #dce8dc;
                border-radius: 10px;
                color: #287b43;
                text-decoration: none;
                background: #ffffff;
                transition: 0.2s;
            "
        >
            {{-- IKON LONCENG --}}
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="22"
                height="22"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>

            {{-- BADGE JUMLAH PENDAFTAR --}}
            @if($jumlahPendaftaranPending > 0)
                <span style="
                    position: absolute;
                    top: -7px;
                    right: -7px;
                    min-width: 19px;
                    height: 19px;
                    padding: 0 5px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 20px;
                    background: #dc3545;
                    color: #ffffff;
                    font-size: 11px;
                    font-weight: bold;
                    border: 2px solid #ffffff;
                    box-sizing: border-box;
                ">
                    {{ $jumlahPendaftaranPending > 99 ? '99+' : $jumlahPendaftaranPending }}
                </span>
            @endif
        </a>

        {{-- TOMBOL KELUAR --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">
                Keluar
            </button>
        </form>
    </div>
</header>

<div class="app-shell">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="sidebar-label">Menu Utama</div>

        <a class="nav-link active"
           href="{{ route('admin.dashboard') }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <a class="nav-link"
           href="{{ route('admin.pengajar.index') }}">
            <span class="nav-icon">♙</span>
            Data Pengajar
        </a>

        <a class="nav-link"
           href="{{ route('admin.kelas.index') }}">
            <span class="nav-icon">▦</span>
            Data Kelas
        </a>

        <a class="nav-link"
           href="{{ route('admin.mapel.index') }}">
            <span class="nav-icon">▤</span>
            Data Mapel
        </a>

        <a class="nav-link"
           href="{{ route('admin.penugasan.index') }}">
            <span class="nav-icon">☷</span>
            Data Penugasan
        </a>

        {{-- DATA KETERSEDIAAN HARI --}}
        <a class="nav-link"
           href="{{ route('admin.ketersediaan.index') }}">
            <span class="nav-icon">▣</span>
            Data Ketersediaan Hari
        </a>

        {{-- SLOT WAKTU --}}
        <a class="nav-link"
           href="{{ route('admin.slot-waktu.index') }}">
            <span class="nav-icon">◷</span>
            Slot Waktu
        </a>

        <hr class="nav-separator">

        <div class="sidebar-label">Penjadwalan</div>

        {{-- GENERATE JADWAL --}}
        <a class="nav-link"
           href="{{ route('admin.generate-jadwal.index') }}">
            <span class="nav-icon">⚙</span>
            Generate Jadwal
        </a>

        {{-- HASIL JADWAL --}}
        <a class="nav-link"
           href="{{ route('admin.hasil-jadwal.index') }}">
            <span class="nav-icon">▧</span>
            Hasil Jadwal
        </a>

    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="main">

        <div class="page-heading">
            <div>
                <h1>Dashboard</h1>

                <p>
                    Ringkasan data penjadwalan Madrasah Diniyah
                    Ula dan Wustho.
                </p>
            </div>
        </div>

        {{-- RINGKASAN DATA --}}
        <section class="cards">

            <div class="stat-card">
                <div class="stat-label">Jumlah Pengajar</div>

                <div class="stat-value">
                    {{ $jumlahPengajar }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Kelas Ula</div>

                <div class="stat-value">
                    {{ $jumlahKelasUla }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Kelas Wustho</div>

                <div class="stat-value">
                    {{ $jumlahKelasWustho }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Mata Pelajaran</div>

                <div class="stat-value">
                    {{ $jumlahMapel }}
                </div>
            </div>

        </section>

        {{-- RINGKASAN JADWAL --}}
        <section class="panel">

            <div class="panel-head">

                <div>
                    <h2>Ringkasan Jadwal</h2>

                    <div style="font-size:13px;color:var(--muted);margin-top:5px;">
                        {{ $jumlahJadwalJenjang }}
                        entri jadwal aktif pada jenjang terpilih
                    </div>
                </div>

                {{-- PILIHAN JENJANG --}}
                <div class="tabs">

                    <a class="tab {{ $jenjang === 'ula' ? 'active' : '' }}"
                       href="{{ route('admin.dashboard', ['jenjang' => 'ula']) }}">
                        Ula
                    </a>

                    <a class="tab {{ $jenjang === 'wustho' ? 'active' : '' }}"
                       href="{{ route('admin.dashboard', ['jenjang' => 'wustho']) }}">
                        Wustho
                    </a>

                </div>

            </div>

            {{-- KONDISI BELUM ADA JADWAL --}}
            @if ($jadwals->isEmpty())

                <div class="empty-state">

                    <strong>
                        Belum ada jadwal {{ ucfirst($jenjang) }}.
                    </strong>

                    Jadwal akan ditampilkan di bagian ini setelah
                    data penjadwalan lengkap dan proses Generate
                    Jadwal berhasil dijalankan.

                </div>

            @else

                {{-- TABEL RINGKASAN JADWAL --}}
                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Slot</th>
                                <th>Kelas</th>
                                <th>Mata Pelajaran</th>
                                <th>Pengajar</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($jadwals as $jadwal)

                                <tr>

                                    <td>
                                        {{ ucfirst($jadwal->hari) }}
                                    </td>

                                    <td>
                                        {{ $jadwal->slotWaktu->kode_slot ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $jadwal->penugasan->kelas->nama_kelas ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $jadwal->penugasan->mataPelajaran->nama_mapel ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $jadwal->penugasan->pengajar->nama ?? '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

    </main>

</div>

@endsection
