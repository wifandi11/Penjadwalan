
@extends('layouts.app', ['title' => ($mode === 'edit' ? 'Edit Kelas' : 'Tambah Kelas') . ' - Sistem Penjadwalan'])

@section('body')
<header class="topbar">
    <div class="brand"><div class="brand-mark">DM</div><span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user"><span>{{ auth()->user()->name }} · Admin</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form></div>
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
                <h1>{{ $mode === 'edit' ? 'Edit Kelas' : 'Tambah Kelas' }}</h1>
                <p>
                    {{ $mode === 'edit'
                        ? 'Perbarui nama dan kapasitas kelas yang dipilih.'
                        : 'Tambahkan kelas pada jenjang ' . ucfirst($jenjang) . '.' }}
                </p>
            </div>
        </div>

        <section class="panel form-panel">
            @if ($errors->any())
                <div class="notice notice-error">
                    Periksa kembali isian formulir. Ada data yang belum sesuai.
                </div>
            @endif

            <form method="POST" action="{{ $mode === 'edit' ? route('admin.kelas.update', $kelas) : route('admin.kelas.store') }}">
                @csrf

                @if ($mode === 'edit')
                    @method('PUT')
                @endif

                @if ($mode === 'create')
                    <input type="hidden" name="jenjang" value="{{ $jenjang }}">
                @endif

                <div class="form-group">
                    <label>Jenjang</label>
                    <div class="readonly-jenjang">{{ ucfirst($jenjang) }}</div>
                    <small class="help-text">
                        Jenjang mengikuti tab yang dipilih pada halaman Data Kelas.
                    </small>
                </div>

                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas <span class="required">*</span></label>

                    <input
                        class="form-control"
                        id="nama_kelas"
                        name="nama_kelas"
                        type="text"
                        value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                        placeholder="Contoh: {{ $jenjang === 'ula' ? 'Ula 1' : 'Wustho 1A' }}"
                        maxlength="255"
                        required
                        autofocus
                    >

                    @error('nama_kelas')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kapasitas">
                        Kapasitas Kelas (Jumlah Maksimal Santri)
                        <span class="required">*</span>
                    </label>

                    <input
                        class="form-control"
                        id="kapasitas"
                        name="kapasitas"
                        type="number"
                        min="1"
                        step="1"
                        value="{{ old('kapasitas', $kelas->kapasitas) }}"
                        placeholder="Contoh: 30"
                        required
                    >

                    <small class="help-text">
                        Masukkan jumlah maksimal santri yang dapat ditampung dalam kelas.
                    </small>

                    @error('kapasitas')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <a class="btn btn-cancel" href="{{ route('admin.kelas.index', ['jenjang' => $jenjang]) }}">
                        Batal
                    </a>

                    <button class="btn btn-save" type="submit">
                        {{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Data' }}
                    </button>
                </div>
            </form>
        </section>
    </main>
</div>

<style>
.form-panel{max-width:760px}
.form-group{margin-bottom:22px}
.form-group label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}
.required{color:#c62828}
.form-control{width:100%;border:1px solid #cfdacb;border-radius:8px;padding:12px 13px;font-size:14px}
.form-control:focus{border-color:#4f9848;outline:none;box-shadow:0 0 0 3px rgba(79,152,72,.12)}
.readonly-jenjang{display:inline-block;background:#edf5e9;color:#347b3c;border-radius:8px;padding:10px 15px;font-size:14px;font-weight:700}
.field-error{display:block;color:#b42318;font-size:12px;margin-top:6px}
.help-text{display:block;color:#687568;font-size:12px;margin-top:7px}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:28px}
.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:11px 17px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}
.btn-cancel{background:#f0f3ee;color:#41533e}
.btn-save{background:#398c43;color:#fff}
.btn-save:hover{background:#2e7537}
.notice{padding:12px 15px;border-radius:8px;margin-bottom:17px;font-size:14px}
.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}
</style>
@endsection
