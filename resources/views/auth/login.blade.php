@extends('layouts.app', ['title' => 'Masuk | AcadCheck AI'])

@section('page', 'login')

@section('content')
<div class="auth-layout">
    @include('auth.partials.hero')

    <section class="auth-panel">
        <div class="auth-mobile-brand d-lg-none">
            <span class="brand-icon">A</span>
    
        </div>

        <div class="auth-card">
            <div class="auth-heading">
                <p class="eyebrow">Selamat datang kembali</p>
                <h2>Masuk Akun</h2>
                <p>Gunakan akun Anda untuk mengakses dokumen dan hasil analisis.</p>
            </div>

            <div id="authAlert" class="auth-alert hidden" role="alert"></div>

            <form id="loginForm" class="auth-form" novalidate>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" autocomplete="email" placeholder="nama@kampus.ac.id" required>
                </label>

                <label>
                    <span>Password</span>
                    <input type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
                </label>

                <button type="submit" class="primary-button">
                    <span class="button-label">Masuk</span>
                    <span class="button-loader hidden">Memproses...</span>
                </button>
            </form>

            <p class="auth-switch">
                Belum punya akun? <a href="/register">Daftar sekarang</a>
            </p>
        </div>

        <p class="auth-footnote">
            AcadCheck AI membantu analisis awal dokumen. Sistem tidak menggantikan dosen, pembimbing, atau reviewer.
        </p>
    </section>
</div>
@endsection
