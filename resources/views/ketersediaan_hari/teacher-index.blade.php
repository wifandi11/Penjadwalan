@extends('layouts.app', ['title' => 'Ketersediaan Hari Saya - Sistem Penjadwalan Pengajar'])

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
        <a class="nav-link active" href="{{ route('pengajar.ketersediaan.index') }}"><span class="nav-icon">▣</span>Ketersediaan Hari</a>
        <a class="nav-link" href="{{ route('pengajar.hasil-jadwal.index') }}"><span class="nav-icon">▧</span>Hasil Jadwal</a>
    </aside>

    <main class="main availability-page">
        <div class="page-heading">
            <div><h1>Ketersediaan Hari Saya</h1><p>Centang hari ketika Anda bisa mengajar, lalu simpan perubahan.</p></div>
        </div>
        @if (session('success'))<div class="notice notice-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="notice notice-error">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="notice notice-error">{{ $errors->first() }}</div>@endif

        <section class="panel availability-panel">
            <div class="availability-toolbar">
                <div><h2>{{ $pengajar->nama }}</h2><p>Pilih hari yang tersedia untuk Anda mengajar.</p></div>
                <span class="availability-count">{{ count($hariTerpilih) }} dari 6 hari dipilih</span>
            </div>

            <form method="POST" action="{{ route('pengajar.ketersediaan.matrix.update') }}">
                @csrf
                @method('PUT')
                <div class="availability-table-wrap">
                    <table class="availability-table teacher-availability-table">
                        <thead>
                            <tr>
                                <th class="col-teacher">Nama Pengajar</th>
                                @foreach ($hariList as $hari)
                                    <th>{{ ucfirst($hari) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="teacher-name"><strong>{{ $pengajar->nama }}</strong><small>Akun Anda</small></td>
                                @foreach ($hariList as $hari)
                                    <td class="day-choice">
                                        <label class="day-check" title="Tersedia hari {{ ucfirst($hari) }}">
                                            <input type="checkbox" name="hari[]" value="{{ $hari }}" @checked(in_array($hari, $hariTerpilih, true))>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="availability-form-footer">
                    <p>Hari yang dicentang akan digunakan saat Admin menjalankan Generate Jadwal.</p>
                    <button class="btn btn-primary" type="submit">Simpan Ketersediaan</button>
                </div>
            </form>
        </section>
    </main>
</div>

<style>
.availability-page{min-width:0}.availability-panel{padding:22px}.availability-toolbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:20px}.availability-toolbar h2{margin:0;color:#26362a;font-size:19px}.availability-toolbar p{margin:6px 0 0;color:var(--muted);font-size:13px}.availability-count{padding:7px 12px;border-radius:999px;background:#edf7eb;color:#347b3c;font-size:12px;font-weight:750}.availability-table-wrap{width:100%;overflow-x:auto;border:1px solid var(--line);border-radius:12px}.availability-table{width:100%;min-width:720px;border-collapse:separate;border-spacing:0;background:#fff}.availability-table th,.availability-table td{padding:14px 12px;border-bottom:1px solid #edf1eb;text-align:center;font-size:13px;vertical-align:middle}.availability-table thead th{background:#f1f7ef;color:#405644;font-size:12px;font-weight:800;white-space:nowrap}.availability-table tbody tr:last-child td{border-bottom:0}.availability-table .col-teacher{min-width:190px;text-align:left}.teacher-name{text-align:left!important}.teacher-name strong{display:block;color:#26362a;font-size:13px}.teacher-name small{display:block;margin-top:3px;color:var(--muted);font-size:11px}.day-choice{width:88px}.day-check{display:inline-flex;align-items:center;justify-content:center;min-width:36px;min-height:36px;cursor:pointer}.day-check input{position:absolute;width:1px;height:1px;opacity:0}.checkmark{position:relative;display:inline-flex;width:23px;height:23px;align-items:center;justify-content:center;border:1.5px solid #cbd8c8;border-radius:6px;background:#fff;transition:all .15s ease}.day-check:hover .checkmark{border-color:#71a979;background:#f3f9f1}.day-check input:checked+.checkmark{background:#39864a;border-color:#39864a;box-shadow:0 2px 5px rgba(57,134,74,.18)}.day-check input:checked+.checkmark:after{content:"";width:6px;height:11px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg);margin-top:-3px}.day-check input:focus-visible+.checkmark{outline:3px solid rgba(57,134,74,.2);outline-offset:2px}.availability-form-footer{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:18px;padding-top:17px;border-top:1px solid var(--line)}.availability-form-footer p{margin:0;color:var(--muted);font-size:12px;line-height:1.5}.availability-form-footer .btn{white-space:nowrap}@media(max-width:760px){.availability-panel{padding:14px}.availability-toolbar{align-items:flex-start}.availability-form-footer{align-items:stretch;flex-direction:column}.availability-form-footer .btn{width:100%}}
</style>
@endsection
