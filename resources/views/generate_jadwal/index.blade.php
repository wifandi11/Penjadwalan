
@extends('layouts.app', ['title' => 'Generate Jadwal - Sistem Penjadwalan Pengajar'])

@section('body')

@php
    $periodeAktif = $periodeAktif ?? collect();

    $periodeDefault = $periodeAktif->count() === 1
        ? $periodeAktif->first()->id
        : '';

    $periodeTerpilih = old('periode_pembelajaran_id', $periodeDefault);

    $jenjangTerpilih = old('jenjang', ['ula', 'wustho']);

    // Siapkan data hasil solver dan audit di cakupan utama Blade.
    // Dengan demikian variabel audit tetap terdefinisi saat view dirender.
    $solverResult = session('solver_result', []);
    $solverResult = is_array($solverResult) ? $solverResult : [];

    $auditLabels = [
        'C1' => 'Pengajar tidak mengalami bentrokan',
        'C2' => 'Kesesuaian penugasan pengajar',
        'C3' => 'Kesesuaian mata pelajaran dengan kurikulum kelas',
        'C4' => 'Frekuensi mata pelajaran mingguan',
        'C5' => 'Kelas tidak mengalami bentrokan',
        'C6' => 'Tidak terdapat slot pembelajaran kosong',
        'C7' => 'Kesesuaian hari dengan ketersediaan pengajar',
        'C8' => 'Ketentuan khusus Tilawati Ula 1, Ula 2, dan Ula 3',
        'C9' => 'Penggunaan slot waktu JP1 dan JP2',
    ];

    $auditResults = $solverResult['audit_constraint'] ?? [];
    $auditResults = is_array($auditResults) ? $auditResults : [];

    $totalAuditViolations = (int) (
        $solverResult['total_pelanggaran_constraint'] ?? 0
    );

    $auditedCodes = array_values(array_intersect(
        array_keys($auditLabels),
        array_keys($auditResults)
    ));

    $auditComplete = count($auditedCodes) === count($auditLabels);
    $auditPassed = $auditComplete && $totalAuditViolations === 0;
