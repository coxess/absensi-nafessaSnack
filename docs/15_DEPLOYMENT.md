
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

# 23. Future Enhancement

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
