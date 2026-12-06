@extends('layouts.app', ['title' => 'Hasil Jadwal Saya - Sistem Penjadwalan'])

@section('body')
<header class="topbar">
    <div class="brand">
        <div class="brand-mark">DM</div>
        <span>Sistem Penjadwalan Pengajar</span>
    </div>

    <div class="top-user">
        <span>{{ auth()->user()->name }} · Pengajar</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar</button>
        </form>
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Pengajar</div>

        <a class="nav-link" href="{{ route('pengajar.dashboard') }}">
            <span class="nav-icon">⌂</span>Dashboard
        </a>
        <a class="nav-link" href="{{ route('pengajar.data-pengajar.index') }}">
            <span class="nav-icon">♙</span>Data Pengajar
        </a>
        <a class="nav-link" href="{{ route('pengajar.penugasan.index') }}">
            <span class="nav-icon">☷</span>Data Penugasan
        </a>
        <a class="nav-link" href="{{ route('pengajar.ketersediaan.index') }}">
            <span class="nav-icon">▣</span>Ketersediaan Hari
        </a>
        <a class="nav-link active" href="{{ route('pengajar.hasil-jadwal.index', $periodeTerpilih ? ['periode_pembelajaran_id' => $periodeTerpilih->id] : []) }}">
            <span class="nav-icon">▧</span>Hasil Jadwal
        </a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>Hasil Jadwal Saya</h1>
                <p>Jadwal mengajar berdasarkan periode pembelajaran yang dipilih.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="notice notice-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="panel period-panel">
            <div class="period-heading">
                <div>
                    <h2>Periode Pembelajaran</h2>
                    <p>Pilih semester untuk melihat jadwal mengajar dan arsip periode sebelumnya.</p>
                </div>
            </div>

            @if ($periodeList->isNotEmpty())
                <form method="GET" action="{{ route('pengajar.hasil-jadwal.index') }}" class="period-form">
                    <div class="period-field">
                        <label for="periode_pembelajaran_id">Tahun Ajaran / Semester</label>
                        <select
                            name="periode_pembelajaran_id"
                            id="periode_pembelajaran_id"
                            class="form-control"
                            required
                        >
                            @foreach ($periodeList as $periode)
                                <option
                                    value="{{ $periode->id }}"
                                    @selected((int) ($periodeTerpilih?->id ?? 0) === (int) $periode->id)
                                >
                                    {{ $periode->nama_periode }}
                                    @if ($periode->status === 'aktif')
                                        · Aktif
                                    @elseif ($periode->status === 'persiapan')
                                        · Persiapan
                                    @else
                                        · Selesai
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Tampilkan Jadwal</button>
                </form>
            @else
                <div class="empty-state period-empty">
                    <strong>Belum ada arsip periode pembelajaran.</strong>
                    Jadwal akan ditampilkan setelah Admin menyimpan hasil Generate Jadwal pada suatu periode.
                </div>
            @endif
        </section>

        <section class="panel schedule-panel">
            <div class="panel-head">
                <div>
                    <h2>{{ $pengajar->nama }}</h2>
                    <p class="schedule-period">
                        {{ $periodeTerpilih?->nama_periode ?? 'Periode belum tersedia' }}
                    </p>
                </div>
                <span class="schedule-status">{{ $jadwals->count() }} jadwal</span>
            </div>

            @if (!$periodeTerpilih)
                <div class="empty-state">
                    <strong>Belum ada periode yang dapat ditampilkan.</strong>
                    Silakan hubungi Admin apabila jadwal Anda seharusnya sudah tersedia.
                </div>
            @elseif ($jadwals->isEmpty())
                <div class="empty-state">
                    <strong>Belum ada jadwal untuk Anda pada periode ini.</strong>
                    Periksa kembali periode yang dipilih atau hubungi Admin.
                </div>
            @else
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Kelas</th>
                                <th>Jenjang</th>
                                <th>Mata Pelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwals as $index => $jadwal)
                                @php
                                    $hariLabel = [
                                        'senin' => 'Senin',
                                        'selasa' => 'Selasa',
                                        'rabu' => 'Rabu',
                                        'kamis' => 'Kamis',
                                        'jumat' => "Jum'at",
                                        'sabtu' => 'Sabtu',
                                    ];
                                    $hariKey = strtolower(trim((string) $jadwal->hari));
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $hariLabel[$hariKey] ?? ucfirst($jadwal->hari) }}</td>
                                    <td>{{ $jadwal->slotWaktu?->kode_slot ?? '-' }}</td>
                                    <td>{{ $jadwal->nama_kelas_snapshot ?? '-' }}</td>
                                    <td>{{ $jadwal->jenjang_snapshot ? ucfirst($jadwal->jenjang_snapshot) : '-' }}</td>
                                    <td>{{ $jadwal->nama_mapel_snapshot ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</div>

<style>
    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .page-heading h1 {
        margin: 0 0 6px;
        font-size: 25px;
    }

    .page-heading p {
        margin: 0;
        color: var(--muted, #687568);
        font-size: 14px;
    }

    .panel {
        background: #fff;
        border: 1px solid #e2e9df;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: 0 4px 16px rgba(30, 60, 30, .04);
    }

    .period-heading h2,
    .panel-head h2 {
        margin: 0;
        font-size: 18px;
    }

    .period-heading p,
    .schedule-period {
        margin: 6px 0 0;
        color: #687568;
        font-size: 13px;
    }

    .period-form {
        display: flex;
        align-items: end;
        gap: 12px;
        margin-top: 18px;
    }

    .period-field {
        flex: 1;
        min-width: 220px;
    }

    .period-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #344333;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #cfdacb;
        border-radius: 8px;
        padding: 12px 13px;
        font-size: 14px;
        background: #fff;
    }

    .form-control:focus {
        border-color: #4f9848;
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 152, 72, .12);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-primary {
        background: #398c43;
        color: #fff;
    }

    .panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
    }

    .schedule-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 12px;
        background: #edf8e9;
        color: #306a2f;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-scroll {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .data-table th,
    .data-table td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e8eee5;
        font-size: 13px;
    }

    .data-table th {
        background: #f6f9f4;
        color: #4b5e47;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 34px 14px;
        color: #687568;
    }

    .empty-state strong {
        display: block;
        color: #344333;
        margin-bottom: 7px;
    }

    .period-empty {
        padding-bottom: 12px;
    }

    .notice {
        padding: 12px 14px;
        border-radius: 8px;
        margin: 0 0 15px;
        font-size: 13px;
    }

    .notice-success {
        background: #edf8e9;
        border: 1px solid #cde8c5;
        color: #306a2f;
    }

    .notice-error {
        background: #fff0ef;
        border: 1px solid #f0c6c2;
        color: #a3342d;
    }

    @media (max-width: 760px) {
        .page-heading,
        .panel-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .panel {
            padding: 14px;
        }

        .period-form {
            align-items: stretch;
            flex-direction: column;
        }

        .period-form .btn {
            width: 100%;
        }
    }
</style>
@endsection
