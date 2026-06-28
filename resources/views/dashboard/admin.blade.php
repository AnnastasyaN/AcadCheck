@extends('layouts.app', ['title' => 'Admin Dashboard | AcadCheck AI'])

@section('page', 'admin-dashboard')

@section('content')
<main class="workspace-shell admin-workspace">
    @include('layouts.admin-nav', ['active' => 'dashboard'])

    <section class="admin-shell">
        <div id="adminDashboardAlert" class="form-alert hidden" role="alert"></div>

        <section class="admin-hero">
            <div class="admin-hero-left">
                <p class="eyebrow">System monitoring</p>
                <h1>Dashboard Admin</h1>
                <p>Pantau penggunaan, aktivitas analisis, dan kesehatan dokumen AcadCheck AI.</p>
            </div>
            <div class="admin-hero-right">
                <div class="admin-hero-card admin-monitor-card">
                    <span class="loading-dot"></span>
                    <div>
                        <strong>Monitoring Sistem</strong>
                        <p>Data ditarik langsung dari sistem secara real-time.</p>
                    </div>
                </div>
                <div class="admin-hero-card admin-clock-card">
                    <svg class="admin-clock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <div>
                        <strong id="adminCurrentDate">--</strong>
                        <p id="adminCurrentTime">--:--:--</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="adminDashboardLoading" class="library-state">
            <span class="loading-dot"></span>
            <div>
                <strong>Memuat dashboard admin</strong>
                <p>Menghitung pengguna, dokumen, dan analisis terbaru...</p>
            </div>
        </section>

        <div id="adminDashboardContent" class="hidden">
            <section class="admin-metric-grid">
                <a href="/admin/users" class="admin-metric-card admin-metric-link">
                    <span>Total pengguna</span>
                    <div class="admin-metric-card-body">
                        <strong id="adminTotalUsers">0</strong>
                        <small><b id="adminActiveUsers">0</b> aktif, <b id="adminInactiveUsers">0</b> nonaktif</small>
                    </div>
                </a>
                <a href="/admin/documents" class="admin-metric-card admin-metric-link">
                    <span>Total dokumen</span>
                    <div class="admin-metric-card-body">
                        <strong id="adminTotalDocuments">0</strong>
                        <small>Seluruh dokumen dalam sistem</small>
                    </div>
                </a>
                <a href="/admin/documents" class="admin-metric-card admin-metric-link">
                    <span>Total analisis</span>
                    <div class="admin-metric-card-body">
                        <strong id="adminTotalAnalysis">0</strong>
                        <small>Analisis AI yang tersimpan</small>
                    </div>
                </a>
                <a href="/admin/documents" class="admin-metric-card admin-metric-link">
                    <span>Rata-rata skor</span>
                    <div class="admin-metric-card-body">
                        <strong id="adminAverageScore">0</strong>
                        <small>Dari skor terbaru dokumen</small>
                    </div>
                </a>
            </section>

            <section class="admin-overview-grid">
                <article class="detail-card admin-breakdown-card">
                    <div class="section-heading admin-card-heading">
                        <div>
                            <p class="eyebrow">Distribusi jenis dokumen</p>
                            <h2>Distribusi jenis</h2>
                        </div>
                        <button type="button" class="admin-card-menu" aria-label="Opsi distribusi jenis"></button>
                    </div>
                    <div class="admin-breakdown-body">
                        <div class="admin-breakdown-list">
                            <div class="admin-breakdown-item admin-breakdown-article"><span>Artikel ilmiah</span><strong id="adminArticleCount">0</strong></div>
                            <div class="admin-breakdown-item admin-breakdown-proposal"><span>Proposal</span><strong id="adminProposalCount">0</strong></div>
                            <div class="admin-breakdown-item admin-breakdown-report"><span>Laporan penelitian</span><strong id="adminReportCount">0</strong></div>
                        </div>
                        <div class="admin-chart-wrap">
                            <canvas id="adminTypeChart" class="admin-chart-canvas" aria-label="Grafik distribusi jenis dokumen"></canvas>
                        </div>
                    </div>
                </article>

                <article class="detail-card admin-breakdown-card">
                    <div class="section-heading admin-card-heading">
                        <div>
                            <p class="eyebrow">Status dokumen</p>
                            <h2>Status dokumen</h2>
                        </div>
                        <button type="button" class="admin-card-menu" aria-label="Opsi status dokumen"></button>
                    </div>
                    <div class="admin-breakdown-body">
                        <div id="adminStatusBreakdown" class="admin-breakdown-list"></div>
                        <div class="admin-chart-wrap">
                            <canvas id="adminStatusChart" class="admin-chart-canvas" aria-label="Grafik status dokumen"></canvas>
                        </div>
                    </div>
                </article>
            </section>

            <section class="detail-card admin-table-card admin-activity-card">
                <div class="section-heading admin-card-heading">
                    <div>
                        <p class="eyebrow">Aktivitas terbaru</p>
                        <h2>Aktivitas terbaru</h2>
                    </div>
                    <a href="/admin/documents" class="admin-activity-link">Lihat semua aktivitas</a>
                </div>
                <div class="document-table-wrap">
                    <table class="document-table admin-activity-table">
                        <thead>
                            <tr>
                                <th>Aktivitas</th>
                                <th>Detail</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="adminLatestActivities"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </section>
</main>
@endsection
