
# Project Conventions

> Dokumen ini mendefinisikan standar implementasi yang wajib diikuti selama pengembangan Aplikasi Absensi UMKM Nafessa Snack.
>
> Semua implementasi oleh developer maupun AI (Codex, ChatGPT, Cursor, Claude Code, dll) wajib mengikuti konvensi berikut.

---

# General Principles

Seluruh kode harus mengikuti prinsip:

- Clean Code
- SOLID Principle
- DRY (Don't Repeat Yourself)
- KISS (Keep It Simple)
- Separation of Concerns
- MVC Pattern
- PSR-12 Coding Standard (Laravel)

---

# Naming Convention

## Database

Semua nama tabel menggunakan bentuk jamak.

Contoh:

```
users
employees
attendance_records
leave_requests
work_schedules
```

Primary key

```
id
```

Foreign key

```
employee_id
user_id
schedule_id
```

Timestamp

```
created_at
updated_at
deleted_at
```

---

## Model

Menggunakan bentuk singular.

Contoh

```
User
Employee
AttendanceRecord
LeaveRequest
WorkSchedule
```

---

## Controller

Menggunakan suffix Controller.

```
AuthController
AttendanceController
EmployeeController
LeaveController
ReportController
```

---

## Route

Menggunakan RESTful Convention.

Contoh

```
/login

/logout

/dashboard

/employees

/attendance

/leave-requests

/reports
```

---

## Variable

Gunakan camelCase.

```
employeeName

attendanceStatus

checkInTime
```

---

## Constant

Gunakan UPPER_CASE.

```
MAX_LOGIN_ATTEMPTS

DEFAULT_WORKING_HOURS
```

---

# Database Convention

Semua tabel harus memiliki:

```
id

created_at

updated_at
```

Soft delete digunakan hanya jika diperlukan.

```
deleted_at
```

---

# Status Convention

## Attendance Status

```
present

late

absent

leave

permission
```

Jangan menggunakan

```
hadir

izin

cuti
```

di database.

Gunakan Bahasa Inggris agar konsisten.

---

## Leave Request Status

```
pending

approved

rejected
```

---

## Employee Status

```
active

inactive
```

---

# Date & Time Convention

Timezone

```
Asia/Jakarta
```

Format penyimpanan database

```
YYYY-MM-DD HH:mm:ss
```

Format tampilan

Tanggal

```
DD MMM YYYY
```

Contoh

```
10 July 2026
```

Jam

```
08:15
```

---

# Validation Rules

Semua request wajib divalidasi.

Contoh

Employee

Nama

```
required

string

max:100
```

Username

```
required

unique

max:50
```

Password

```
required

min:8
```

---

# API Response Standard

Success

```json
{
  "success": true,
  "message": "Attendance recorded successfully.",
  "data": {}
}
```

Error

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {}
}
```

---

# HTTP Status Code

Success

```
200
```

Created

```
201
```

Validation Error

```
422
```

Unauthorized

```
401
```

Forbidden

```
403
```

Not Found

```
404
```

Server Error

```
500
```

---

# Authentication

Menggunakan Laravel Breeze.

Password wajib di-hash menggunakan

```
bcrypt
```

Session Authentication digunakan untuk Web.

---

# Authorization

Role

```
admin

employee
```

Middleware

```
auth

role:admin

role:employee
```

---

# Business Logic

Controller hanya menangani:

- Request
- Validation
- Response

Business Logic ditempatkan pada:

```
Services
```

Apabila logic sederhana masih diperbolehkan langsung di Controller.

---

# Logging

Gunakan Laravel Log untuk:

- Login gagal
- Error Server
- Exception

---

# Security

Semua form wajib memiliki:

- CSRF Protection

Semua query menggunakan:

- Eloquent ORM

Tidak diperbolehkan menggunakan Raw SQL kecuali diperlukan.

---

# UI Convention

Framework

```
Tailwind CSS
```

Component

- Card
- Table
- Modal
- Badge
- Toast

Semua halaman menggunakan layout yang sama.

---

# Pagination

Default

```
10 items/page
```

---

# Search

Search menggunakan keyword.

Tidak menggunakan filter yang kompleks pada MVP.

---

# File Upload

Format

```
jpg

jpeg

png

pdf
```

Ukuran maksimal

```
2 MB
```

---

# Coding Rules

AI tidak diperbolehkan:

❌ Mengubah database tanpa instruksi.

❌ Menghapus migration lama.

❌ Mengubah Business Rule.

❌ Mengganti nama tabel.

❌ Mengubah struktur API.

---

# AI Instructions

Saat mengimplementasikan fitur:

1. Selalu baca Project Overview.
2. Selalu baca Business Rules.
3. Selalu baca Database Design.
4. Jangan membuat asumsi baru.
5. Jika ada requirement yang ambigu, tandai dengan TODO daripada membuat implementasi sendiri.
6. Jangan mengubah modul lain yang tidak berkaitan.
7. Seluruh kode harus siap production.
