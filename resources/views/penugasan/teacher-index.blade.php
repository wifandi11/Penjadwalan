@extends('layouts.app', ['title' => 'Penugasan Saya - Sistem Penjadwalan'])
@section('body')
<header class="topbar">
    <div class="brand">
        <img
            class="brand-logo"
            src="{{ asset('images/logo-darul-mustofa.png') }}"
            alt="Logo Yayasan Darul Mustofa"
        >
        <span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user"><span>{{ auth()->user()->name }} · Pengajar</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form></div>
</header>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Pengajar</div>
        <a class="nav-link" href="{{ route('pengajar.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="{{ route('pengajar.data-pengajar.index') }}"><span class="nav-icon">♙</span>Data Pengajar</a>
        <a class="nav-link" href="{{ route('pengajar.penugasan.index') }}"><span class="nav-icon">☷</span>Data Penugasan</a>
        <a class="nav-link" href="{{ route('pengajar.ketersediaan.index') }}"><span class="nav-icon">▣</span>Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('pengajar.hasil-jadwal.index') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main">
        <div class="page-heading">
            <div><h1>Penugasan Saya</h1><p>Daftar kelas dan mata pelajaran yang Anda ajukan sebagai pengajar.</p></div>
        </div>
        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif
        <section class="panel">
            <div class="panel-head"><h2>{{ $pengajar->nama }} · {{ $penugasans->total() }} penugasan</h2><a class="btn btn-primary" href="{{ route('pengajar.penugasan.create') }}">+ Tambah Penugasan</a></div>
            @if ($penugasans->isEmpty())
                <div class="empty-state"><strong>Belum ada penugasan.</strong>Pilih tombol Tambah Penugasan untuk memasukkan kelas dan mata pelajaran yang Anda ampu.</div>
            @else
                <div class="table-scroll"><table class="data-table"><thead><tr><th>No.</th><th>Jenjang</th><th>Kelas</th><th>Mata Pelajaran</th><th>Aksi</th></tr></thead><tbody>
                    @foreach ($penugasans as $index => $item)
                        <tr><td>{{ $penugasans->firstItem() + $index }}</td><td>{{ ucfirst($item->kelas?->jenjang ?? '-') }}</td><td>{{ $item->kelas?->nama_kelas ?? '-' }}</td><td>{{ $item->mataPelajaran?->nama_mapel ?? '-' }}</td><td><div class="actions"><a class="btn btn-edit" href="{{ route('pengajar.penugasan.edit', $item) }}">Edit</a><form method="POST" action="{{ route('pengajar.penugasan.destroy', $item) }}" onsubmit="return confirm('Hapus penugasan ini?')">@csrf @method('DELETE')<button class="btn btn-delete" type="submit">Hapus</button></form></div></td></tr>
                    @endforeach
                </tbody></table></div>
                <div class="pagination-wrap">{{ $penugasans->links() }}</div>
            @endif
        </section>
    </main>
</div>

<style>
.page-heading{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px}.page-heading h1{margin:0 0 6px;font-size:25px}.page-heading p{margin:0;color:var(--muted,#687568);font-size:14px}.panel{background:#fff;border:1px solid #e2e9df;border-radius:12px;padding:20px;box-shadow:0 4px 16px rgba(30,60,30,.04)}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:16px}.panel-head h2{margin:0;font-size:18px}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:8px;padding:10px 15px;font-size:13px;font-weight:700;cursor:pointer;text-decoration:none}.btn-primary{background:#398c43;color:#fff}.btn-light{background:#f0f3ee;color:#40513c}.btn-edit{background:#347ff0;color:#fff}.btn-delete{background:#e53935;color:#fff}.notice{padding:12px 14px;border-radius:8px;margin:0 0 15px;font-size:13px}.notice-success{background:#edf8e9;border:1px solid #cde8c5;color:#306a2f}.notice-error{background:#fff0ef;border:1px solid #f0c6c2;color:#a3342d}.table-scroll{overflow-x:auto}.data-table{width:100%;border-collapse:collapse;min-width:620px}.data-table th,.data-table td{padding:13px 12px;text-align:left;border-bottom:1px solid #e8eee5;font-size:13px}.data-table th{background:#f6f9f4;color:#4b5e47;font-weight:700}.actions{display:flex;align-items:center;gap:7px}.actions form{margin:0}.empty-state{text-align:center;padding:34px 14px;color:#687568}.empty-state strong{display:block;color:#344333;margin-bottom:7px}.pagination-wrap{padding-top:18px}.pagination-wrap nav{display:flex;justify-content:flex-end}.pagination-wrap svg{width:18px;height:18px}.pagination-wrap a,.pagination-wrap span{padding:7px 11px;border:1px solid #d8e2d3;border-radius:6px;margin-left:4px;font-size:13px}.form-panel{max-width:760px}.form-group{margin-bottom:20px}.form-group label{display:block;margin-bottom:8px;font-size:14px;font-weight:700;color:#344333}.form-control{width:100%;border:1px solid #cfdacb;border-radius:8px;padding:12px 13px;font-size:14px;background:#fff;box-sizing:border-box}.form-control:focus{border-color:#4f9848;outline:none;box-shadow:0 0 0 3px rgba(79,152,72,.12)}.field-error{display:block;color:#b42318;font-size:12px;margin-top:6px}.help-text{display:block;color:#687568;font-size:12px;margin-top:7px;line-height:1.5}.required{color:#c62828}.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:26px}.schedule-meta{color:#687568;font-size:13px;margin:0 0 14px}.schedule-status{display:inline-block;padding:4px 8px;border-radius:12px;background:#edf8e9;color:#306a2f;font-size:11px;font-weight:700}
@media(max-width:760px){.page-heading,.panel-head{align-items:flex-start;flex-direction:column}.panel{padding:14px}}
</style>

@endsection