@endphp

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

        <a class="nav-link active" href="{{ route('admin.generate-jadwal.index') }}">
            <span class="nav-icon">⚙</span>Generate Jadwal
        </a>

        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}">
            <span class="nav-icon">▧</span>Hasil Jadwal
        </a>
    </aside>

    <main class="main">

        <div class="page-heading">
            <div>
                <h1>Generate Jadwal</h1>
                <p>
                    Jalankan optimasi jadwal pengajar menggunakan
                    Constraint Programming (CP-SAT).
                </p>
            </div>
        </div>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="notice notice-success">
                <strong>{{ session('success') }}</strong>
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="notice notice-error">
                <strong>Generate jadwal belum dapat diselesaikan.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan hasil solver --}}
        @if (!empty($solverResult))

            <section class="panel result-panel">

                <div class="result-heading">
                    <div>
                        <h2>Ringkasan Hasil Solver</h2>
                        <p>Solusi berhasil ditemukan dan disimpan ke database.</p>
                    </div>

                    <span class="status-pill">
                        {{ $solverResult['status'] }}
                    </span>
                </div>

                <div class="result-grid">

                    <div>
                        <small>Periode Pembelajaran</small>
                        <strong>
                            {{ $solverResult['nama_periode'] ?? '-' }}
                        </strong>
                    </div>

                    <div>
                        <small>Jumlah jadwal tersimpan</small>
                        <strong>{{ $solverResult['jumlah_jadwal'] }}</strong>
                    </div>

                    <div>
                        <small>Jumlah kelas diproses</small>
                        <strong>{{ $solverResult['jumlah_kelas'] }}</strong>
                    </div>

                    <div>
                        <small>Waktu komputasi</small>
                        <strong>
                            {{ number_format($solverResult['waktu_komputasi_detik'], 3) }}
                            detik
                        </strong>
                    </div>

                    <div>
                        <small>Variabel aktif</small>
                        <strong>
                            {{ number_format($solverResult['variabel_aktif']) }}
                        </strong>
                    </div>

                    <div>
                        <small>Jumlah cabang</small>
                        <strong>
                            {{ number_format($solverResult['jumlah_cabang']) }}
                        </strong>
                    </div>

                    <div>
                        <small>Jumlah konflik solver</small>
                        <strong>
                            {{ number_format($solverResult['jumlah_konflik']) }}
                        </strong>
                    </div>

                </div>

                {{-- Hasil audit hard constraint C1-C9 --}}
                <section class="audit-panel" aria-label="Hasil audit hard constraint">
                    <div class="audit-heading">
                        <div>
                            <h3>Hasil Audit Hard Constraint C1-C9</h3>
                            <p>Pemeriksaan ulang jadwal hasil solver sebelum disimpan ke database.</p>
                        </div>

                        @if ($auditComplete)
                            <span class="audit-status {{ $auditPassed ? 'is-pass' : 'is-fail' }}">
                                {{ $auditPassed ? 'SEMUA TERPENUHI' : 'ADA PELANGGARAN' }}
                            </span>
                        @else
                            <span class="audit-status is-pending">AUDIT BELUM LENGKAP</span>
                        @endif
                    </div>

                    @if ($auditComplete)
                        <div class="audit-summary-grid">
                            <div class="audit-summary-item">
                                <small>Constraint diperiksa</small>
                                <strong>{{ count($auditedCodes) }} / 9</strong>
                            </div>
                            <div class="audit-summary-item">
                                <small>Total pelanggaran</small>
                                <strong>{{ number_format($totalAuditViolations) }}</strong>
                            </div>
                            <div class="audit-summary-item">
                                <small>Hasil pemeriksaan</small>
                                <strong>{{ $auditPassed ? 'Lolos' : 'Perlu diperiksa' }}</strong>
                            </div>
                        </div>

                        <div class="audit-table-wrap">
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Constraint</th>
                                        <th>Jumlah Pelanggaran</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($auditLabels as $code => $label)
                                        @php
                                            $auditItem = $auditResults[$code] ?? [];
                                            $violationCount = (int) ($auditItem['jumlah_pelanggaran'] ?? 0);
                                            $auditStatus = $auditItem['status'] ?? 'BELUM DIAUDIT';
                                            $rowPassed = $auditStatus === 'TERPENUHI' && $violationCount === 0;
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $code }}</strong></td>
                                            <td>
                                                {{ $label }}
                                                @if (!empty($auditItem['detail']))
                                                    <ul class="audit-detail-list">
                                                        @foreach ($auditItem['detail'] as $detail)
                                                            <li>{{ $detail }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                            <td>{{ number_format($violationCount) }}</td>
                                            <td>
                                                <span class="audit-status {{ $rowPassed ? 'is-pass' : 'is-fail' }}">
                                                    {{ $auditStatus }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <p class="audit-footnote">
                            Status terpenuhi menunjukkan bahwa pemeriksaan ulang tidak menemukan pelanggaran pada indikator constraint tersebut.
                            Pemeriksaan C1 turut memperhitungkan jadwal aktif jenjang lain yang tidak sedang digenerate.
                        </p>
                    @else
                        <div class="audit-unavailable">
                            Data audit C1-C9 belum tersedia atau tidak lengkap pada hasil generate ini.
                            Jangan menyimpulkan seluruh hard constraint telah terpenuhi sebelum audit berhasil ditampilkan.
                        </div>
                    @endif
                </section>
            </section>
        @endif

        {{-- Form generate --}}
        <section class="panel">

            <div class="panel-head">
                <div>
                    <h2>Pengaturan Generate Jadwal</h2>
                    <p class="panel-description">
                        Pilih periode pembelajaran dan jenjang yang akan
                        disertakan dalam proses penjadwalan.
                    </p>
                </div>
            </div>

            <form
                id="formGenerateJadwal"
                method="POST"
                action="{{ route('admin.generate-jadwal.store') }}"
                onsubmit="return confirm('Jalankan CP-SAT untuk periode dan jenjang yang dipilih? Jadwal lama hanya akan diganti pada periode dan kelas terpilih setelah solusi berhasil ditemukan.');"
            >
                @csrf

                {{-- PILIH PERIODE --}}
                <div class="form-group">
                    <label for="periode_pembelajaran_id">
                        Periode Pembelajaran
                        <span class="required">*</span>
                    </label>

                    <select
                        class="form-control"
                        name="periode_pembelajaran_id"
                        id="periode_pembelajaran_id"
                        required
                        {{ $periodeAktif->isEmpty() ? 'disabled' : '' }}
                    >
                        <option value="">-- Pilih Periode Pembelajaran --</option>

                        @foreach ($periodeAktif as $periode)
                            <option
                                value="{{ $periode->id }}"
                                {{ (string) $periodeTerpilih === (string) $periode->id ? 'selected' : '' }}
                            >
                                {{ $periode->nama_periode }}
                                ({{ $periode->kode_periode }})
                            </option>
                        @endforeach
                    </select>

                    @error('periode_pembelajaran_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                    <small class="help-text">
                        Pilih periode pembelajaran yang akan digunakan
                        untuk menyimpan hasil jadwal.
                    </small>
                </div>

                @if ($periodeAktif->isEmpty())
                    <div class="notice notice-warning">
                        <strong>Belum ada periode pembelajaran aktif.</strong>
                        Silakan tambahkan periode pembelajaran dan ubah
                        statusnya menjadi aktif sebelum menjalankan Generate Jadwal.
                    </div>
                @endif

                {{-- PILIH JENJANG --}}
                <div class="form-group">
                    <label>
                        Jenjang yang Dijadwalkan
                        <span class="required">*</span>
                    </label>

                    <div class="jenjang-options">

                        <label class="jenjang-option" for="jenjang_ula">
                            <input
                                type="checkbox"
                                id="jenjang_ula"
                                name="jenjang[]"
                                value="ula"
                                {{ in_array('ula', $jenjangTerpilih) ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Ula</strong>
                                <small>
                                    Penjadwalan untuk seluruh kelas jenjang Ula.
                                </small>
                            </span>
                        </label>

                        <label class="jenjang-option" for="jenjang_wustho">
                            <input
                                type="checkbox"
                                id="jenjang_wustho"
                                name="jenjang[]"
                                value="wustho"
                                {{ in_array('wustho', $jenjangTerpilih) ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Wustho</strong>
                                <small>
                                    Penjadwalan untuk seluruh kelas jenjang Wustho.
                                </small>
                            </span>
                        </label>

                    </div>

                    @error('jenjang')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- INFORMASI HARD CONSTRAINT --}}
                <div class="schedule-note">
                    <strong>Ketentuan Hard Constraint</strong>

                    <p>
                        Solver menjalankan pembatasan bentrok pengajar,
                        kesesuaian penugasan dan kurikulum, frekuensi mingguan,
                        satu pelajaran per slot kelas, tidak ada slot kosong,
                        ketersediaan hari pengajar, Tilawati dua hari berbeda
                        untuk Ula 1–3, serta penggunaan JP1 dan JP2.
                    </p>

                    <p>
                        Jika hanya satu jenjang dipilih, jadwal aktif jenjang
                        lainnya pada periode yang sama tetap dipertahankan
                        dan digunakan untuk mencegah bentrok pengajar
                        lintas jenjang.
                    </p>
                </div>

                <div class="form-actions">
                    <button
                        type="submit"
                        id="btnGenerateJadwal"
                        class="generate-button"
                        {{ $periodeAktif->isEmpty() ? 'disabled' : '' }}
                        aria-busy="false"
                    >
                        <span class="button-icon" aria-hidden="true">⚙</span>
                        <span class="button-spinner" aria-hidden="true"></span>
                        <span id="generateButtonLabel">Jalankan Generate CP-SAT</span>
                    </button>
                </div>

            </form>
        </section>

        <div class="info-note">
            <strong>Perhatian:</strong>

            Pastikan data kurikulum, penugasan pengajar, dan ketersediaan
            hari sudah benar. Jika ada pasangan kelas–mata pelajaran yang
            belum memiliki penugasan, proses akan dihentikan dan daftar
            data yang perlu dilengkapi akan ditampilkan.

            Jadwal lama tidak dihapus jika solver gagal. Generate ulang
            hanya mengganti jadwal pada periode dan kelas yang dipilih.
        </div>

    </main>
</div>

{{-- Overlay indikator proses generate --}}
<div
    id="generateLoadingOverlay"
    class="generate-loading-overlay"
    aria-hidden="true"
>
    <div class="generate-loading-card" role="status" aria-live="polite">
        <div class="generate-loading-spinner" aria-hidden="true"></div>
        <h2>Memproses Jadwal</h2>
        <p>
            CP-SAT sedang menyusun jadwal pengajar berdasarkan data dan
            ketentuan yang dipilih. Mohon jangan menutup atau memuat ulang halaman.
        </p>
        <span class="generate-loading-caption">Sedang menjalankan solver...</span>
    </div>
</div>

<style>
.panel-head {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    margin-bottom:20px;
}

.panel-head h2 {
    margin:0;
    font-size:19px;
}

.panel-description {
    margin:7px 0 0;
    color:var(--muted, #73816f);
    font-size:13px;
}

.form-group {
    margin-bottom:22px;
}

.form-group > label {
    display:block;
    margin-bottom:9px;
    font-size:14px;
    font-weight:700;
    color:#294b2d;
}

.required {
    color:#c62828;
}

.form-control {
    width:100%;
    border:1px solid #cfdacb;
    border-radius:8px;
    padding:12px 13px;
    font-size:14px;
    background:#fff;
}

.form-control:focus {
    border-color:#4f9848;
    outline:none;
    box-shadow:0 0 0 3px rgba(79,152,72,.12);
}

.help-text {
    display:block;
    color:#71806f;
    font-size:12px;
    margin-top:7px;
}

.field-error {
    display:block;
    color:#b42318;
    font-size:12px;
    margin-top:6px;
}

.jenjang-options {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.jenjang-option {
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:18px;
    border:1px solid #dce6d8;
    border-radius:10px;
    background:#fbfdf9;
    cursor:pointer;
}

.jenjang-option input {
    width:18px;
    height:18px;
    margin-top:2px;
    accent-color:#367b42;
}

.jenjang-option span {
    display:flex;
    flex-direction:column;
    gap:5px;
}

.jenjang-option strong {
    color:#294b2d;
    font-size:15px;
}

.jenjang-option small {
    color:#71806f;
    font-size:12px;
    line-height:1.5;
}

.schedule-note {
    margin-top:20px;
    padding:15px 17px;
    border-radius:9px;
    background:#f4f8f1;
    border:1px solid #dce9d7;
    color:#52664e;
    font-size:13px;
}

.schedule-note p {
    margin:6px 0 0;
    line-height:1.6;
}

.form-actions {
    display:flex;
    justify-content:flex-end;
    margin-top:22px;
}

.generate-button {
    border:0;
    border-radius:8px;
    padding:11px 18px;
    background:#367b42;
    color:white;
    font-weight:700;
    cursor:pointer;
}

.generate-button:hover {
    background:#2c6837;
}

.generate-button:disabled {
    background:#9ba99b;
    cursor:not-allowed;
}

.generate-button span {
    margin-right:7px;
}

.generate-button .button-spinner {
    display:none;
    width:14px;
    height:14px;
    border:2px solid rgba(255,255,255,.45);
    border-top-color:#fff;
    border-radius:50%;
    vertical-align:-2px;
    animation:generate-spin .75s linear infinite;
}

.generate-button.is-loading .button-spinner {
    display:inline-block;
}

.generate-button.is-loading .button-icon {
    display:none;
}

.generate-loading-overlay {
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(18, 31, 20, .55);
}

.generate-loading-overlay.is-visible {
    display:flex;
}

.generate-loading-card {
    width:100%;
    max-width:390px;
    padding:30px 25px;
    border-radius:16px;
    background:#fff;
    text-align:center;
    box-shadow:0 18px 55px rgba(0,0,0,.22);
}

.generate-loading-spinner {
    width:52px;
    height:52px;
    margin:0 auto 18px;
    border:5px solid #e5eee2;
    border-top-color:#367b42;
    border-radius:50%;
    animation:generate-spin .8s linear infinite;
}

@keyframes generate-spin {
    to { transform:rotate(360deg); }
}

.generate-loading-card h2 {
    margin:0 0 9px;
    color:#294b2d;
    font-size:20px;
}

.generate-loading-card p {
    margin:0;
    color:#657365;
    font-size:13px;
    line-height:1.6;
}

.generate-loading-caption {
    display:inline-block;
    margin-top:15px;
    color:#367b42;
    font-size:12px;
    font-weight:700;
}

.notice {
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:14px;
    font-size:13px;
    line-height:1.6;
}

.notice-success {
    background:#eef8ee;
    border:1px solid #cfe6ce;
    color:#286638;
}

.notice-error {
    background:#fff0ef;
    border:1px solid #f0c6c2;
    color:#a3342d;
}

.notice-error ul {
    margin:7px 0 0;
    padding-left:20px;
}

.notice-warning {
    background:#fff8e8;
    border:1px solid #f0dfae;
    color:#805e16;
}

.info-note {
    margin-top:14px;
    padding:12px 14px;
    background:#faf8ef;
    border:1px solid #eee5c8;
    border-radius:8px;
    color:#75673c;
    font-size:12px;
    line-height:1.6;
}

.result-panel {
    margin-bottom:16px;
}

.result-heading {
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:15px;
    margin-bottom:16px;
}

.result-heading h2 {
    margin:0;
    font-size:18px;
}

.result-heading p {
    margin:6px 0 0;
    color:var(--muted);
    font-size:13px;
}

.status-pill {
    padding:6px 10px;
    border-radius:20px;
    background:#eaf5e8;
    color:#286b34;
    font-size:11px;
    font-weight:700;
}

.result-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:12px;
}

.result-grid div {
    padding:13px;
    border:1px solid #e5ece1;
    border-radius:8px;
}

.result-grid small {
    display:block;
    color:var(--muted);
    font-size:11px;
    margin-bottom:6px;
}

.result-grid strong {
    color:#294b2d;
    font-size:16px;
    overflow-wrap:anywhere;
}

.audit-panel {
    margin-top:22px;
    padding-top:20px;
    border-top:1px solid #e5ece1;
}

.audit-heading {
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:14px;
    margin-bottom:14px;
}

.audit-heading h3 {
    margin:0;
    color:#294b2d;
    font-size:16px;
}

.audit-heading p {
    margin:6px 0 0;
    color:var(--muted);
    font-size:12px;
    line-height:1.5;
}

.audit-status {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 9px;
    border-radius:20px;
    font-size:10px;
    font-weight:700;
    white-space:nowrap;
}

.audit-status.is-pass {
    background:#eaf5e8;
    color:#286b34;
}

.audit-status.is-fail {
    background:#fff0ef;
    color:#a3342d;
}

.audit-status.is-pending {
    background:#fff8e8;
    color:#805e16;
}

.audit-summary-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:10px;
    margin-bottom:14px;
}

.audit-summary-item {
    padding:11px 12px;
    border:1px solid #e5ece1;
    border-radius:8px;
    background:#fbfdf9;
}

.audit-summary-item small {
    display:block;
    margin-bottom:5px;
    color:var(--muted);
    font-size:11px;
}

.audit-summary-item strong {
    color:#294b2d;
    font-size:15px;
}

.audit-table-wrap {
    width:100%;
    overflow-x:auto;
    border:1px solid #e5ece1;
    border-radius:8px;
}

.audit-table {
    width:100%;
    border-collapse:collapse;
    min-width:620px;
    background:#fff;
}

.audit-table th,
.audit-table td {
    padding:11px 12px;
    border-bottom:1px solid #edf1ea;
    text-align:left;
    vertical-align:top;
    font-size:12px;
}

.audit-table th {
    background:#f7faf5;
    color:#52664e;
    font-weight:700;
}

.audit-table tbody tr:last-child td {
    border-bottom:0;
}

.audit-table td:first-child {
    width:65px;
    color:#294b2d;
}

.audit-table td:nth-child(3) {
    width:145px;
    white-space:nowrap;
}

.audit-table td:last-child {
    width:135px;
}

.audit-detail-list {
    margin:7px 0 0;
    padding-left:18px;
    color:#a3342d;
    line-height:1.5;
}

.audit-footnote {
    margin:11px 0 0;
    color:var(--muted);
    font-size:11px;
    line-height:1.5;
}

.audit-unavailable {
    padding:12px 14px;
    border:1px solid #f0dfae;
    border-radius:8px;
    background:#fff8e8;
    color:#805e16;
    font-size:12px;
    line-height:1.6;
}

@media(max-width:700px) {
    .jenjang-options,
    .result-grid,
    .audit-summary-grid {
        grid-template-columns:1fr;
    }

    .audit-heading {
        flex-direction:column;
    }

    .form-actions {
        justify-content:stretch;
    }

    .generate-button {
        width:100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formGenerateJadwal');
    const button = document.getElementById('btnGenerateJadwal');
    const buttonLabel = document.getElementById('generateButtonLabel');
    const loadingOverlay = document.getElementById('generateLoadingOverlay');

    if (!form || !button || !buttonLabel || !loadingOverlay) {
        return;
    }

    form.addEventListener('submit', function (event) {
        // Jangan tampilkan loading jika konfirmasi bawaan dibatalkan.
        if (event.defaultPrevented) {
            return;
        }

        // Pemeriksaan tambahan agar indikator hanya muncul pada form yang valid.
        if (!form.checkValidity()) {
            return;
        }

        // Cegah pengiriman berulang dan tampilkan indikator proses.
        button.disabled = true;
        button.classList.add('is-loading');
        button.setAttribute('aria-busy', 'true');
        buttonLabel.textContent = 'Sedang Memproses...';

        loadingOverlay.classList.add('is-visible');
        loadingOverlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    });
});
</script>

@endsection
