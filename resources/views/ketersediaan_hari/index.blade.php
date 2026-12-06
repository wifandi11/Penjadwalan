@extends('layouts.app', ['title' => 'Ketersediaan Hari - Sistem Penjadwalan Pengajar'])

@section('body')
<header class="topbar">
    <div class="brand">
        <img
            class="brand-logo"
            src="{{ asset('images/logo-darul-mustofa.png') }}"
            alt="Logo Yayasan Darul Mustofa"
        >
        <span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user">
        <span>{{ auth()->user()->name }} · Admin</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form>
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="{{ route('admin.pengajar.index') }}"><span class="nav-icon">♙</span>Data Pengajar</a>
        <a class="nav-link" href="{{ route('admin.kelas.index') }}"><span class="nav-icon">▦</span>Data Kelas</a>
        <a class="nav-link" href="{{ route('admin.mapel.index') }}"><span class="nav-icon">▤</span>Data Mapel</a>
        <a class="nav-link" href="{{ route('admin.penugasan.index') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link active" href="{{ route('admin.ketersediaan.index') }}"><span class="nav-icon">▣</span>Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('admin.slot-waktu.index') }}"><span class="nav-icon">◷</span>Slot Waktu</a>
        <hr class="nav-separator">
        <div class="sidebar-label">Penjadwalan</div>
        <a class="nav-link" href="{{ route('admin.generate-jadwal.index') }}"><span class="nav-icon">⚙</span>Generate Jadwal</a>
        <a class="nav-link" href="{{ route('admin.hasil-jadwal.index') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main availability-page">
        <div class="page-heading">
            <div>
                <h1>Ketersediaan Hari Pengajar</h1>
                <p>Centang hari ketika masing-masing pengajar dapat mengajar. Klik Simpan pada baris pengajar setelah melakukan perubahan.</p>
            </div>
        </div>

        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="notice notice-error">{{ $errors->first() }}</div>@endif

        <section class="panel availability-panel">
            <div class="availability-toolbar">
                <div>
                    <h2>Daftar Pengajar</h2>
                    <p>{{ $pengajars->total() }} pengajar · pilih hari Senin sampai Sabtu</p>
                </div>
                <form method="GET" action="{{ route('admin.ketersediaan.index') }}" class="availability-search">
                    <input type="search" name="q" value="{{ $kataKunci }}" placeholder="Cari nama pengajar..." aria-label="Cari nama pengajar">
                    <button class="btn btn-primary" type="submit">Cari</button>
                    @if ($kataKunci !== '')<a class="btn btn-secondary" href="{{ route('admin.ketersediaan.index') }}">Reset</a>@endif
                </form>
            </div>

            <div class="availability-legend">
                <span class="legend-dot"></span> Dicentang = tersedia mengajar
                <span class="legend-note">Perubahan disimpan per pengajar</span>
            </div>

            <div class="availability-table-wrap">
                <table class="availability-table">
                    <thead>
                        <tr>
                            <th class="col-no">No.</th>
                            <th class="col-teacher">Nama Pengajar</th>
                            @foreach ($hariList as $hari)
                                <th>{{ ucfirst($hari) }}</th>
                            @endforeach
                            <th class="col-save">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajars as $index => $pengajar)
                            @php
                                $selectedDays = $hariTerpilih->get($pengajar->id, []);
                                $formId = 'availability-form-' . $pengajar->id;
                            @endphp
                            <tr>
                                <td class="col-no">{{ $pengajars->firstItem() + $index }}</td>
                                <td class="teacher-name">
                                    <strong>{{ $pengajar->nama }}</strong>
                                    <small>{{ count($selectedDays) }} dari 6 hari dipilih</small>
                                </td>
                                @foreach ($hariList as $hari)
                                    <td class="day-choice">
                                        <label class="day-check" title="{{ $pengajar->nama }} tersedia hari {{ ucfirst($hari) }}">
                                            <input type="checkbox" name="hari[]" value="{{ $hari }}" form="{{ $formId }}" @checked(in_array($hari, $selectedDays, true))>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                @endforeach
                                <td class="col-save">
                                    <form id="{{ $formId }}" method="POST" action="{{ route('admin.ketersediaan.matrix.update', ['pengajar' => $pengajar->id, 'page' => $pengajars->currentPage(), 'q' => $kataKunci]) }}">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-primary btn-save-availability" type="submit">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9"><div class="empty-state"><strong>Pengajar tidak ditemukan.</strong>Coba ubah kata kunci pencarian.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pengajars->hasPages())
                <div class="pagination-wrap">{{ $pengajars->links() }}</div>
            @endif
        </section>
    </main>
</div>

<style>
.availability-page{min-width:0}.availability-panel{padding:22px}.availability-toolbar{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:15px}.availability-toolbar h2{margin:0;color:#26362a;font-size:18px}.availability-toolbar p{margin:5px 0 0;color:var(--muted);font-size:13px}.availability-search{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.availability-search input{width:min(270px,60vw);min-height:40px;padding:9px 12px;border:1px solid var(--line-strong);border-radius:9px}.availability-legend{display:flex;align-items:center;gap:8px;margin:12px 0 15px;color:var(--muted);font-size:12px}.legend-dot{width:9px;height:9px;border-radius:50%;background:var(--green);display:inline-block}.legend-note{margin-left:auto}.availability-table-wrap{width:100%;overflow-x:auto;border:1px solid var(--line);border-radius:12px}.availability-table{width:100%;min-width:850px;border-collapse:separate;border-spacing:0;background:#fff}.availability-table th,.availability-table td{padding:13px 12px;border-bottom:1px solid #edf1eb;text-align:center;font-size:13px;vertical-align:middle}.availability-table thead th{background:#f1f7ef;color:#405644;font-size:12px;font-weight:800;white-space:nowrap}.availability-table tbody tr:last-child td{border-bottom:0}.availability-table tbody tr:hover{background:#fbfdfb}.availability-table .col-no{width:55px;color:var(--muted)}.availability-table .col-teacher{text-align:left;min-width:205px}.availability-table .col-save{width:105px}.teacher-name{text-align:left!important}.teacher-name strong{display:block;color:#26362a;font-size:13px}.teacher-name small{display:block;margin-top:3px;color:var(--muted);font-size:11px}.day-choice{width:88px}.day-check{display:inline-flex;align-items:center;justify-content:center;min-width:34px;min-height:34px;cursor:pointer}.day-check input{position:absolute;width:1px;height:1px;opacity:0}.checkmark{position:relative;display:inline-flex;width:23px;height:23px;align-items:center;justify-content:center;border:1.5px solid #cbd8c8;border-radius:6px;background:#fff;transition:all .15s ease}.day-check:hover .checkmark{border-color:#71a979;background:#f3f9f1}.day-check input:checked+.checkmark{background:#39864a;border-color:#39864a;box-shadow:0 2px 5px rgba(57,134,74,.18)}.day-check input:checked+.checkmark:after{content:"";width:6px;height:11px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg);margin-top:-3px}.day-check input:focus-visible+.checkmark{outline:3px solid rgba(57,134,74,.2);outline-offset:2px}.btn-save-availability{min-height:33px;padding:7px 12px;font-size:11px}.availability-page .pagination-wrap{margin-top:17px}@media(max-width:760px){.availability-panel{padding:14px}.availability-toolbar{align-items:stretch}.availability-search{width:100%}.availability-search input{flex:1;width:auto}.legend-note{display:none}}
</style>
@endsection
