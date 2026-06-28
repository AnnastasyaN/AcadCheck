@extends('layouts.app', ['title' => 'Daftar | AcadCheck AI'])

@section('page', 'register')

@section('content')
<div class="auth-layout">
    @include('auth.partials.hero')

    <section class="auth-panel">
        <div class="auth-mobile-brand d-lg-none">
            <span class="brand-icon">A</span>
           
        </div>

        <div class="auth-card">
            <div class="auth-heading">
                <p class="eyebrow">Buat akun baru</p>
                <h2>Daftar Akun</h2>
                <p>Buat akun untuk mulai mengelola dokumen akademik.</p>
            </div>

            <div id="authAlert" class="auth-alert hidden" role="alert"></div>

            <form id="registerForm" class="auth-form" novalidate>
                <label>
                    <span>Nama lengkap</span>
                    <input type="text" name="name" autocomplete="name" placeholder="Masukkan nama lengkap" required>
                </label>

                <label>
                    <span>Email</span>
                    <input type="email" name="email" autocomplete="email" placeholder="nama@kampus.ac.id" required>
                </label>

                <label>
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" minlength="8" required>
                </label>

                <label>
                    <span>Konfirmasi Password</span>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password" minlength="8" required>
                </label>

                <button type="submit" class="primary-button">
                    <span class="button-label">Daftar</span>
                    <span class="button-loader hidden">Memproses...</span>
                </button>
            </form>

            <p class="auth-switch">
                Sudah punya akun? <a href="/login">Masuk</a>
            </p>
        </div>

        <p class="auth-footnote">
            Data dokumen pengguna dikelola melalui sistem backend dan akses berbasis autentikasi.
        </p>
    </section>
</div>
@endsection
