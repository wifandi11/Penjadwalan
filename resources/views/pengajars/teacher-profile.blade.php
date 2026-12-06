
@extends('layouts.app', ['title' => 'Data Pengajar Saya - Sistem Penjadwalan'])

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
        <span>{{ auth()->user()->name }} · Pengajar</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar</button>
        </form>
    </div>
</header>

<div class="app-shell">

    <aside class="sidebar">
        <div class="sidebar-label">Menu Utama</div>

        <a class="nav-link" href="{{ route('pengajar.dashboard') }}">
            <span class="nav-icon">⌂</span>Dashboard
        </a>

        <a class="nav-link active" href="{{ route('pengajar.data-pengajar.index') }}">
            <span class="nav-icon">♙</span>Data Pengajar
        </a>

        <a class="nav-link" href="{{ route('pengajar.penugasan.index') }}">
            <span class="nav-icon">☷</span>Data Penugasan
        </a>

        <a class="nav-link" href="{{ route('pengajar.ketersediaan.index') }}">
            <span class="nav-icon">▣</span>Ketersediaan Hari
        </a>

        <hr class="nav-separator">

        <div class="sidebar-label">Penjadwalan</div>

        <a class="nav-link" href="{{ route('pengajar.hasil-jadwal.index') }}">
            <span class="nav-icon">▧</span>Hasil Jadwal
        </a>
    </aside>

    <main class="main">

        <div class="page-heading">
            <div>
                <h1>Data Pengajar Saya</h1>
                <p>Informasi identitas pengajar yang sedang login.</p>
            </div>
        </div>

        <section class="panel profile-panel">

            <div class="profile-heading">
                <div class="profile-icon">♙</div>
                <div>
                    <h2>{{ $pengajar->nama }}</h2>
                    <p>Profil Pengajar</p>
                </div>
            </div>

            <div class="profile-details">

                <div class="profile-item">
                    <span>Nama Pengajar</span>
                    <strong>{{ $pengajar->nama }}</strong>
                </div>

                <div class="profile-item">
                    <span>Alamat</span>
                    <strong>{{ $pengajar->alamat ?: '-' }}</strong>
                </div>

                <div class="profile-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $pengajar->no_tlp ?: '-' }}</strong>
                </div>

                <div class="profile-item">
                    <span>Email Akun</span>
                    <strong>{{ auth()->user()->email }}</strong>
                </div>

            </div>

            <div class="profile-note">
                Data identitas pengajar dikelola oleh Admin.
                Hubungi Admin apabila terdapat informasi yang perlu diperbarui.
            </div>

        </section>

    </main>
</div>

<style>
.profile-panel {
    max-width: 850px;
}

.profile-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-bottom: 22px;
    border-bottom: 1px solid #e5ece1;
    margin-bottom: 20px;
}

.profile-icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: #edf5e9;
    color: #347b3c;
    display: grid;
    place-items: center;
    font-size: 27px;
}

.profile-heading h2 {
    margin: 0;
    color: #294b2d;
    font-size: 19px;
}

.profile-heading p {
    margin: 5px 0 0;
    color: #71806f;
    font-size: 13px;
}

.profile-details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.profile-item {
    padding: 17px;
    border: 1px solid #e5ece1;
    border-radius: 9px;
    background: #fbfdf9;
}

.profile-item span {
    display: block;
    color: #71806f;
    font-size: 12px;
    margin-bottom: 8px;
}

.profile-item strong {
    color: #294b2d;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.profile-note {
    margin-top: 22px;
    padding: 14px;
    background: #f4f8f1;
    border: 1px solid #dce9d7;
    border-radius: 8px;
    color: #52664e;
    font-size: 13px;
    line-height: 1.6;
}

@media(max-width:650px) {
    .profile-details {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection
