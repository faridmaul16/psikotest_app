# 🧠 PsikoTest Online — Sistem Rekrutmen HR
### Laravel 10 + SQL Server | Enterprise HR Assessment Platform

---

## 📋 Deskripsi

Aplikasi psikotes online untuk kebutuhan rekrutmen departemen HR. Fitur lengkap meliputi manajemen tes, penjadwalan kandidat, scoring otomatis, dan laporan hasil.

---

## 🗂️ Struktur Modul

```
├── Modul HR/Admin
│   ├── Manajemen Bank Soal (CRUD soal per kategori)
│   ├── Manajemen Tes (buat paket tes, atur durasi)
│   ├── Manajemen Kandidat (invite, kelola peserta)
│   ├── Penjadwalan Sesi Tes
│   ├── Laporan & Analitik
│   └── Pengaturan Sistem
│
└── Modul Peserta/Kandidat
    ├── Registrasi via Token Undangan
    ├── Dashboard Peserta
    ├── Pelaksanaan Tes (timer, auto-submit)
    └── Lihat Hasil (jika diizinkan HR)
```

---

## ⚙️ Persyaratan Sistem

- PHP >= 8.1
- Laravel 10.x
- SQL Server 2019+ / Azure SQL
- ODBC Driver 18 for SQL Server
- Composer 2.x
- Node.js 18+ & NPM

---

## 🚀 Instalasi

### 1. Clone & Install Dependencies

```bash
git clone <repo-url> psikotest-app
cd psikotest-app
composer install
npm install && npm run build
```

### 2. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```env
APP_NAME="PsikoTest HR"
APP_URL=http://localhost

DB_CONNECTION=sqlsrv
DB_HOST=YOUR_SQL_SERVER_HOST
DB_PORT=1433
DB_DATABASE=psikotest_db
DB_USERNAME=sa
DB_PASSWORD=your_password
```

### 3. Setup Database

```bash
# Buat database di SQL Server terlebih dahulu
# CREATE DATABASE psikotest_db;

php artisan migrate
php artisan db:seed
```

### 4. Jalankan Aplikasi

```bash
php artisan serve
```

---

## 👤 Akun Default (Setelah Seeding)

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@psikotest.com | password |
| HR Manager | hr@psikotest.com | password |

---

## 🗄️ Skema Database

| Tabel | Fungsi |
|-------|--------|
| `users` | Akun HR Admin & Peserta |
| `test_packages` | Paket/bundel tes psikologi |
| `test_categories` | Kategori: Kepribadian, IQ, dll |
| `questions` | Bank soal per kategori |
| `question_options` | Pilihan jawaban per soal |
| `test_sessions` | Sesi ujian (jadwal, durasi) |
| `session_candidates` | Kandidat yang diundang |
| `candidate_answers` | Jawaban peserta |
| `test_results` | Hasil & skor akhir |
| `invitations` | Token undangan email |

---

## 🧪 Jenis Tes yang Didukung

1. **Multiple Choice** — Pilihan ganda standar
2. **Likert Scale** — Skala 1-5 (untuk kepribadian)
3. **True/False** — Benar/Salah
4. **Essay** — Jawaban teks bebas (nilai manual)
5. **Matrix Reasoning** — Soal gambar/pola (tes IQ)

---

## 📊 Kategori Psikotes

- **Tes Kecerdasan (IQ)** — Penalaran logis, numerik, verbal
- **Tes Kepribadian (DISC/Big Five)** — Profil kepribadian
- **Tes Minat Kerja (Holland)** — Kesesuaian karier
- **Tes Kreativitas** — Berpikir divergen
- **Tes Konsentrasi** — Ketahanan fokus

---

## 🔐 Keamanan

- Autentikasi berbasis token undangan
- Session per-browser (tidak bisa buka tab ganda)
- Anti-cheat: deteksi tab switching
- Enkripsi jawaban di database
- CSRF protection pada semua form

---

## 📁 Struktur File Penting

```
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── DashboardController.php
│   │   ├── QuestionController.php
│   │   ├── TestPackageController.php
│   │   ├── SessionController.php
│   │   ├── CandidateController.php
│   │   └── ReportController.php
│   └── Peserta/
│       ├── DashboardController.php
│       ├── TestController.php
│       └── ResultController.php
├── Models/
│   ├── User.php
│   ├── TestPackage.php
│   ├── TestCategory.php
│   ├── Question.php
│   ├── QuestionOption.php
│   ├── TestSession.php
│   ├── SessionCandidate.php
│   ├── CandidateAnswer.php
│   ├── TestResult.php
│   └── Invitation.php
└── Services/
    ├── ScoringService.php
    ├── InvitationService.php
    └── ReportService.php
```
