
# TASK-01 — Project Setup

Project:
Nafessa Attendance System

Task ID:
TASK-01

Priority:
High

Estimated Time:
30–60 Minutes

Status:
Ready

---

# 1. Objective

Menyiapkan fondasi proyek Laravel yang siap digunakan untuk pengembangan seluruh modul aplikasi.

Task ini hanya berfokus pada inisialisasi project, konfigurasi environment, instalasi dependency, authentication, dan struktur project.

Task ini **tidak** mengimplementasikan business logic maupun fitur aplikasi.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

00_PROJECT_OVERVIEW.md

01_PROJECT_CONVENTIONS.md

02_PRODUCT_REQUIREMENTS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

05_API_SPECIFICATION.md

12_PROJECT_STRUCTURE.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Membuat Project Laravel 12.
- Menginstall Laravel Breeze.
- Menginstall Tailwind CSS.
- Mengkonfigurasi Database MySQL.
- Mengkonfigurasi Environment.
- Membuat struktur folder sesuai Project Structure.
- Menjalankan aplikasi tanpa error.

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Migration Database
- Seeder
- Factory
- CRUD Employee
- Attendance
- Leave Request
- Reporting
- Dashboard
- Business Logic
- API
- Unit Test
- Feature Test

---

# 5. Technology Stack

Framework

```
Laravel 12
```

Frontend

```
Blade

Tailwind CSS

Alpine.js
```

Authentication

```
Laravel Breeze
```

Database

```
MySQL 8+
```

PHP

```
8.3+
```

---

# 6. Prerequisites

Pastikan environment memiliki:

- PHP 8.3+
- Composer
- Node.js LTS
- NPM
- MySQL 8+
- Git

---

# 7. Project Initialization

Buat project baru menggunakan Laravel.

Nama project:

```
nafessa-attendance-system
```

---

Install dependency.

```
composer install
```

---

Install Frontend dependency.

```
npm install
```

---

Generate Application Key.

```
php artisan key:generate
```

---

# 8. Authentication

Install Laravel Breeze.

Gunakan:

```
Blade
```

Authentication yang harus tersedia:

- Login
- Logout

Jangan mengubah struktur bawaan Breeze kecuali diperlukan untuk mengikuti Project Structure.

---

# 9. Database Configuration

Konfigurasi file:

```
.env
```

Database:

```
MySQL
```

Konfigurasi minimal:

```
DB_CONNECTION

DB_HOST

DB_PORT

DB_DATABASE

DB_USERNAME

DB_PASSWORD
```

Belum menjalankan migration aplikasi.

---

# 10. Timezone

Konfigurasi:

```
Asia/Jakarta
```

Pastikan:

```
config/app.php
```

menggunakan timezone tersebut.

---

# 11. Localization

Locale

```
id
```

Fallback Locale

```
en
```

---

# 12. Project Structure

Pastikan struktur berikut tersedia.

```
app/

Controllers

Middleware

Models

Services

Requests

Policies

Exceptions

Helpers

resources/

views/

layouts/

components/

dashboard/

employees/

attendance/

leave/

reports/

profile/
```

Apabila folder belum tersedia maka buat folder kosong.

---

# 13. Layout Preparation

Buat layout utama.

```
layouts/app.blade.php
```

Buat layout guest.

```
layouts/guest.blade.php
```

Belum perlu membuat desain akhir.

---

# 14. Git Configuration

Inisialisasi Git Repository apabila belum tersedia.

Pastikan file berikut tidak ikut di-commit.

```
.env

vendor/

node_modules/
```

---

# 15. Coding Standard

Seluruh source code wajib mengikuti:

- PSR-12
- SOLID
- DRY
- KISS

---

# 16. Deliverables

Setelah Task selesai project harus memiliki:

✅ Laravel 12

✅ Laravel Breeze

✅ Blade

✅ Tailwind CSS

✅ Alpine.js

✅ Database Configuration

✅ Folder Structure

✅ Login

✅ Logout

✅ Project dapat dijalankan

---

# 17. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Laravel berhasil di-install.
- Composer dependency berhasil.
- NPM dependency berhasil.
- Breeze berhasil.
- Login dapat dibuka.
- Logout berjalan.
- Tidak terdapat Error.
- APP_KEY berhasil dibuat.
- .env berhasil dikonfigurasi.
- Database berhasil dikonfigurasi.

---

# 18. Expected Output

Project dapat dijalankan menggunakan:

```
php artisan serve
```

Halaman Login tampil.

Authentication berjalan.

Tidak terdapat Error.

Belum terdapat fitur Employee.

Belum terdapat Attendance.

Belum terdapat Reporting.

Belum terdapat Business Logic.

---

# 19. Constraints

AI TIDAK BOLEH:

- Membuat Migration.
- Membuat Seeder.
- Membuat Factory.
- Membuat API.
- Membuat CRUD.
- Membuat Dashboard.
- Mengubah Business Rules.
- Mengubah Database Design.
- Mengubah Project Structure.

AI hanya menyiapkan fondasi proyek.

---

# 20. Definition of Done

Task dinyatakan selesai apabila:

- Project Laravel berhasil dibuat.
- Laravel Breeze berhasil di-install.
- Tailwind CSS berhasil digunakan.
- Authentication berjalan.
- Struktur folder sesuai dokumentasi.
- Environment berhasil dikonfigurasi.
- Project dapat dijalankan tanpa Error.
- Siap melanjutkan ke TASK-02-Database.
