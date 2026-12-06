
@extends('layouts.app', ['title' => 'Pendaftaran Pengajar - Sistem Penjadwalan'])

@section('body')

<style>
    .registration-page {
        min-height: 100vh;
        padding: 30px;
        background: #f5f8f6;
        color: #24352b;
    }

    .registration-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .registration-title {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .registration-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #e4f2e8;
        color: #287b43;
        font-size: 25px;
    }

    .registration-title h1 {
        margin: 0;
        font-size: 25px;
        font-weight: 750;
        color: #203b2a;
    }

    .registration-title p {
        margin: 6px 0 0;
        color: #7b8a80;
        font-size: 13px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border: 1px solid #dce8df;
        border-radius: 10px;
        background: white;
        color: #42604b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .back-button:hover {
        background: #edf5ef;
        color: #246b3b;
    }

    .registration-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 22px;
        border: 1px solid #e7eee8;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(30, 60, 40, .04);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #fff3d9;
        color: #b77a13;
        font-size: 22px;
    }

    .summary-label {
        color: #839087;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .summary-value {
        font-size: 25px;
        font-weight: 750;
        color: #263e2e;
    }

    .registration-card {
        background: white;
        border: 1px solid #e7eee8;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(30, 60, 40, .045);
    }

    .registration-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 22px 25px;
        border-bottom: 1px solid #edf1ed;
        flex-wrap: wrap;
    }

    .registration-card-header h2 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #294331;
    }

    .registration-card-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #89958c;
    }

    .pending-count {
        padding: 7px 13px;
        border-radius: 30px;
        background: #fff4dc;
        color: #a76b0b;
        font-size: 12px;
        font-weight: 700;
    }

    .registration-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .registration-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .registration-table thead {
        background: #f7faf7;
    }

    .registration-table th {
        padding: 15px 16px;
        color: #728077;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #e9efe9;
    }

    .registration-table td {
        padding: 17px 16px;
        border-bottom: 1px solid #eff3ef;
        color: #526258;
        font-size: 13px;
        vertical-align: middle;
    }

    .registration-table tbody tr:hover {
        background: #fbfdfb;
    }

    .registration-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        color: #98a49b !important;
        font-weight: 700;
    }

    .teacher-name {
        color: #294331;
        font-weight: 700;
    }

    .username-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f0f4f1;
        color: #587060;
        font-size: 12px;
    }

    .status-pending {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #fff4dc;
        color: #a76b0b;
        font-size: 11px;
        font-weight: 700;
    }

    .registration-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dfe8e0;
        border-radius: 8px;
        background: white;
        color: #45594b;
        font-size: 12px;
        outline: none;
    }

    .registration-select:focus {
        border-color: #4b9a61;
        box-shadow: 0 0 0 3px rgba(75, 154, 97, .1);
    }

    .action-buttons {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .approve-button,
    .reject-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 9px 12px;
        border: none;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .approve-button {
        background: #287b43;
        color: white;
    }

    .approve-button:hover {
        background: #206537;
    }

    .reject-button {
        background: #fff0ef;
        color: #c44740;
    }

    .reject-button:hover {
        background: #fce0de;
    }

    .empty-registration {
        padding: 65px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #edf5ef;
        color: #4a8c5b;
        font-size: 29px;
    }

    .empty-registration h3 {
        margin: 0 0 8px;
        color: #34513d;
        font-size: 17px;
    }

    .empty-registration p {
        margin: 0;
        color: #89958c;
        font-size: 13px;
    }

    .registration-alert {
        padding: 13px 17px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 13px;
    }

    .alert-success-custom {
        background: #e8f6ec;
        color: #286c3b;
    }

    .alert-error-custom {
        background: #fff0ef;
        color: #b43f38;
    }

    .pagination-area {
        padding: 18px 24px;
        border-top: 1px solid #edf1ed;
    }

    @media(max-width: 650px) {
        .registration-page {
            padding: 17px;
        }

        .registration-title h1 {
            font-size: 20px;
        }

        .registration-card-header {
            padding: 18px;
        }
    }
</style>

<div class="registration-page">

    {{-- HEADER HALAMAN --}}
    <div class="registration-header">

        <div class="registration-title">
            <div class="registration-icon">
                ♙
            </div>

            <div>
                <h1>Pendaftaran Pengajar</h1>
                <p>
                    Kelola dan verifikasi akun pengajar yang baru mendaftar.
                </p>
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back-button">
            ← Kembali ke Dashboard
        </a>

    </div>

    {{-- PESAN NOTIFIKASI --}}
    @if(session('success'))
        <div class="registration-alert alert-success-custom">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="registration-alert alert-error-custom">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="registration-alert alert-error-custom">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="registration-summary">

        <div class="summary-card">
            <div class="summary-icon">♙</div>

            <div>
                <div class="summary-label">
                    Akun Menunggu Persetujuan
                </div>

                <div class="summary-value">
                    {{ $pendaftaran->total() }}
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PENDAFTARAN --}}
    <div class="registration-card">

        <div class="registration-card-header">
            <div>
                <h2>Daftar Pendaftar Baru</h2>
                <p>
                    Periksa identitas pendaftar sebelum memberikan persetujuan.
                </p>
            </div>

            <span class="pending-count">
                {{ $pendaftaran->total() }} MENUNGGU
            </span>
        </div>

        @if($pendaftaran->count() > 0)

            <div class="registration-table-wrap">

                <table class="registration-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pengguna</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th style="min-width: 220px;">
                                Data Pengajar
                            </th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($pendaftaran as $index => $user)

                            <tr>

                                <td class="number-cell">
                                    {{ $pendaftaran->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="teacher-name">
                                        {{ $user->name }}
                                    </div>
                                </td>

                                <td>
                                    <span class="username-label">
                                        {{ $user->username }}
                                    </span>
                                </td>

                                <td>
                                    {{ $user->email ?? '-' }}
                                </td>

                                <td>
                                    <span class="status-pending">
                                        ● Pending
                                    </span>
                                </td>

                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($pengajarsTersedia->count() > 0)

                                        <form method="POST"
                                            action="{{ route('admin.pendaftaran-pengajar.approve', $user->id) }}">

                                            @csrf

                                            <select
                                                name="pengajar_id"
                                                class="registration-select"
                                                required
                                            >
                                                <option value="">
                                                    Pilih data pengajar
                                                </option>

                                                @foreach($pengajarsTersedia as $pengajar)
                                                    <option value="{{ $pengajar->id }}">
                                                        {{ $pengajar->nama }}
                                                    </option>
                                                @endforeach

                                            </select>

                                            <div style="margin-top: 9px;">
                                                <button
                                                    type="submit"
                                                    class="approve-button"
                                                    onclick="return confirm('Yakin ingin menyetujui dan menghubungkan akun ini dengan data pengajar yang dipilih?')"
                                                >
                                                    ✓ Setujui Akun
                                                </button>
                                            </div>

                                        </form>

                                    @else

                                        <span style="color: #bd7b23; font-size: 12px;">
                                            Belum ada data pengajar tersedia.
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.pendaftaran-pengajar.destroy', $user->id) }}"
                                        onsubmit="return confirm('Yakin ingin menolak dan menghapus pendaftaran akun ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="reject-button"
                                        >
                                            ✕ Tolak
                                        </button>
                                    </form>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="pagination-area">
                {{ $pendaftaran->links() }}
            </div>

        @else

            <div class="empty-registration">

                <div class="empty-icon">
                    ✓
                </div>

                <h3>Tidak Ada Pendaftaran Baru</h3>

                <p>
                    Saat ini tidak ada akun pengajar yang menunggu persetujuan Admin.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection
