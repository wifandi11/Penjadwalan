@extends('layouts.app', ['title' => 'Hasil Jadwal - Sistem Penjadwalan Pengajar'])

@section('body')
<header class="topbar">
    <div class="brand">
        <div class="brand-mark">DM</div>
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
        <a class="nav-link" href="{{ route('admin.pengajar.index') }}">
            <span class="nav-icon">♙</span>Data Pengajar
        </a>
        <a class="nav-link" href="{{ route('admin.kelas.index') }}">
            <span class="nav-icon">▦</span>Data Kelas
        </a>
        <a class="nav-link" href="{{ route('admin.mapel.index') }}">
            <span class="nav-icon">▤</span>Data Mapel
        </a>
        <a class="nav-link" href="{{ route('admin.penugasan.index') }}">
            <span class="nav-icon">☷</span>Data Penugasan
        </a>
        <a class="nav-link" href="{{ route('admin.ketersediaan.index') }}">
            <span class="nav-icon">▣</span>Data Ketersediaan Hari
        </a>
        <a class="nav-link" href="{{ route('admin.slot-waktu.index') }}">
            <span class="nav-icon">◷</span>Slot Waktu
        </a>

        <hr class="nav-separator">
        <div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.generate-jadwal.index') }}">
            <span class="nav-icon">⚙</span>Generate Jadwal
        </a>
        <a class="nav-link active" href="{{ route('admin.hasil-jadwal.index', ['jenjang' => $jenjang]) }}">
            <span class="nav-icon">▧</span>Hasil Jadwal
        </a>
    </aside>

    <main class="main hasil-main">
        <div class="page-heading">
            <div>
                <h1>Hasil Jadwal</h1>
                <p>Jadwal pengajar Madrasah Diniyah yang dihasilkan oleh solver CP-SAT.</p>
            </div>
        </div>

        @if ($errors->has('hasil'))
            <div class="hasil-alert hasil-alert-error">{{ $errors->first('hasil') }}</div>
        @endif

        <section class="panel hasil-toolbar">
            <div class="hasil-toolbar-top">
                <div>
                    <h2>Jadwal Jenjang {{ $namaJenjang }}</h2>
                    <p>
                        {{ $jumlahKelas }} kelas · {{ $totalJadwal }} jadwal tersimpan
                        @if ($periodeTerpilih)
                            · {{ $periodeTerpilih->nama_periode }}
                        @endif
                    </p>
                </div>
                <div class="hasil-actions">
                    <a class="download-button excel-button"
                       href="{{ route('admin.hasil-jadwal.excel', ['jenjang' => $jenjang, 'periode_pembelajaran_id' => $periodeTerpilihId]) }}">
                        <span>↓</span> Download Excel
                    </a>
                    <a class="download-button pdf-button"
                       href="{{ route('admin.hasil-jadwal.pdf', ['jenjang' => $jenjang, 'periode_pembelajaran_id' => $periodeTerpilihId]) }}">
                        <span>↓</span> Download PDF
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.hasil-jadwal.index') }}" class="period-filter">
                <input type="hidden" name="jenjang" value="{{ $jenjang }}">
                <div class="period-filter-field">
                    <label for="periode_pembelajaran_id">Periode Pembelajaran</label>
                    <select name="periode_pembelajaran_id" id="periode_pembelajaran_id" class="period-select">
                        @forelse ($periodeList as $periode)
                            <option value="{{ $periode->id }}"
                                {{ (int) $periodeTerpilihId === (int) $periode->id ? 'selected' : '' }}>
                                {{ $periode->nama_periode }}
                                @if ($periode->status === 'aktif') (Aktif) @endif
                            </option>
                        @empty
                            <option value="">Belum ada periode dengan arsip jadwal</option>
                        @endforelse
                    </select>
                </div>
                <button type="submit" class="period-submit" {{ $periodeList->isEmpty() ? 'disabled' : '' }}>
                    Tampilkan Jadwal
                </button>
            </form>

            <div class="tabs hasil-tabs">
                <a class="tab {{ $jenjang === 'ula' ? 'active' : '' }}"
                   href="{{ route('admin.hasil-jadwal.index', ['jenjang' => 'ula', 'periode_pembelajaran_id' => $periodeTerpilihId]) }}">Ula</a>
                <a class="tab {{ $jenjang === 'wustho' ? 'active' : '' }}"
                   href="{{ route('admin.hasil-jadwal.index', ['jenjang' => 'wustho', 'periode_pembelajaran_id' => $periodeTerpilihId]) }}">Wustho</a>
            </div>
        </section>

        <section class="panel hasil-table-panel">
            @if (!$periodeTerpilih)
                <div class="empty-state">
                    <strong>Belum ada periode pembelajaran yang memiliki arsip jadwal.</strong>
                    Jalankan Generate Jadwal setelah memilih periode pembelajaran.
                </div>
            @elseif (empty($kelas))
                <div class="empty-state">
                    <strong>Belum ada jadwal {{ $namaJenjang }} pada periode ini.</strong>
                    Pilih periode lain atau periksa hasil Generate Jadwal.
                </div>
            @elseif ($totalJadwal === 0)
                <div class="empty-state">
                    <strong>Belum ada jadwal {{ $namaJenjang }} pada periode {{ $periodeTerpilih->nama_periode }}.</strong>
                    Periksa jenjang atau pilih periode lain.
                </div>
            @else
                <div class="schedule-scroll">
                    <table class="schedule-table">
                        <thead>
                            <tr>
                                <th class="day-heading">HARI</th>
                                <th class="slot-heading">JAM</th>
                                @foreach ($kelas as $class)
                                    <th>{{ $class['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hariList as $day)
                                @foreach ($slotList as $slotIndex => $slot)
                                    <tr>
                                        @if ($slotIndex === 0)
                                            <th class="day-cell" rowspan="2">{{ $day['label'] }}</th>
                                        @endif

                                        <td class="slot-cell">{{ $slot['label'] }}</td>

                                        @foreach ($kelas as $class)
                                            @php
                                                $entry = $matrix[$class['id']][$day['key']][$slot['code']] ?? null;
                                            @endphp
                                            <td class="subject-cell">
                                                @if ($entry)
                                                    <strong>{{ mb_strtoupper($entry['mapel'], 'UTF-8') }}</strong>
                                                    <span>{{ $entry['pengajar'] }}</span>
                                                @else
                                                    <strong class="empty-subject">-</strong>
                                                    <span class="empty-teacher">Belum terisi</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <p class="hasil-footnote">
            Keterangan: JP1 ditampilkan sebagai Jam I dan JP2 sebagai Jam II. Nama pengajar, kelas, jenjang, dan mata pelajaran ditampilkan berdasarkan snapshot saat jadwal di-generate. Arsip periode sebelumnya tidak berubah ketika data master diperbarui.
        </p>
    </main>
</div>

<style>
    .hasil-main { min-width: 0; }
    .hasil-toolbar { margin-bottom: 18px; }
    .hasil-toolbar-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }
    .hasil-toolbar-top h2 { margin: 0; font-size: 20px; }
    .hasil-toolbar-top p { margin: 6px 0 0; color: var(--muted); font-size: 13px; }
    .hasil-actions { display: flex; gap: 9px; flex-wrap: wrap; }
    .download-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #d8e4d5;
    }
    .excel-button { background: #eaf5e9; color: #226b35; }
    .pdf-button { background: #fceeee; color: #a43a35; }
    .period-filter {
        display: flex;
        align-items: end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .period-filter-field { display: flex; flex-direction: column; gap: 6px; min-width: 260px; }
    .period-filter-field label { color: var(--muted); font-size: 12px; font-weight: 700; }
    .period-select {
        min-width: 280px;
        max-width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5d0;
        border-radius: 8px;
        background: #fff;
        color: #263a2c;
        font: inherit;
    }
    .period-submit {
        padding: 10px 14px;
        border: 1px solid #365b76;
        border-radius: 8px;
        background: #365b76;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .period-submit:disabled { opacity: .55; cursor: not-allowed; }
    .hasil-tabs { margin-top: 18px; }
    .hasil-table-panel { padding: 14px; }
    .schedule-scroll { width: 100%; overflow-x: auto; }
    .schedule-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        table-layout: fixed;
        background: #fff;
    }
    .schedule-table th,
    .schedule-table td {
        border: 1px solid #cbd5d0;
        text-align: center;
        padding: 9px 7px;
    }
    .schedule-table thead th {
        background: #365b76;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .2px;
    }
    .schedule-table .day-heading { width: 82px; }
    .schedule-table .slot-heading { width: 58px; }
    .schedule-table .day-cell {
        background: #f0f4ef;
        color: #263a2c;
        font-size: 12px;
        vertical-align: middle;
        width: 82px;
    }
    .schedule-table .slot-cell {
        background: #f7f8f5;
        color: #344638;
        width: 58px;
        font-weight: 700;
    }
    .schedule-table .subject-cell {
        min-width: 120px;
        height: 56px;
        background: #eaf1f5;
        vertical-align: middle;
    }
    .schedule-table .subject-cell strong {
        display: block;
        color: #244c68;
        font-size: 12px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .schedule-table .subject-cell span {
        display: block;
        margin-top: 5px;
        color: #36443b;
        font-size: 11px;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }
    .schedule-table .subject-cell .empty-subject,
    .schedule-table .subject-cell .empty-teacher { color: #929b95; }
    .hasil-footnote { margin-top: 12px; color: var(--muted); font-size: 12px; }
    .hasil-alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
    .hasil-alert-error { color: #963b35; background: #fff0ef; border: 1px solid #efc7c3; }

    @media (max-width: 700px) {
        .hasil-actions { width: 100%; }
        .download-button { flex: 1; }
        .hasil-table-panel { padding: 8px; }
    }

    @media print {
        .topbar, .sidebar, .hasil-toolbar, .hasil-footnote { display: none !important; }
        .app-shell { display: block !important; }
        .main { padding: 0 !important; margin: 0 !important; }
        .page-heading { margin-bottom: 10px !important; }
        .hasil-table-panel { box-shadow: none !important; border: 0 !important; padding: 0 !important; }
        .schedule-scroll { overflow: visible !important; }
        .schedule-table { min-width: 0 !important; }
        .schedule-table th, .schedule-table td { padding: 5px 3px !important; font-size: 9px !important; }
        .schedule-table .subject-cell strong { font-size: 8px !important; }
        .schedule-table .subject-cell span { font-size: 7px !important; }
        @page { size: landscape; margin: 10mm; }
    }
</style>
@endsection
