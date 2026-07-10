
# TASK-10 — Deployment

Project:
Nafessa Attendance System

Task ID:
TASK-10

Priority:
Medium

Estimated Time:
2–4 Hours

Status:
Ready

---

# 1. Objective

Melakukan deployment aplikasi Nafessa Attendance System ke lingkungan Production sesuai standar Deployment.

Task ini mencakup konfigurasi server, optimasi aplikasi, validasi deployment, monitoring awal, serta memastikan seluruh fitur MVP berjalan dengan baik pada lingkungan Production.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

12_PROJECT_STRUCTURE.md

14_TESTING.md

15_DEPLOYMENT.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Environment Configuration
- Production Deployment
- Build Assets
- Database Migration
- Seeder (jika diperlukan)
- Cache Optimization
- HTTPS Validation
- Post Deployment Verification

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Penambahan fitur baru
- Perubahan Database Structure
- Perubahan Business Rules
- Refactoring besar
- Pengembangan modul baru

---

# 5. Production Environment

Gunakan spesifikasi berikut.

Operating System

```
Ubuntu Server 24.04 LTS
```

Web Server

```
Nginx
```

PHP

```
8.3+
```

Database

```
MySQL 8+
```

SSL

```
Let's Encrypt
```

---

# 6. Deployment Steps

Lakukan proses berikut.

Clone Repository

---

Install Dependency

```bash
composer install --no-dev --optimize-autoloader

npm install

npm run build
```

---

Environment Configuration

```bash
cp .env.example .env

php artisan key:generate
```

Konfigurasikan seluruh Environment Variable.

---

Database

```bash
php artisan migrate

php artisan db:seed
```

Seeder hanya dijalankan apabila diperlukan.

---

Storage

```bash
php artisan storage:link
```

---

Optimization

```bash
php artisan optimize

php artisan config:cache

php artisan route:cache

php artisan view:cache
```

---

# 7. File Permission

Pastikan folder berikut dapat ditulis oleh Web Server.

```
storage/

bootstrap/cache
```

---

# 8. HTTPS

Pastikan aplikasi berjalan menggunakan HTTPS.

APP_URL harus menggunakan:

```
https://
```

APP_DEBUG pada Production harus bernilai:

```
false
```

---

# 9. Security Checklist

Pastikan:

- HTTPS aktif.
- APP_DEBUG = false.
- Password menggunakan bcrypt.
- CSRF Protection aktif.
- Authentication berjalan.
- Authorization berjalan.
- Environment Variable tidak dapat diakses publik.

---

# 10. Performance Optimization

Aktifkan:

- Config Cache
- Route Cache
- View Cache
- OPcache (Server)

Gunakan:

```bash
php artisan optimize
```

---

# 11. Database Validation

Pastikan:

- Migration berhasil.
- Foreign Key valid.
- Seeder berhasil (jika dijalankan).
- Data Admin tersedia.
- Work Schedule tersedia.

---

# 12. Functional Verification

Pastikan fitur berikut berjalan.

Authentication

- Login
- Logout
- Change Password

---

Dashboard

- Admin Dashboard
- Employee Dashboard

---

Employee

- CRUD Employee
- Search
- Filter

---

Attendance

- Check In
- Check Out
- Attendance History

---

Leave Request

- Create Leave
- Approval
- Rejection

---

Reporting

- Attendance Report
- Export PDF
- Export Excel

---

# 13. Monitoring

Lakukan pemeriksaan:

- Application Log
- PHP Error Log
- Nginx Error Log
- Database Connection
- Response Time

Pastikan tidak terdapat Error Critical.

---

# 14. Backup

Sebelum deployment:

- Backup Database.
- Backup Source Code.
- Backup Storage.

Backup harus dapat digunakan untuk proses Rollback.

---

# 15. Rollback Procedure

Apabila deployment gagal:

1. Aktifkan Maintenance Mode.
2. Restore Source Code.
3. Restore Database.
4. Restore Storage.
5. Verifikasi aplikasi.
6. Nonaktifkan Maintenance Mode.

---

# 16. Activity Log

Catat aktivitas berikut.

- Deployment Started
- Migration Executed
- Cache Optimized
- Deployment Finished
- Deployment Failed (jika terjadi)

---

# 17. Deliverables

Task ini harus menghasilkan:

✅ Production Build

✅ Environment Configuration

✅ Optimized Application

✅ HTTPS Enabled

✅ Database Ready

✅ Production Validation

---

# 18. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Application dapat diakses.
- Login berhasil.
- Dashboard berhasil dimuat.
- Employee Module berjalan.
- Attendance Module berjalan.
- Leave Request Module berjalan.
- Reporting Module berjalan.
- Export PDF berhasil.
- Export Excel berhasil.
- HTTPS aktif.
- Tidak terdapat Error Critical.
- Log bersih dari Error utama.

---

# 19. Expected Output

Aplikasi berjalan pada lingkungan Production.

Seluruh fitur MVP dapat digunakan.

Performa memenuhi standar.

Tidak terdapat Error Critical.

Monitoring berjalan normal.

---

# 20. Constraints

AI TIDAK BOLEH:

- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Menambahkan fitur baru.
- Menghapus data Production tanpa instruksi.
- Menonaktifkan mekanisme keamanan aplikasi.

Deployment harus mengikuti:

```
docs/15_DEPLOYMENT.md
```

---

# 21. Definition of Done

Task dinyatakan selesai apabila:

- Deployment berhasil.
- HTTPS aktif.
- Database terkoneksi.
- Migration berhasil.
- Build Frontend berhasil.
- Authentication berjalan.
- Seluruh modul MVP berjalan.
- Tidak terdapat Error Critical.
- Monitoring berjalan normal.
- Aplikasi siap digunakan oleh pengguna.
