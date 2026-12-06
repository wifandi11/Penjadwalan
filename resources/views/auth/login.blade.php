
@extends('layouts.app', ['title' => 'Login - Sistem Penjadwalan Pengajar'])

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
            Sistem Penjadwalan Pengajar<br>
            Madrasah Diniyah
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

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    class="form-control"
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    class="form-control"
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button class="login-button" type="submit">
                Login
            </button>
        </form>

        <div class="register-link" style="margin-top: 20px; text-align: center;">
            <span>Belum memiliki akun pengajar?</span>
            <a href="{{ route('register') }}">
                Daftar Akun
            </a>
        </div>
    </div>
</div>
@endsection
