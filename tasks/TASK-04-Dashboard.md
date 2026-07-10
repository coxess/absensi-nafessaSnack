
# TASK-04 — Dashboard Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-04

Priority:
High

Estimated Time:
3–5 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Dashboard sesuai spesifikasi dokumentasi.

Task ini mencakup Dashboard Admin dan Dashboard Employee beserta seluruh widget, summary, quick actions, dan data monitoring.

Implementasi harus mengikuti seluruh Business Rules yang telah ditetapkan.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

05_API_SPECIFICATION.md

07_DASHBOARD.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Dashboard Admin
- Dashboard Employee
- Summary Cards
- Recent Attendance
- Pending Leave Requests
- Quick Actions
- Dashboard Services

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Employee CRUD
- Attendance Module
- Leave Request Module
- Reporting Module
- Export
- Testing

---

# 5. Dashboard Routing

Implementasikan route berikut.

```
GET /dashboard
```

Dashboard harus otomatis menampilkan halaman sesuai Role pengguna.

Admin

↓

Admin Dashboard

Employee

↓

Employee Dashboard

---

# 6. Dashboard Authorization

Dashboard hanya dapat diakses oleh pengguna yang telah Login.

Admin hanya dapat mengakses Dashboard Admin.

Employee hanya dapat mengakses Dashboard Employee.

Seluruh Route menggunakan Middleware:

```
auth
```

---

# 7. Admin Dashboard

Implementasikan Dashboard Admin sesuai dokumen.

Widget yang wajib tersedia.

## Summary Cards

- Total Employees
- Present Today
- Late Today
- Leave Today
- Permission Today
- Absent Today

---

## Recent Attendance

Menampilkan:

- Employee Name
- Check In
- Check Out
- Status

Jumlah data:

```
10 Records
```

Urutan:

```
Newest First
```

---

## Pending Leave Requests

Menampilkan:

- Employee Name
- Leave Date
- Type
- Status

Jumlah data:

```
10 Records
```

Status:

```
pending
```

---

## Quick Actions

Tampilkan shortcut menuju:

- Employees
- Attendance
- Leave Requests
- Reports
- Work Schedule

Quick Action belum perlu mengimplementasikan modul tujuan.

---

# 8. Employee Dashboard

Implementasikan Dashboard Employee.

Komponen wajib.

## Attendance Status

Menampilkan:

- Check In Time
- Check Out Time
- Attendance Status

---

## Work Schedule

Menampilkan:

- Check In Time
- Check Out Time
- Late Tolerance

---

## Recent Attendance

Menampilkan:

10 riwayat Attendance terakhir milik Employee.

Kolom:

- Date
- Check In
- Check Out
- Status

---

## My Leave Requests

Menampilkan:

- Leave Date
- Type
- Status

Jumlah:

```
10 Records
```

---

## Quick Actions

Tampilkan:

- Check In
- Check Out
- Attendance History
- Leave Request
- Profile

---

# 9. Data Source

Dashboard menggunakan tabel berikut.

```
employees

attendance_records

leave_requests

work_schedules
```

Gunakan Eloquent Relationship.

Tidak menggunakan Raw SQL.

---

# 10. Service Layer

Business Logic ditempatkan pada:

```
DashboardService
```

Service bertanggung jawab untuk:

- Mengambil Summary
- Mengambil Attendance Summary
- Mengambil Recent Attendance
- Mengambil Pending Leave
- Mengambil Work Schedule
- Mengambil Employee Dashboard Data

Controller hanya menangani Request dan Response.

---

# 11. Query Requirements

Gunakan:

- Eloquent ORM
- Eager Loading
- Pagination apabila diperlukan

Hindari:

- N+1 Query
- Duplicate Query
- Raw SQL

---

# 12. Views

Buat View berikut.

```
resources/views/dashboard/

admin.blade.php

employee.blade.php
```

Gunakan:

```
layouts/app.blade.php
```

---

# 13. UI Components

Gunakan komponen sesuai UI Guidelines.

Komponen minimal:

- Summary Card
- Badge
- Table
- Button
- Card
- Empty State

---

# 14. Empty State

Jika tidak terdapat data.

Recent Attendance

```
No attendance records found.
```

---

Pending Leave

```
No pending leave requests.
```

---

Attendance History

```
No attendance history available.
```

---

# 15. Performance Requirements

Dashboard harus memenuhi:

- Response < 2 Detik
- Maksimal 10 data Recent Attendance
- Maksimal 10 Pending Leave
- Query menggunakan Index
- Menggunakan Eager Loading

---

# 16. Deliverables

Task ini harus menghasilkan:

✅ Dashboard Admin

✅ Dashboard Employee

✅ DashboardService

✅ Summary Cards

✅ Recent Attendance

✅ Pending Leave

✅ Attendance Status

✅ Work Schedule

✅ Quick Actions

---

# 17. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Admin melihat Dashboard Admin.
- Employee melihat Dashboard Employee.
- Widget Summary tampil.
- Recent Attendance tampil.
- Pending Leave tampil.
- Work Schedule tampil.
- Attendance Status tampil.
- Quick Action tampil.
- Tidak terdapat Error.

---

# 18. Expected Output

Dashboard berjalan sepenuhnya.

Role otomatis menentukan Dashboard.

Data Dashboard berasal dari database.

Dashboard mengikuti UI Guidelines.

Belum terdapat:

- Employee CRUD
- Attendance Module
- Leave Request Module
- Reporting Module

---

# 19. Constraints

AI TIDAK BOLEH:

- Mengimplementasikan CRUD Employee.
- Mengimplementasikan Attendance.
- Mengimplementasikan Leave Request.
- Mengimplementasikan Reporting.
- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.

Seluruh implementasi harus mengikuti:

```
docs/07_DASHBOARD.md
```

---

# 20. Definition of Done

Task dinyatakan selesai apabila:

- Dashboard Admin berjalan.
- Dashboard Employee berjalan.
- Summary Cards tampil.
- Recent Attendance tampil.
- Pending Leave tampil.
- Work Schedule tampil.
- Attendance Status tampil.
- Dashboard menggunakan Service Layer.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-05-Employee-Management.
