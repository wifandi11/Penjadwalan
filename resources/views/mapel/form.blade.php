@extends('layouts.app', ['title' => ($mode === 'edit' ? 'Edit Mapel' : 'Tambah Mapel') . ' - Sistem Penjadwalan'])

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
        <a class="nav-link active" href="{{ route('admin.mapel.index', ['jenjang' => $jenjang]) }}"><span class="nav-icon">▤</span>Data Mapel</a>
        <a class="nav-link" href="{{ route('admin.module', 'penugasan') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>{{ $mode === 'edit' ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h1>
                <p>{{ $mode === 'edit' ? 'Perbarui data mata pelajaran pada kelas terpilih.' : 'Tambahkan mata pelajaran ke dalam kurikulum kelas.' }}</p>
            </div>
        </div>

        <section class="panel form-panel">
            @if ($errors->any())<div class="notice notice-error">Periksa kembali isian formulir. Ada data yang belum sesuai.</div>@endif
            <form method="POST" action="{{ $mode === 'edit' ? route('admin.mapel.update', $kurikulum) : route('admin.mapel.store') }}">
                @csrf
                @if ($mode === 'edit') @method('PUT') @endif
                <input type="hidden" name="jenjang" value="{{ $jenjang }}">

                <div class="form-group">
                    <label for="kelas_id">Kelas <span class="required">*</span></label>
                    @if ($mode === 'edit')
                        <div class="readonly-value">{{ $kurikulum->kelas->nama_kelas }}</div>
                    @else
                        <select class="form-control" id="kelas_id" name="kelas_id" required>
                            <option value="">-- Pilih Kelas {{ ucfirst($jenjang) }} --</option>
                            @foreach ($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ (string) old('kelas_id', $selectedKelasId) === (string) $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas_id')<span class="field-error">{{ $message }}</span>@enderror
                    @endif
                    <small class="help-text">Daftar kelas dibatasi pada jenjang {{ ucfirst($jenjang) }}.</small>
                </div>

                <div class="form-group">
                    <label for="nama_mapel">Nama Mata Pelajaran <span class="required">*</span></label>
                    <input class="form-control" id="nama_mapel" name="nama_mapel" type="text" value="{{ old('nama_mapel', $mapelName) }}" placeholder="Contoh: Fiqih, Tajwid, Tilawati" maxlength="255" required autofocus>
                    @error('nama_mapel')<span class="field-error">{{ $message }}</span>@enderror
                    <small class="help-text">Jika nama mapel sudah tersedia, sistem menggunakan data mapel tersebut. Jika belum, sistem membuat master mapel baru.</small>
                </div>

                <div class="form-group">
                    <label for="frekuensi_mingguan">Frekuensi per Minggu <span class="required">*</span></label>
                    <input class="form-control" id="frekuensi_mingguan" name="frekuensi_mingguan" type="number" min="1" max="6" value="{{ old('frekuensi_mingguan', $kurikulum->frekuensi_mingguan ?: 1) }}" required>
                    @error('frekuensi_mingguan')<span class="field-error">{{ $message }}</span>@enderror
                    <small class="help-text">Masukkan jumlah pertemuan mapel dalam satu minggu. Tilawati pada kelas Ula 1, 2, dan 3 mengikuti ketentuan penelitian sebanyak 2 kali per minggu.</small>
                </div>

                <div class="form-actions">
                    @if ($mode === 'edit')
                        <a class="btn btn-cancel" href="{{ route('admin.mapel.kelas', $kurikulum->kelas) }}">Batal</a>
                    @else
                        <a class="btn btn-cancel" href="{{ route('admin.mapel.index', ['jenjang' => $jenjang]) }}">Batal</a>
                    @endif
                    <button class="btn btn-save" type="submit">{{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Data' }}</button>
                </div>
            </form>
        </section>
    </main>
</div>

<style>
.form-panel{max-width:760px}.form-group{margin-bottom:22px}.form-group label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}.required{color:#c62828}.form-control{width:100%;border:1px solid #cfdacb;border-radius:8px;padding:12px 13px;font-size:14px;background:#fff}.form-control:focus{border-color:#4f9848;outline:none;box-shadow:0 0 0 3px rgba(79,152,72,.12)}.readonly-value{display:inline-block;background:#edf5e9;color:#347b3c;border-radius:8px;padding:10px 15px;font-size:14px;font-weight:700}.field-error{display:block;color:#b42318;font-size:12px;margin-top:6px}.help-text{display:block;color:#687568;font-size:12px;margin-top:7px;line-height:1.5}.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:28px}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:11px 17px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-cancel{background:#f0f3ee;color:#41533e}.btn-save{background:#398c43;color:#fff}.btn-save:hover{background:#2e7537}.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}
</style>
@endsection
