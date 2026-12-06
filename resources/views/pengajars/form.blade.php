
@extends('layouts.app', [
    'title' => ($mode === 'edit' ? 'Edit Pengajar' : 'Tambah Pengajar')
        . ' - Sistem Penjadwalan'
])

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
                <h1>
                    {{ $mode === 'edit' ? 'Edit Pengajar' : 'Tambah Pengajar' }}
                </h1>

                <p>
                    {{ $mode === 'edit'
                        ? 'Perbarui identitas lengkap pengajar.'
                        : 'Masukkan identitas lengkap pengajar.' }}
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="notice notice-error">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel form-panel">
            <form
                method="POST"
                action="{{ $mode === 'edit'
                    ? route('admin.pengajar.update', $pengajar)
                    : route('admin.pengajar.store') }}"
            >
                @csrf

                @if ($mode === 'edit')
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama">
                        Nama Lengkap Pengajar
                        <span class="required">*</span>
                    </label>

                    <input
                        class="form-control"
                        id="nama"
                        name="nama"
                        type="text"
                        value="{{ old('nama', $pengajar->nama) }}"
                        placeholder="Masukkan nama lengkap pengajar"
                        maxlength="255"
                        required
                        autofocus
                    >

                    @error('nama')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">
                        Alamat Lengkap
                        <span class="required">*</span>
                    </label>

                    <textarea
                        class="form-control"
                        id="alamat"
                        name="alamat"
                        rows="4"
                        maxlength="2000"
                        placeholder="Masukkan alamat lengkap pengajar"
                        required
                    >{{ old('alamat', $pengajar->alamat) }}</textarea>

                    @error('alamat')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_tlp">
                        Nomor Telepon
                        <span class="required">*</span>
                    </label>

                    <input
                        class="form-control"
                        id="no_tlp"
                        name="no_tlp"
                        type="tel"
                        value="{{ old('no_tlp', $pengajar->no_tlp) }}"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        maxlength="30"
                        required
                    >

                    @error('no_tlp')
                        <span class="field-error">{{ $message }}</span>
                    @enderror

                    <small class="help-text">
                        Masukkan nomor telepon yang masih aktif.
                        Nomor disimpan sebagai teks agar angka 0 di awal tidak hilang.
                    </small>
                </div>

                <div class="form-actions">
                    <a class="btn btn-cancel"
                        href="{{ route('admin.pengajar.index') }}">
                        Batal
                    </a>

                    <button class="btn btn-save" type="submit">
                        {{ $mode === 'edit'
                            ? 'Simpan Perubahan'
                            : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </section>
    </main>
</div>

<style>
.form-panel {
    max-width: 760px;
}

.form-group {
    margin-bottom: 22px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 700;
}

.required {
    color: #c62828;
}

.form-control {
    width: 100%;
    border: 1px solid #cfdacb;
    border-radius: 8px;
    padding: 12px 13px;
    font-size: 14px;
    font-family: inherit;
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.form-control:focus {
    border-color: #4f9848;
    outline: none;
    box-shadow: 0 0 0 3px rgba(79,152,72,.12);
}

.field-error {
    display: block;
    color: #b42318;
    font-size: 12px;
    margin-top: 6px;
}

.help-text {
    display: block;
    color: #687568;
    font-size: 12px;
    margin-top: 7px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 28px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 8px;
    padding: 11px 17px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.btn-cancel {
    background: #f0f3ee;
    color: #41533e;
}

.btn-save {
    background: #398c43;
    color: #fff;
}

.btn-save:hover {
    background: #2e7537;
}

.notice {
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 17px;
    font-size: 14px;
}

.notice-error {
    background: #fff0ef;
    border: 1px solid #f0c6c2;
    color: #a3342d;
}

.notice-error ul {
    margin: 8px 0 0 20px;
}
</style>
@endsection
