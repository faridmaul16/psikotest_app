# 🚀 Panduan Instalasi Lengkap — PsikoTest Online
## Laravel 10 + SQL Server

---

## 📋 Prasyarat Sistem

Pastikan server/komputer Anda memiliki:

| Komponen | Versi Minimum | Catatan |
|----------|---------------|---------|
| PHP | 8.1+ | Dengan ekstensi: pdo_sqlsrv, sqlsrv |
| Laravel | 10.x | Sudah termasuk dalam composer |
| SQL Server | 2019+ | Bisa Azure SQL |
| ODBC Driver | 18 | Microsoft ODBC Driver 18 for SQL Server |
| Composer | 2.x | Package manager PHP |
| Node.js | 18+ | Untuk build assets |
| NPM | 9+ | Sudah termasuk dengan Node.js |

---

## 🔧 Langkah 1: Instalasi PHP Extensions

### Windows (XAMPP/Laragon):
```powershell
# Download dari pecl.php.net:
# - php_sqlsrv-x.x-x86-nts.zip
# - php_pdo_sqlsrv-x.x-x86-nts.zip

# Aktifkan di php.ini:
extension=sqlsrv
extension=pdo_sqlsrv
```

### Linux (Ubuntu/Debian):
```bash
# Install ODBC Driver
curl https://packages.microsoft.com/keys/microsoft.asc | sudo apt-key add -
curl https://packages.microsoft.com/config/ubuntu/20.04/prod.list \
    | sudo tee /etc/apt/sources.list.d/mssql-release.list

sudo apt-get update
sudo ACCEPT_EULA=Y apt-get install -y msodbcsql18 mssql-tools18 unixodbc-dev

# Install PHP extensions
sudo pecl install sqlsrv pdo_sqlsrv
echo "extension=sqlsrv.so"     | sudo tee -a /etc/php/8.1/cli/php.ini
echo "extension=pdo_sqlsrv.so" | sudo tee -a /etc/php/8.1/cli/php.ini

# Restart PHP-FPM
sudo systemctl restart php8.1-fpm
```

---

## 🗄️ Langkah 2: Setup SQL Server

```sql
-- Jalankan file docs/setup-sqlserver.sql di SQL Server Management Studio (SSMS)
-- atau via sqlcmd:
sqlcmd -S localhost -U sa -P YourPassword -i docs/setup-sqlserver.sql
```

---

## 📦 Langkah 3: Instalasi Aplikasi

```bash
# Clone atau extract project
cd /var/www/html
# (copy folder psikotest-app ke sini)

# Masuk ke direktori project
cd psikotest-app

# Install PHP dependencies
composer install --optimize-autoloader

# Install Node dependencies
npm install

# Build CSS/JS assets
npm run build
```

---

## ⚙️ Langkah 4: Konfigurasi Environment

```bash
# Salin .env.example
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit file `.env`:

```env
APP_NAME="PsikoTest HR"
APP_ENV=production
APP_KEY=                          # ← auto-generated
APP_DEBUG=false
APP_URL=https://psikotest.perusahaan.com

# ── SQL Server ──────────────────────────
DB_CONNECTION=sqlsrv
DB_HOST=192.168.1.100             # ← IP SQL Server
DB_PORT=1433
DB_DATABASE=psikotest_db
DB_USERNAME=psikotest_user
DB_PASSWORD=P@ssw0rd#PsikoTest2024!
DB_ENCRYPT=yes
DB_TRUST_SERVER_CERTIFICATE=false # set true jika pakai self-signed cert

# ── Email (untuk kirim undangan) ────────
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=hr@perusahaan.com
MAIL_PASSWORD=app_password_gmail
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hr@perusahaan.com"
MAIL_FROM_NAME="HR Rekrutmen"
```

---

## 🗃️ Langkah 5: Setup Database

```bash
# Jalankan migrasi (buat tabel)
php artisan migrate

# Isi data awal (kategori, sample soal, admin)
php artisan db:seed

