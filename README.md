# AcadCheck AI — Asisten Dokumen Akademik

**AcadCheck AI** adalah platform analisis dokumen akademik berbasis AI dan pelacakan revisi. Platform ini membantu mahasiswa, peneliti, dan akademisi mengevaluasi naskah, proposal, dan laporan melalui tinjauan berbasis rubrik yang didukung AI, perbandingan versi, pemetaan komentar reviewer, pembuatan response letter, serta rekomendasi jurnal.

---

## Daftar Isi

- [1. Ringkasan Proyek](#1-ringkasan-proyek)
- [2. Alur Kerja Utama](#2-alur-kerja-utama)
- [3. Fitur](#3-fitur)
- [4. Peran Pengguna](#4-peran-pengguna)
- [5. Teknologi yang Digunakan](#5-teknologi-yang-digunakan)
- [6. Dokumentasi API](#6-dokumentasi-api)
- [7. Arsitektur](#7-arsitektur)
- [8. Struktur Database](#8-struktur-database)
- [9. Instalasi](#9-instalasi)
- [10. Testing](#10-testing)
- [11. Konfigurasi AI Provider](#11-konfigurasi-ai-provider)
- [12. Lisensi](#12-lisensi)

---

## 1. Ringkasan Proyek

### Tujuan
AcadCheck AI menyederhanakan proses penulisan dan review akademik dengan menggabungkan analisis berbasis AI dan manajemen revisi yang terstruktur. Platform ini mengurangi upaya manual yang diperlukan untuk menilai kualitas naskah, merespons masukan reviewer, dan menemukan jurnal yang sesuai untuk publikasi.

### Permasalahan yang Diselesaikan
Peneliti dan mahasiswa umumnya menghadapi tantangan berikut:

- Menilai kualitas naskah terhadap rubrik standar
- Mengelola banyak revisi dan melacak perubahan dari waktu ke waktu
- Menyusun dan merespons komentar reviewer yang tidak terstruktur
- Menghasilkan response letter profesional untuk reviewer
- Menemukan jurnal yang tepat untuk pengiriman naskah

AcadCheck AI mengatasi tantangan ini melalui platform terpadu yang mengotomatiskan penilaian berbasis rubrik, kontrol versi, penguraian komentar reviewer, penyusunan respons berbantuan AI, dan pencocokan jurnal.

### Pengguna Utama
- **Mahasiswa** (S1, S2, S3) yang menyiapkan skripsi, tesis, disertasi, dan makalah akademik
- **Peneliti** yang ingin meningkatkan kualitas naskah sebelum pengiriman jurnal
- **Akademisi dan Dosen** yang mengelola alur kerja review dan membimbing publikasi mahasiswa
- **Administrator** yang mengawasi kualitas naskah institusi dan hasil publikasi

---

## 2. Alur Kerja Utama

```
Login / Register
      ↓
Upload Dokumen (PDF / DOCX)
      ↓
Analisis AI (penilaian berbasis rubrik)
      ↓
Tinjau Hasil Analisis
      ↓
Upload Revisi (dengan versi)
      ↓
Kelola Komentar Reviewer (manual atau berbantuan AI)
      ↓
Hasilkan Draf Respons AI
      ↓
Unduh Response Letter (PDF)
      ↓
Dapatkan Rekomendasi Jurnal
```

---

## 3. Fitur

### Autentikasi
Mendaftar, masuk, dan kelola sesi menggunakan autentikasi token berbasis Laravel Sanctum dengan kontrol akses berdasarkan peran (user / admin).

### Dasbor
Menampilkan ringkasan aktivitas dokumen, distribusi status (`uploaded`, `analyzed`, `need_revision`, `ready`), dokumen terbaru, dan tindakan yang perlu dilakukan.

### Manajemen Dokumen
Unggah dokumen akademik (PDF/DOCX, maks 10 MB), kategorikan berdasarkan tipe (**Artikel Ilmiah**, **Proposal Penelitian**, **Laporan Hasil**), cari dan filter dari library terpusat, edit metadata, dan lacak siklus hidup dokumen: `uploaded → analyzed → need_revision → revised → ready → archived`.

### Manajemen Versi
Upload revisi dengan penomoran versi otomatis, lihat riwayat versi lengkap per dokumen, lakukan perbandingan berdampingan (side-by-side), dan tambahkan catatan pada setiap versi.

### Analisis AI
Jalankan tinjauan akademik berbasis rubrik yang didukung API kompatibel OpenAI. Konfigurasi rubrik per tipe dokumen dengan aspek berbobot. Sistem menghasilkan skor, temuan, rekomendasi, dan prioritas revisi dengan normalisasi otomatis (skala 0–10 dan 0–100). Menangani dokumen hingga 60.000 karakter dengan pemotongan preservasi konteks.

### Modul Reviewer
- **Manajemen Komentar**: Tambah, edit, dan atur komentar reviewer
- **Parsing AI**: Ubah catatan reviewer tidak terstruktur menjadi komentar terstruktur dengan tingkat prioritas
- **Label Prioritas**: Tetapkan prioritas `minor`, `major`, atau `critical` ke setiap komentar
- **Pelacakan Status**: Pantau penyelesaian komentar (`pending`, `in_progress`, `done`, `rejected_with_reason`)
- **Generasi Respons AI**: Hasilkan draf respons penulis secara otomatis (dwibahasa: Inggris + Indonesia)
- **Matriks Respons**: Lihat semua komentar beserta responsnya dalam tabel terstruktur
- **Response Letter**: Hasilkan dan unduh PDF "Response to Reviewers" yang profesional

### Rekomendasi Jurnal
Cari database jurnal berdasarkan tingkat SINTA, bidang ilmu, dan fokus & ruang lingkup. Impor jurnal secara massal melalui CSV. Sistem menghitung skor kelayakan otomatis (0–100) berdasarkan kelengkapan metadata dan menyediakan pencocokan jurnal-dokumen berbasis AI per naskah (ambang batas minimal: 70).

### Administrasi
Akses dasbor admin seluruh platform, kelola pengguna (aktifkan/nonaktifkan), awasi semua dokumen, edit rubrik per tipe dokumen, dan lakukan operasi CRUD pada database jurnal termasuk impor CSV.

---

## 4. Peran Pengguna

| Peran | Kemampuan |
|-------|-----------|
| **User** | Upload dan kelola dokumen sendiri; jalankan analisis AI; kelola versi; parsing komentar reviewer; hasilkan respons AI dan response letter; lihat rekomendasi jurnal |
| **Administrator** | Semua kemampuan User, plus: kelola semua pengguna (aktifkan/nonaktifkan); lihat semua dokumen di seluruh platform; edit rubrik AI; kelola database jurnal (CRUD + impor); akses dasbor admin |

---

## 5. Teknologi yang Digunakan

| Lapisan | Teknologi |
|---------|-----------|
| **Backend** | Laravel 13.x (PHP ^8.3) |
| **API Auth** | Laravel Sanctum (berbasis token) |
| **Frontend** | Vanilla JavaScript (tanpa framework) |
| **CSS** | Tailwind CSS 4.x |
| **Build Tool** | Vite 8.x |
| **Database** | MySQL / MariaDB via Laravel Eloquent |
| **AI Provider** | API kompatibel OpenAI (OpenCode / Groq) |
| **PDF Generation** | DomPDF (barryvdh/laravel-dompdf) |
| **File Parsing** | smalot/pdfparser, phpoffice/phpword |
| **Queue / Cache / Session** | Database driver |
| **Testing** | PHPUnit 12.x, Mockery |
| **Dokumentasi API** | Scramble (OpenAPI 3.1 / Swagger UI) |

---

## 6. Dokumentasi API

AcadCheck menyediakan **RESTful JSON API** di `/api/*` untuk semua interaksi frontend. API didokumentasikan menggunakan **Scramble**, yang menghasilkan **spesifikasi OpenAPI 3.1** dan menyediakan antarmuka **Swagger UI** interaktif.

```
{APP_URL}/docs/api
```

### Autentikasi
Sebagian besar endpoint memerlukan **Bearer token** yang diperoleh dari `POST /api/login`. Sertakan dalam header `Authorization`:

```
Authorization: Bearer {token-anda}
```

### Grup API
| Grup | Endpoint |
|------|----------|
| **Autentikasi** | Register, login, logout, pengguna saat ini |
| **Dokumen** | CRUD, daftar dengan filter, pelacakan status |
| **Analisis** | Jalankan analisis AI, ambil hasil |
| **Versi** | Upload revisi, lihat riwayat, bandingkan versi |
| **Komentar Reviewer** | CRUD, parsing AI, generasi respons |
| **Response Letter** | Hasilkan dan unduh PDF |
| **Rekomendasi Jurnal** | Lihat jurnal yang cocok per dokumen |
| **Admin** | Manajemen pengguna, pengawasan dokumen, edit rubrik, CRUD jurnal |

Lihat dokumentasi API interaktif di `/docs/api` untuk referensi endpoint lengkap.

---

## 7. Arsitektur

### Pola Semi-SPA
AcadCheck menggunakan pendekatan **semi-SPA** (Single Page Application):
1. **Blade views** menyajikan kerangka HTML untuk setiap halaman
2. **Vanilla JavaScript** (`resources/js/app.js`) menangani semua perilaku dinamis
3. **JSON API** (`/api/*`) menyediakan data melalui panggilan `fetch()`
4. **localStorage** menyimpan token Sanctum di sisi klien

### Struktur Direktori
```
app/
├── Exceptions/              # Kelas exception kustom
├── Http/
│   ├── Controllers/
│   │   ├── Api/             # Controller JSON API
│   │   │   ├── Admin/       # Controller khusus admin
│   │   │   └── Traits/      # Trait ApiResponse
│   │   └── Web/             # Controller halaman Blade
│   └── Middleware/           # EnsureUserIsAdmin middleware
├── Models/                   # Model Eloquent (12 model)
├── Providers/                # Service provider
└── Services/                 # Lapisan logika bisnis (7 service)

resources/
├── views/
│   ├── layouts/              # Layout utama
│   ├── auth/                 # Halaman login & register
│   ├── dashboard/            # Dasbor pengguna & admin
│   ├── user/documents/       # Halaman manajemen dokumen
│   ├── user/articles/        # Ruang kerja pemetaan reviewer
│   ├── admin/                # Halaman manajemen admin
│   └── reports/              # Template PDF
└── js/app.js                 # Semua logika frontend (3338 baris)
```

### Pola Desain Utama
- **Service Layer**: Logika bisnis berada di `app/Services/`, controller tetap tipis
- **Respons Terstandarisasi**: Trait `ApiResponse` menyediakan bentuk JSON konsisten (`message`, `data`, `errors`)
- **Auth Sisi Klien**: Route web mengandalkan autentikasi JavaScript (`requireUserSession()`) tanpa middleware server
- **Penyimpanan Privat**: Dokumen disimpan di disk `local` (tidak dapat diakses publik)
- **Skor Otomatis**: Skor kelayakan jurnal dihitung otomatis melalui `JournalEligibilityService`

### Ringkasan Services

| Service | Tanggung Jawab |
|---------|----------------|
| **AiAnalysisService** | Mesin analisis AI inti — membangun prompt, mem-parsing respons JSON AI, menormalisasi skor |
| **AiProviderService** | HTTP client untuk API kompatibel OpenAI dengan penanganan error dan percobaan ulang |
| **AuthorResponseGeneratorService** | Menghasilkan draf respons penulis terhadap komentar reviewer berbasis AI |
| **DocumentVersionService** | Upload file, ekstraksi teks, dan pelacakan versi |
| **JournalEligibilityService** | Menghitung skor kelengkapan metadata jurnal |
| **ReviewerCommentParserService** | Mem-parsing catatan reviewer tidak terstruktur menjadi komentar terstruktur via AI |
| **TextExtractionService** | Mengekstrak teks dari file PDF dan DOCX |

---

## 8. Struktur Database

### Tabel Inti
| Tabel | Tujuan |
|-------|--------|
| `users` | Akun pengguna dengan role (user/admin) dan status aktif |
| `document_types` | Kategori dokumen (artikel, proposal, laporan) |
| `documents` | Metadata dokumen dengan pelacakan status |
| `document_versions` | Upload file dengan penomoran versi |
| `analysis_results` | Output analisis AI dengan skor dan data JSON |
| `analysis_aspect_scores` | Skor per-aspek dari analisis |
| `rubrics` | Rubrik penilaian per tipe dokumen |
| `reviewer_comments` | Umpan balik reviewer terstruktur |
| `reviewer_responses` | Respons penulis terhadap komentar reviewer |
| `journals` | Database jurnal dengan tingkat SINTA dan metadata |
| `journal_recommendations` | Kecocokan jurnal hasil AI per dokumen |

### Status Enum
| Entitas | Nilai |
|---------|-------|
| **Dokumen** | `uploaded`, `analyzed`, `need_revision`, `revised`, `ready`, `archived` |
| **Prioritas Komentar** | `minor`, `major`, `critical` |
| **Status Komentar** | `pending`, `in_progress`, `done`, `rejected_with_reason` |

---

## 9. Instalasi

### Prasyarat
- PHP ^8.3
- Composer
- Node.js & npm
- MySQL / MariaDB

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone <repository-url> acadcheck
cd acadcheck

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend
npm install

# 4. Konfigurasi environment
cp .env.example .env
# Edit .env dengan kredensial database dan API key AI

# 5. Generate application key
php artisan key:generate

# 6. Jalankan migrasi database
php artisan migrate

# 7. Seed data awal (tipe dokumen & rubrik)
php artisan db:seed

# 8. Build asset frontend
npm run build

# 9. Jalankan server development
composer run dev
```

### Variable Environment
```
DB_DATABASE=nama_database
AI_PROVIDER=opencode          # atau groq
AI_API_KEY=api_key_anda
AI_BASE_URL=https://api.example.com/v1
AI_MODEL=nama_model
```

### Perintah Pengembangan
```bash
# Jalankan semua service (server + queue + logs + Vite)
composer run dev

# Jalankan queue worker
php artisan queue:work

# Build asset frontend
npm run build

# Watch untuk perubahan frontend
npm run dev
```

---

## 10. Testing

```bash
# Jalankan semua test
php artisan test

# Jalankan test suite spesifik
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Jalankan dengan coverage
php artisan test --coverage
```

**Cakupan saat ini**: 93 test, 480 assertions (semua lolos)
- 18 Feature test (API endpoints, services, rendering halaman)
- 4 Unit test (services)

---

## 11. Konfigurasi AI Provider

AcadCheck mendukung API kompatibel OpenAI. Konfigurasi melalui `.env`:

### Provider Didukung
- **OpenCode** (`opencode`) — default
- **Groq** (`groq`) — fallback

### Konfigurasi
```
AI_PROVIDER=opencode
AI_API_KEY=sk-your-key
AI_BASE_URL=https://opencode.ai/zen/v1
AI_MODEL=nama-model
```

### Batas Karakter per Fitur
| Fitur | Batas |
|-------|-------|
| Analisis dokumen | 60.000 karakter |
| Parsing komentar reviewer | 8.000 karakter |
| Generasi respons penulis | 4.000 karakter |

---

## 12. Lisensi

Proyek ini dirilis di bawah lisensi [MIT](LICENSE). Dikembangkan untuk tujuan akademik sebagai bagian dari tugas akhir (UAS).
#   A c a d C h e c k  
 