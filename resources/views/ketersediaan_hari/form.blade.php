@extends('layouts.app', ['title' => ($mode === 'create' ? 'Tambah' : 'Edit') . ' Ketersediaan Hari - Sistem Penjadwalan'])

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
        <a class="nav-link" href="{{ route('admin.penugasan.index') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link active" href="{{ route('admin.ketersediaan.index') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>{{ $mode === 'create' ? 'Tambah Ketersediaan Hari' : 'Edit Ketersediaan Hari' }}</h1>
                <p>Tentukan satu hari yang dapat digunakan oleh pengajar untuk mengajar.</p>
            </div>
        </div>

        <section class="panel form-panel">
            @if ($errors->any())
                <div class="notice notice-error">
                    <strong>Data belum dapat disimpan.</strong>
                    <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ $mode === 'create' ? route('admin.ketersediaan.store') : route('admin.ketersediaan.update', $ketersediaanHari) }}">
                @csrf
                @if ($mode === 'edit') @method('PUT') @endif

                <div class="form-group">
                    <label for="pengajar_id">Nama Pengajar <span class="required">*</span></label>
                    <select class="form-control" id="pengajar_id" name="pengajar_id" required>
                        <option value="">-- Pilih Pengajar --</option>
                        @foreach ($pengajars as $pengajar)
                            <option value="{{ $pengajar->id }}" {{ (string) old('pengajar_id', $ketersediaanHari->pengajar_id) === (string) $pengajar->id ? 'selected' : '' }}>
                                {{ $pengajar->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('pengajar_id')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label for="hari">Hari Tersedia <span class="required">*</span></label>
                    <select class="form-control" id="hari" name="hari" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach (['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari', $ketersediaanHari->hari) === $hari ? 'selected' : '' }}>{{ ucfirst($hari) }}</option>
                        @endforeach
                    </select>
                    @error('hari')<small class="field-error">{{ $message }}</small>@enderror
                </div>

                <div class="form-actions">
                    <a class="btn btn-light" href="{{ route('admin.ketersediaan.index') }}">Batal</a>
                    <button class="btn btn-primary" type="submit">{{ $mode === 'create' ? 'Simpan' : 'Perbarui' }}</button>
                </div>
            </form>
        </section>
    </main>
</div>

<style>
.notice{padding:12px 15px;border-radius:8px;margin-bottom:18px;font-size:14px}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.notice ul{margin:7px 0 0 20px}.form-panel{max-width:720px}.form-group{margin-bottom:20px}.form-group label{display:block;font-weight:700;font-size:14px;margin-bottom:8px;color:#344333}.required{color:#d33}.form-control{width:100%;padding:11px 12px;border:1px solid #ccd8c8;border-radius:7px;background:#fff;font-size:14px;box-sizing:border-box}.form-control:focus{outline:2px solid #cce4c8;border-color:#559c5a}.field-error{display:block;color:#b42318;margin-top:6px}.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:28px}.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:8px;padding:11px 18px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-primary{background:#398c43;color:#fff}.btn-primary:hover{background:#2e7537}.btn-light{background:#f2f6ef;color:#41533e}
</style>
@endsection
