
# Project Structure

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan struktur proyek, standar organisasi source code, pembagian tanggung jawab setiap layer, serta aturan implementasi yang wajib diikuti selama pengembangan aplikasi.

Seluruh implementasi wajib mengikuti struktur yang dijelaskan pada dokumen ini.

---

# 2. Technology Stack

## Backend

Laravel 12

---

## Frontend

Blade

Tailwind CSS

Alpine.js

---

## Database

MySQL 8+

---

## Authentication

Laravel Breeze

---

## ORM

Eloquent ORM

---

## Package Manager

Composer

NPM

---

# 3. Architecture

Aplikasi menggunakan arsitektur MVC (Model-View-Controller) dengan pemisahan Business Logic ke dalam Service Layer.

```text
Browser

↓

Routes

↓

Middleware

↓

Controller

↓

Service

↓

Model

↓

Database
```

---

# 4. Project Folder Structure

```text
app/

├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│
├── Models/
│
├── Services/
│
├── Providers/
│
├── Policies/
│
├── Exceptions/
│
└── Helpers/

bootstrap/

config/

database/
│
├── factories/
├── migrations/
└── seeders/

public/

resources/
│
├── css/
├── js/
├── views/
│
│   ├── layouts/
│   ├── auth/
│   ├── dashboard/
│   ├── employees/
│   ├── attendance/
│   ├── leave/
│   ├── reports/
│   └── profile/

routes/

storage/

tests/

vendor/
```

---

# 5. Controllers

Controller hanya bertanggung jawab untuk:

- Menerima Request
- Validasi menggunakan Form Request
- Memanggil Service
- Mengembalikan Response

Controller tidak boleh berisi Business Logic yang kompleks.

---

# 6. Services

Business Logic ditempatkan pada Service.

Contoh

```text
EmployeeService

AttendanceService

LeaveService

ReportService

DashboardService

AuthenticationService
```

Service bertanggung jawab untuk:

- Business Rule
- Perhitungan
- Validasi lanjutan
- Integrasi antar Model

---

# 7. Models

Setiap tabel memiliki satu Model.

```text
User

Employee

AttendanceRecord

LeaveRequest

WorkSchedule
```

Model bertanggung jawab untuk:

- Relationship
- Accessor
- Mutator
- Scope
- Casting

Model tidak boleh berisi Business Logic yang kompleks.

---

# 8. Form Request

Seluruh validasi menggunakan Laravel Form Request.

Contoh

```text
StoreEmployeeRequest

UpdateEmployeeRequest

StoreAttendanceRequest

StoreLeaveRequest

UpdateProfileRequest
```

Controller tidak melakukan validasi secara langsung.

---

# 9. Middleware

Middleware digunakan untuk:

- Authentication
- Authorization
- Role Checking

Middleware yang digunakan

```text
auth

guest

role:admin

role:employee
```

---

# 10. Routes

Route dipisahkan berdasarkan modul.

```text
web.php

auth.php
```

Seluruh Route menggunakan penamaan RESTful.

Contoh

```text
GET /employees

POST /employees

PUT /employees/{id}

DELETE /employees/{id}
```

---

# 11. Views

Views dipisahkan berdasarkan modul.

```text
resources/views/

auth/

dashboard/

employees/

attendance/

leave/

reports/

profile/

layouts/

components/
```

---

# 12. Blade Components

Gunakan Blade Component untuk komponen yang digunakan berulang.

Contoh

```text
Button

Card

Modal

Badge

Table

Pagination

Alert

Input

Select
```

---

# 13. Naming Convention

## Model

Singular

```text
Employee
```

---

## Controller

```text
EmployeeController
```

---

## Service

```text
EmployeeService
```

---

## Request

```text
StoreEmployeeRequest
```

---

## View

```text
index.blade.php

create.blade.php

edit.blade.php

show.blade.php
```

---

# 14. Resource Structure

Contoh struktur modul Employee.

```text
employees/

index.blade.php

create.blade.php

edit.blade.php

show.blade.php

_form.blade.php
```

---

# 15. Layout Structure

```text
layouts/

app.blade.php

guest.blade.php

navigation.blade.php

sidebar.blade.php

header.blade.php

footer.blade.php
```

---

# 16. Configuration

Environment menggunakan

```text
.env
```

Konfigurasi yang wajib digunakan

- APP_NAME
- APP_URL
- APP_ENV
- APP_DEBUG
- DB_CONNECTION
- DB_HOST
- DB_PORT
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD
- APP_TIMEZONE

---

# 17. Logging

Gunakan Laravel Logging.

Seluruh Exception harus dicatat.

Contoh

- Login gagal
- Error Database
- Exception
- Approval Error

---

# 18. Error Handling

Seluruh Exception menggunakan Laravel Exception Handler.

User hanya melihat pesan yang sesuai.

Stack Trace tidak boleh ditampilkan pada Production.

---

# 19. Coding Standards

Seluruh source code mengikuti:

- PSR-12
- SOLID
- DRY
- KISS

Tidak diperbolehkan:

- Hardcoded Value
- Duplicate Code
- Query di View
- Business Logic di Blade

---

# 20. Database Access

Seluruh akses database menggunakan:

- Eloquent ORM
- Query Builder bila diperlukan

Raw SQL hanya diperbolehkan apabila benar-benar dibutuhkan untuk optimasi.

---

# 21. Security

Seluruh Form menggunakan:

- CSRF Protection

Seluruh Password:

- bcrypt

Seluruh Route:

- Authentication
- Authorization

---

# 22. Performance

Gunakan:

- Pagination
- Eager Loading
- Lazy Collection bila diperlukan
- Index Database
- Caching apabila diperlukan pada pengembangan selanjutnya

Hindari:

- N+1 Query
- Query berulang
- Load seluruh data tanpa Pagination

---

# 23. Testing Structure

```text
tests/

Feature/

Unit/
```

Feature Test

- Authentication
- Employee
- Attendance
- Leave
- Report

Unit Test

- Service
- Helper
- Utility

---

# 24. Deployment Structure

Development

```text
Local

Laravel Herd / XAMPP
```

Production

```text
Apache

Nginx
```

---

# 25. Git Structure

Branch

```text
main

develop

feature/*
```

Contoh

```text
feature/authentication

feature/attendance

feature/report
```

---

# 26. Commit Convention

Format

```text
type(scope): description
```

Contoh

```text
feat(auth): implement login

feat(employee): create CRUD employee

fix(attendance): fix duplicate check-in

refactor(report): optimize attendance query

docs(api): update attendance endpoint
```

---

# 27. Definition of Done

Suatu modul dianggap selesai apabila:

- Requirement telah terpenuhi.
- Business Rule telah diterapkan.
- Validasi lengkap.
- Tidak terdapat Error.
- Mengikuti Coding Standard.
- Tidak mengubah modul lain.
- Siap dilakukan Testing.

---

# 28. AI Implementation Rules

Saat mengimplementasikan modul, AI wajib:

- Mengikuti seluruh dokumen pada folder `docs/`.
- Tidak mengubah struktur database tanpa instruksi.
- Tidak mengubah Business Rules tanpa instruksi.
- Tidak mengubah API Contract tanpa instruksi.
- Menghasilkan kode yang bersih, modular, dan mudah dipelihara.
- Menggunakan Service Layer untuk Business Logic.
- Menggunakan Form Request untuk seluruh validasi.
- Menjaga konsistensi struktur proyek pada setiap implementasi.
