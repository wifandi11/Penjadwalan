@extends('layouts.app', ['title' => ($mode === 'edit' ? 'Edit Penugasan' : 'Tambah Penugasan') . ' - Sistem Penjadwalan'])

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
        <a class="nav-link active" href="{{ route('admin.penugasan.index', ['jenjang' => $jenjang]) }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('admin.module', 'ketersediaan-hari') }}"><span class="nav-icon">▣</span>Data Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.module', 'slot-waktu') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator"><div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.module', 'generate-jadwal') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.module', 'hasil-jadwal') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div>
                <h1>{{ $mode === 'edit' ? 'Edit Penugasan' : 'Tambah Penugasan' }}</h1>
                <p>{{ $mode === 'edit' ? 'Perbarui hubungan pengajar, mata pelajaran, dan kelas.' : 'Tentukan pengajar yang mengampu mata pelajaran pada kelas tertentu.' }}</p>
            </div>
        </div>

        <section class="panel form-panel">
            <form method="POST" action="{{ $mode === 'edit' ? route('admin.penugasan.update', $penugasan) : route('admin.penugasan.store') }}">
                @csrf
                @if ($mode === 'edit') @method('PUT') @endif

                <div class="form-group">
                    <label for="jenjang">Jenjang <span class="required">*</span></label>
                    <select class="form-control" id="jenjang" name="jenjang" {{ $mode === 'edit' ? 'disabled' : '' }} required>
                        <option value="ula" {{ old('jenjang', $jenjang) === 'ula' ? 'selected' : '' }}>Ula</option>
                        <option value="wustho" {{ old('jenjang', $jenjang) === 'wustho' ? 'selected' : '' }}>Wustho</option>
                    </select>
                    @if ($mode === 'edit')<input type="hidden" name="jenjang" value="{{ $jenjang }}">@endif
                    @error('jenjang')<span class="field-error">{{ $message }}</span>@enderror
                    <small class="help-text">Jenjang ditentukan berdasarkan kelas agar data Ula dan Wustho tetap terpisah.</small>
                </div>

                <div class="form-group">
                    <label for="pengajar_id">Nama Pengajar <span class="required">*</span></label>
                    <select class="form-control" id="pengajar_id" name="pengajar_id" required>
                        <option value="">-- Pilih Pengajar --</option>
                        @foreach ($pengajars as $pengajar)
                            <option value="{{ $pengajar->id }}" {{ (string) old('pengajar_id', $penugasan->pengajar_id) === (string) $pengajar->id ? 'selected' : '' }}>{{ $pengajar->nama }}</option>
                        @endforeach
                    </select>
                    @error('pengajar_id')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="kelas_id">Kelas <span class="required">*</span></label>
                    <select class="form-control" id="kelas_id" name="kelas_id" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ (string) old('kelas_id', $selectedKelasId) === (string) $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                        @endforeach
                    </select>
                    @error('kelas_id')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="mapel_id">Mata Pelajaran <span class="required">*</span></label>
                    <select class="form-control" id="mapel_id" name="mapel_id" required>
                        <option value="">-- Pilih kelas terlebih dahulu --</option>
                    </select>
                    @error('mapel_id')<span class="field-error">{{ $message }}</span>@enderror
                    <small class="help-text">Daftar mata pelajaran hanya menampilkan mapel yang sudah dimasukkan ke kurikulum kelas melalui menu Data Mapel.</small>
                </div>

                <div class="form-actions">
                    <a class="btn btn-cancel" href="{{ route('admin.penugasan.index', ['jenjang' => $jenjang]) }}">Batal</a>
                    <button class="btn btn-save" type="submit">{{ $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Penugasan' }}</button>
                </div>
            </form>
        </section>
    </main>
</div>

<script>
const kurikulumByKelas = @json($kelasList->mapWithKeys(function ($kelas) {
    return [$kelas->id => $kelas->kurikulum->map(function ($item) {
        return ['id' => $item->mapel_id, 'nama' => $item->mataPelajaran->nama_mapel ?? 'Mapel tidak ditemukan'];
    })->values()];
}));

const kelasSelect = document.getElementById('kelas_id');
const mapelSelect = document.getElementById('mapel_id');
const selectedMapelId = @json(old('mapel_id', $selectedMapelId));

function updateMapelOptions(preferredMapelId = null) {
    const kelasId = kelasSelect.value;
    const daftarMapel = kurikulumByKelas[kelasId] || [];

    mapelSelect.innerHTML = '';
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = daftarMapel.length ? '-- Pilih Mata Pelajaran --' : '-- Belum ada mapel pada kurikulum kelas ini --';
    mapelSelect.appendChild(placeholder);

    daftarMapel.forEach((mapel) => {
        const option = document.createElement('option');
        option.value = mapel.id;
        option.textContent = mapel.nama;
        if (String(preferredMapelId ?? '') === String(mapel.id)) option.selected = true;
        mapelSelect.appendChild(option);
    });
}

kelasSelect.addEventListener('change', () => updateMapelOptions(null));
updateMapelOptions(selectedMapelId);
</script>

<style>
.form-panel{max-width:820px}.form-group{margin-bottom:21px}.form-group label{display:block;margin-bottom:8px;font-size:14px;font-weight:700}.required{color:#c62828}.form-control{width:100%;border:1px solid #cfdacb;border-radius:8px;padding:12px 13px;font-size:14px;background:#fff}.form-control:focus{border-color:#4f9848;outline:none;box-shadow:0 0 0 3px rgba(79,152,72,.12)}.field-error{display:block;color:#b42318;font-size:12px;margin-top:6px}.help-text{display:block;color:#687568;font-size:12px;margin-top:7px;line-height:1.5}.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:28px}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:11px 17px;font-size:14px;font-weight:700;cursor:pointer;text-decoration:none}.btn-cancel{background:#f0f3ee;color:#41533e}.btn-save{background:#398c43;color:#fff}.btn-save:hover{background:#2e7537}
</style>
@endsection
