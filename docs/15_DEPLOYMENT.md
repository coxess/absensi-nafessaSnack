
# Deployment

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan proses deployment, konfigurasi server, kebutuhan sistem, backup, monitoring, serta prosedur operasional aplikasi Nafessa Attendance System.

Deployment harus menghasilkan aplikasi yang aman, stabil, dan siap digunakan pada lingkungan Production.

---

# 2. Deployment Environment

## Development

Environment

```
Local Development
```

Operating System

- Windows
- Linux

Web Server

- Laravel Herd
- XAMPP

Database

```
MySQL 8+
```

PHP

```
PHP 8.3+
```

---

## Production

Operating System

```
Ubuntu Server 24.04 LTS
```

Web Server

```
Nginx
```

Alternatif

```
Apache
```

Database

```
MySQL 8+
```

PHP

```
PHP 8.3+
```

SSL

```
Let's Encrypt
```

---

# 3. Server Requirements

Minimum Specification

CPU

```
2 Core
```

RAM

```
4 GB
```

Storage

```
40 GB SSD
```

Bandwidth

```
Unlimited
```

---

Recommended Specification

CPU

```
4 Core
```

RAM

```
8 GB
```

Storage

```
80 GB SSD
```

---

# 4. Software Requirements

Server wajib memiliki:

- PHP 8.3+
- Composer
- Node.js LTS
- NPM
- MySQL 8+
- Git
- Nginx atau Apache
- Supervisor (opsional)
- Cron

---

# 5. Environment Configuration

Environment menggunakan file:

```
.env
```

Minimal konfigurasi:

```
APP_NAME

APP_ENV

APP_KEY

APP_DEBUG

APP_URL

APP_TIMEZONE

DB_CONNECTION

DB_HOST

DB_PORT

DB_DATABASE

DB_USERNAME

DB_PASSWORD

CACHE_STORE

QUEUE_CONNECTION

SESSION_DRIVER

LOG_CHANNEL
```

---

# 6. Deployment Flow

```text
Clone Repository

↓

Install Composer

↓

Install NPM Dependencies

↓

Copy .env

↓

Generate APP_KEY

↓

Configure Database

↓

Run Migration

↓

Run Seeder

↓

Build Frontend Assets

↓

Set File Permission

↓

Configure Web Server

↓

Application Ready
```

---

# 7. Installation Steps

## Clone Repository

```bash
git clone <repository-url>
```

---

## Install Dependency

```bash
composer install

npm install
```

---

## Environment

```bash
cp .env.example .env
```

---

## Generate Key

```bash
php artisan key:generate
```

---

## Migration

```bash
php artisan migrate
```

---

## Seeder

```bash
php artisan db:seed
```

---

## Build Asset

```bash
npm run build
```

---

## Storage Link

```bash
php artisan storage:link
```

---

## Cache

```bash
php artisan optimize
```

---

# 8. File Permissions

Folder berikut harus dapat ditulis oleh web server.

```
storage/

bootstrap/cache
```

Permission harus mengikuti standar sistem operasi yang digunakan.

---

# 9. Database Deployment

Sebelum deployment:

- Backup Database.
- Verifikasi Migration.
- Verifikasi Seeder.

Migration hanya dijalankan menggunakan Laravel Migration.

Tidak diperbolehkan melakukan perubahan database secara manual pada Production.

---

# 10. Web Server Configuration

## Document Root

```
public/
```

---

## HTTPS

Production wajib menggunakan HTTPS.

---

## URL Rewriting

Harus diaktifkan.

---

# 11. Logging

Gunakan Laravel Logging.

Log yang dicatat:

- Authentication
- Exception
- Database Error
- Validation Error
- System Error

Lokasi

```
storage/logs
```

---

# 12. Backup Strategy

Database

- Backup Harian.

Application

- Backup Mingguan.

Uploads

- Backup Harian apabila terdapat file upload.

Backup harus disimpan pada lokasi yang berbeda dari server utama.

---

# 13. Restore Procedure

Proses Restore:

1. Restore Database.
2. Restore Storage.
3. Restore Source Code.
4. Jalankan Migration apabila diperlukan.
5. Verifikasi aplikasi.

---

# 14. Monitoring

Monitoring meliputi:

- Server Availability
- CPU Usage
- Memory Usage
- Storage Usage
- Database Availability
- Application Error
- Response Time

---

# 15. Security

Production wajib menggunakan:

- HTTPS
- CSRF Protection
- Password Hashing
- Authentication
- Authorization
- Environment Variable
- Firewall

APP_DEBUG wajib bernilai:

```
false
```

---

# 16. Performance Optimization

Production wajib menggunakan:

- Config Cache
- Route Cache
- View Cache
- OPcache

Command

```bash
php artisan optimize
```

---

# 17. Maintenance Mode

Sebelum deployment:

```bash
php artisan down
```

Setelah deployment:

```bash
php artisan up
```

---

# 18. Rollback

Apabila deployment gagal:

- Rollback Source Code.
- Restore Database.
- Restore Backup.
- Verifikasi aplikasi.
- Aktifkan kembali layanan.

Rollback harus dilakukan sebelum aplikasi digunakan kembali.

---

# 19. Post Deployment Checklist

- Aplikasi dapat diakses.
- Login berhasil.
- Dashboard tampil.
- CRUD Employee berjalan.
- Check In berjalan.
- Check Out berjalan.
- Leave Request berjalan.
- Reporting berjalan.
- Export PDF berjalan.
- Export Excel berjalan.
- Database terkoneksi.
- HTTPS aktif.
- Tidak terdapat Error pada Log.

---

# 20. Maintenance