# Buat link storage (untuk upload gambar soal)
php artisan storage:link
```

---

## 🔐 Langkah 6: Permissions (Linux)

```bash
sudo chown -R www-data:www-data /var/www/html/psikotest-app
sudo chmod -R 755 /var/www/html/psikotest-app
sudo chmod -R 775 /var/www/html/psikotest-app/storage
sudo chmod -R 775 /var/www/html/psikotest-app/bootstrap/cache
```

---

## 🌐 Langkah 7: Konfigurasi Web Server

### Nginx:
```nginx
server {
    listen 80;
    server_name psikotest.perusahaan.com;
    root /var/www/html/psikotest-app/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    }
}
```

### Apache (.htaccess sudah disertakan di /public):
```apache
<VirtualHost *:80>
    ServerName psikotest.perusahaan.com
    DocumentRoot /var/www/html/psikotest-app/public
    <Directory /var/www/html/psikotest-app/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

---

## ✅ Langkah 8: Optimasi Production

```bash
# Cache konfigurasi
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

---

## 🧪 Test Aplikasi

```bash
# Jalankan development server
php artisan serve

# Buka di browser: http://localhost:8000
# Login: admin@psikotest.com / password
```

---

## 📁 Struktur Direktori Penting

```
psikotest-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controllers.php         ← Admin + Peserta Controllers
│   │   │   └── ExtraControllers.php    ← Category, Package, Report Controllers
│   │   └── Middleware/
│   ├── Models/
│   │   └── Models.php                  ← Semua Model Eloquent
│   └── Services/
│       └── Services.php                ← Scoring, Invitation, Report Services
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000001_*.php     ← Semua tabel dalam 1 file
│   └── seeders/
│       └── DatabaseSeeder.php          ← Data awal
├── resources/views/
│   ├── layouts/admin.blade.php         ← Master layout HR
│   ├── auth/login.blade.php            ← Halaman login
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── questions/
│   │   ├── sessions/
│   │   ├── candidates/
│   │   └── reports/
│   └── peserta/test/
│       ├── intro.blade.php             ← Halaman persiapan ujian
│       ├── question.blade.php          ← Halaman soal + timer
│       └── result.blade.php            ← Halaman hasil
├── routes/web.php                      ← Semua routes
├── config/database.php                 ← Konfigurasi SQL Server
└── docs/
    ├── setup-sqlserver.sql             ← Script SQL Server
    └── INSTALL.md                      ← File ini
```

---

## 🔄 Alur Penggunaan

```
1. HR Login → admin@psikotest.com
2. Buat Kategori Soal (IQ, Kepribadian, dll)
3. Tambah Bank Soal per kategori
4. Buat Paket Tes (pilih kategori + jumlah soal)
5. Buat Sesi Ujian (pilih paket, atur jadwal)
6. Publish Sesi → Undang Kandidat (masukkan email)
7. Sistem kirim email undangan + link token ke kandidat
8. Kandidat buka link → baca instruksi → kerjakan soal
9. Sistem scoring otomatis setelah selesai
10. HR review hasil → beri rekomendasi → export laporan
```

---

## 🆘 Troubleshooting

### Error: "Could not find driver" (sqlsrv)
```bash
php -m | grep sqlsrv      # Cek apakah ekstensi aktif
php --ini                 # Cek lokasi php.ini yang digunakan
```

### Error: "Login failed" (SQL Server)
```bash
# Pastikan SQL Server Authentication Mode = Mixed Mode
# Di SSMS: Server Properties → Security → SQL Server and Windows Authentication
# Restart SQL Server service setelah ganti mode
```

### Error: "Certificate verify failed"
```env
# Tambahkan di .env untuk development:
DB_TRUST_SERVER_CERTIFICATE=true
```

### Error: "UTF-8 encoding" pada teks Bahasa Indonesia
```sql
-- Pastikan collation database = Indonesian_CI_AS atau Latin1_General_CI_AI
ALTER DATABASE psikotest_db COLLATE Indonesian_CI_AS;
```

---

## 📞 Dukungan

Untuk pertanyaan teknis, hubungi tim IT atau lihat dokumentasi Laravel:
- https://laravel.com/docs/10.x
- https://docs.microsoft.com/en-us/sql/connect/php/microsoft-php-driver-for-sql-server
