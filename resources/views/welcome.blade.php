@extends('layouts.app', ['title' => 'AcadCheck AI'])

@section('page', 'auth')

@php
    $initialMode = $authMode ?? '';
    $panelOpen = in_array($initialMode, ['login', 'register'], true);
@endphp

@section('content')
<div class="landing-auth" data-initial-auth="{{ $initialMode }}">
    <header class="landing-auth-header">
        <a href="/" class="landing-brand" aria-label="AcadCheck AI">
            <img src="/image/logo.png" alt="" class="landing-brand-logo">
        </a>

        <nav class="landing-auth-actions" aria-label="Akses akun">
            <a href="/login" class="landing-ghost-button" data-auth-open="login">Masuk</a>
            <a href="/register" class="landing-solid-button" data-auth-open="register">Daftar</a>
        </nav>
    </header>

    <main class="landing-auth-main">
        <section class="landing-visual" aria-label="Ilustrasi ruang kerja AcadCheck AI">
            <img src="/image/bacground.png" alt="Ruang kerja akademik dengan laptop, buku, dan tanaman" class="landing-visual-image">
        </section>

        <section class="landing-copy" aria-labelledby="landing-title">
            <p class="landing-pill">AI-Powered Academic Management</p>
            <h1 id="landing-title">Kelola Dokumen Lebih Mudah dan Terarah</h1>
            <p class="landing-description">
                AcadCheck AI membantu proses analisis, revisi, rekomendasi jurnal, dan evaluasi artikel ilmiah dengan alur kerja yang rapi.
            </p>

            <div class="landing-cta-row">
                <a href="/register" class="landing-solid-button landing-cta" data-auth-open="register">Buat Akun Sekarang</a>
                <a href="/login" class="landing-text-link" data-auth-open="login">Sudah punya akun? Masuk</a>
            </div>

            <div class="landing-feature-grid" aria-label="Fitur utama AcadCheck AI">
                <article>
                    <span>01</span>
                    <strong>Smart Validation</strong>
                    <p>Validasi struktur artikel sesuai standar akademik.</p>
                </article>
                <article>
                    <span>02</span>
                    <strong>AI Review</strong>
                    <p>Rekomendasi perbaikan konten berdasarkan analisis AI.</p>
                </article>
                <article>
                    <span>03</span>
                    <strong>Revision Tracking</strong>
                    <p>Pantau perkembangan revisi dokumen secara sistematis.</p>
                </article>
            </div>
        </section>

        <aside id="landingAuthPanel" class="landing-auth-panel {{ $panelOpen ? 'is-visible' : '' }}" aria-hidden="{{ $panelOpen ? 'false' : 'true' }}">
            <div class="landing-auth-card">
                <div class="landing-auth-card-header">
                    <div>
                        <p class="landing-pill">Akses Akun</p>
                        <h2 id="authPanelTitle">{{ $initialMode === 'register' ? 'Daftar Akun' : 'Masuk Akun' }}</h2>
                    </div>
                    <button type="button" class="landing-auth-close" data-auth-close aria-label="Tutup form">x</button>
                </div>

                <div class="landing-auth-tabs" role="tablist" aria-label="Pilih form">
                    <a href="/login" class="{{ $initialMode !== 'register' ? 'is-active' : '' }}" data-auth-tab="login" role="tab" aria-selected="{{ $initialMode !== 'register' ? 'true' : 'false' }}">Masuk</a>
                    <a href="/register" class="{{ $initialMode === 'register' ? 'is-active' : '' }}" data-auth-tab="register" role="tab" aria-selected="{{ $initialMode === 'register' ? 'true' : 'false' }}">Daftar</a>
                </div>

                <div id="authAlert" class="auth-alert hidden" role="alert"></div>

                <form id="loginForm" class="auth-form landing-form {{ $initialMode === 'register' ? 'hidden' : '' }}" novalidate>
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

                    <p class="auth-switch">Belum punya akun? <a href="/register" data-auth-open="register">Daftar sekarang</a></p>
                </form>

                <form id="registerForm" class="auth-form landing-form {{ $initialMode === 'register' ? '' : 'hidden' }}" novalidate>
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

                    <p class="auth-switch">Sudah punya akun? <a href="/login" data-auth-open="login">Masuk</a></p>
                </form>
            </div>
        </aside>
    </main>
</div>
@endsection
