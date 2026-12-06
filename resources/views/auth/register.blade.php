
@extends('layouts.app', ['title' => 'Daftar Akun Pengajar - Sistem Penjadwalan'])

@section('body')
<div class="login-page">
    <div class="login-card">

        <div class="login-brand">
            <img
                class="brand-logo"
                src="{{ asset('images/logo-darul-mustofa.png') }}"
                alt="Logo Yayasan Darul Mustofa"
            >
        </div>

        <h1>DARUL MUSTOFA</h1>

        <p class="login-subtitle">
            Pendaftaran Akun Pengajar<br>
            Sistem Penjadwalan Madrasah Diniyah
        </p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    class="form-control"
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    class="form-control"
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    placeholder="Buat username untuk login"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email (opsional)</label>
                <input
                    class="form-control"
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan alamat email"
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    class="form-control"
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <input
                    class="form-control"
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button class="login-button" type="submit">
                Daftar Akun
            </button>
        </form>

        <div class="register-link"
             style="margin-top: 20px; text-align: center;">

            Sudah memiliki akun?
            <a href="{{ route('login') }}">
                Kembali ke Login
            </a>
        </div>

        <p style="margin-top: 14px; text-align: center; font-size: 13px;">
            Setelah mendaftar, akun harus menunggu persetujuan Admin
            sebelum dapat digunakan untuk login.
        </p>

    </div>
</div>
@endsection
