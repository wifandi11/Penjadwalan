@extends('layouts.app', ['title' => $moduleTitle . ' - Sistem Penjadwalan Pengajar'])

@section('body')
<header class="topbar">
    <div class="brand"><div class="brand-mark">DM</div><span>Sistem Penjadwalan Pengajar</span></div>
    <div class="top-user"><span>{{ auth()->user()->name }} · Admin</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form></div>
</header>
<div class="app-shell">
    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
        <a class="nav-link" href="{{ route('admin.module', 'pengajar') }}"><span class="nav-icon">♙</span>Data Pengajar</a>
        <a class="nav-link" href="{{ route('admin.module', 'kelas') }}"><span class="nav-icon">▦</span>Data Kelas</a>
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
        <div class="page-heading"><div><h1>{{ $moduleTitle }}</h1><p>Modul ini akan dibangun mengikuti tahapan implementasi sistem.</p></div></div>
        <section class="panel coming-card">
            <div class="coming-icon">⌁</div>
            <h2 style="margin:0 0 8px;">{{ $moduleTitle }} belum diaktifkan</h2>
            <p style="color:var(--muted);line-height:1.7;margin:0;">Halaman ini merupakan tempat sementara agar navigasi dashboard dapat digunakan. Fitur dan pengelolaan datanya akan dibuat pada tahap pengembangan berikutnya sesuai rancangan proposal.</p>
            <a class="back-link" href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
        </section>
    </main>
</div>
@endsection
