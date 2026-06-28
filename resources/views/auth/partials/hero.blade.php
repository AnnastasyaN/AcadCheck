<section class="auth-hero hero-bg">
    <img src="/image/bacground.png" alt="" class="hero-image" aria-hidden="true">
    <div class="hero-brand">
        <img src="/image/logo.png" alt="AcadCheck AI" class="hero-logo">
    </div>
    <div class="hero-content">
        <h1 class="hero-headline">Mulai kelola dokumen akademik dengan lebih mudah.</h1>
        <p class="hero-description">Unggah artikel, proposal, atau laporan. Dapatkan analisis berbasis AI, rekomendasi revisi, dan riwayat perkembangan dokumen dalam satu platform.</p>
    </div>
</section>

<style>
.hero-bg {
    position: relative;
    display: flex;
    flex-direction: column;
    padding: 3rem 3.5rem;
    color: #0f172a;
    overflow: hidden;
    background: var(--bg-main, #F4F1E8);
}
.hero-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: right bottom;
    z-index: 0;
}
.hero-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(244,241,232,0.50), rgba(244,241,232,0.05));
    pointer-events: none;
    z-index: 1;
}
.hero-brand {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 0.85rem;
}
.hero-logo {
    height: 2.6rem;
    width: auto;
}
.hero-brand-title {
    display: block;
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.2;
}
.hero-brand-subtitle {
    display: block;
    margin-top: 0.1rem;
    font-size: 0.72rem;
    font-weight: 500;
    opacity: 0.55;
}
.hero-content {
    position: relative;
    z-index: 2;
    max-width: 36rem;
    margin-top: 3rem;
}
.hero-headline {
    font-family: var(--font-sans);
    font-size: clamp(1.92rem, 3.52vw, 3.68rem);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: 0;
    max-width: 550px;
}
.hero-description {
    max-width: 520px;
    margin-top: 1.5rem;
    font-size: 1rem;
    line-height: 1.7;
    opacity: 0.72;
}
</style>