Maintenance rutin meliputi:

- Update Dependency.
- Backup Database.
- Backup Source Code.
- Membersihkan Log.
- Monitoring Performa.
- Pemeriksaan Keamanan.

---

# 21. Disaster Recovery

Jika terjadi kegagalan sistem:

- Identifikasi penyebab.
- Aktifkan Maintenance Mode.
- Restore dari Backup terakhir.
- Verifikasi integritas data.
- Uji seluruh fitur utama.
- Aktifkan kembali aplikasi.

---

# 22. Acceptance Criteria

Deployment dinyatakan berhasil apabila:

- Aplikasi dapat diakses melalui HTTPS.
- Seluruh fitur MVP berjalan.
- Database terkoneksi.
- Migration berhasil.
- Seeder berhasil.
- Asset Frontend berhasil dimuat.
- Tidak terdapat Error Critical.
- Monitoring berjalan normal.

---

# 23. Production Deployment Guide

Gunakan panduan berikut sebagai checklist operasional deployment Production.

## Production Prerequisites

Server Production wajib tersedia dengan:

- Ubuntu Server 24.04 LTS.
- Nginx dengan document root mengarah ke `public/`.
- PHP 8.3+ beserta ekstensi Laravel yang dibutuhkan.
- Composer.
- Node.js LTS dan NPM.
- MySQL 8+.
- Git.
- Cron.
- HTTPS menggunakan Let's Encrypt.
- Folder `storage/` dan `bootstrap/cache/` dapat ditulis oleh user web server.

## Required Environment Variables

File `.env` Production wajib dikonfigurasi tanpa menyimpan nilai rahasia di repository.

```env
APP_NAME=
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-domain.example
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

CACHE_STORE=
QUEUE_CONNECTION=
SESSION_DRIVER=
LOG_CHANNEL=
LOG_LEVEL=error

MAIL_MAILER=
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

Pastikan `APP_URL` menggunakan `https://` dan `APP_DEBUG=false` sebelum aplikasi dibuka untuk pengguna.

## Build Steps

Jalankan dari root project setelah source code siap.

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

Tidak menjalankan instalasi dependency tambahan di luar dependency project.

## Migration Steps

Backup database sebelum migration.

```bash
php artisan down
php artisan migrate --force
```

Seeder hanya dijalankan jika data awal Production memang diperlukan.

```bash
php artisan db:seed --force
```

Setelah migration, pastikan data Admin dan Work Schedule tersedia.

## Storage Link

```bash
php artisan storage:link
```

Pastikan web server dapat membaca asset publik dan menulis ke `storage/`.

## Cache Commands

Jalankan cache optimization setelah `.env`, dependency, dan migration valid.

```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jika konfigurasi berubah setelah cache dibuat, jalankan:

```bash
php artisan optimize:clear
```

Lalu ulangi cache commands.

## Queue And Scheduler Notes

Konfigurasi default dapat menggunakan queue driver sesuai `.env`.

Jika `QUEUE_CONNECTION=database`, pastikan tabel queue tersedia dari migration Laravel dan queue worker aktif bila ada job asynchronous.

Contoh worker Production:

```bash
php artisan queue:work --tries=3
```

Scheduler Laravel dijalankan melalui cron server apabila ada scheduled command.

```cron
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

Untuk MVP saat ini, aktifkan worker atau scheduler hanya bila deployment environment menggunakan job atau scheduled command.

## HTTPS And Web Server Validation

Pastikan:

- Sertifikat Let's Encrypt aktif.
- Redirect HTTP ke HTTPS aktif.
- Nginx document root mengarah ke `public/`.
- File `.env` tidak dapat diakses dari web.
- URL rewriting Laravel berjalan.

## Rollback Procedure

Jika deployment gagal:

1. Aktifkan maintenance mode.

```bash
php artisan down
```

2. Restore source code dari backup atau release sebelumnya.
3. Restore database dari backup terakhir.
4. Restore `storage/` dari backup terakhir jika diperlukan.
5. Jalankan cache ulang.

```bash
php artisan optimize:clear
php artisan optimize
```

6. Verifikasi aplikasi.
7. Nonaktifkan maintenance mode.

```bash
php artisan up
```

## Post Deployment Verification Checklist

Pastikan seluruh poin berikut lulus:

- Aplikasi dapat diakses melalui HTTPS.
- `APP_ENV=production`.
- `APP_DEBUG=false`.
- Database terkoneksi.
- Migration berhasil.
- Admin user tersedia.
- Work Schedule tersedia.
- Frontend asset hasil build termuat.
- Login berhasil menggunakan username.
- Logout berhasil.
- Change Password berhasil.
- Admin Dashboard tampil.
- Employee Dashboard tampil.
- CRUD Employee berjalan.
- Employee search dan filter berjalan.
- Check In berjalan.
- Check Out berjalan.
- Attendance History berjalan.
- Leave Request berhasil dibuat.
- Approval Leave Request berjalan.
- Rejection Leave Request berjalan.
- Attendance Report tampil.
- Export PDF berhasil.
- Export Excel berhasil.
- Authorization Admin dan Employee berjalan.
- Application log tidak memiliki Error Critical.
- PHP error log bersih dari Error Critical.
- Nginx error log bersih dari Error Critical.
- Response time utama memenuhi target MVP.

---

# 24. Future Enhancement

- Docker Deployment.
- CI/CD menggunakan GitHub Actions.
- Automated Deployment.
- Zero Downtime Deployment.
- Redis Cache.
- Queue Worker.
- Horizontal Scaling.
- Load Balancer.
- Cloud Storage Integration.
- Application Performance Monitoring (APM).
