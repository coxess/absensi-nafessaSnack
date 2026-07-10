
# TASK-06 — Attendance Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-06

Priority:
High

Estimated Time:
4–6 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Attendance sesuai spesifikasi dokumentasi.

Task ini mencakup Check In, Check Out, Attendance History, Attendance Monitoring, Attendance Detail, validasi jam kerja, penentuan status kehadiran, serta perhitungan durasi kerja.

Implementasi harus menggunakan Service Layer dan Form Request.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

05_API_SPECIFICATION.md

09_ATTENDANCE.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Check In
- Check Out
- Attendance History
- Attendance Monitoring
- Attendance Detail
- Attendance Status
- Working Duration
- Attendance Service

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Leave Request
- Reporting
- Dashboard Widget
- Export
- Testing

---

# 5. Routes

Implementasikan Route berikut.

Employee

```
POST /attendance/check-in

POST /attendance/check-out

GET /attendance/history
```

Admin

```
GET /attendance

GET /attendance/{id}
```

Middleware

Employee

```
auth

role:employee
```

Admin

```
auth

role:admin
```

---

# 6. Check In

Implementasikan proses Check In.

Input

Tidak terdapat input dari pengguna.

Data menggunakan:

- Employee Login
- Server Time
- Work Schedule Aktif

---

Validation

- Employee sudah Login.
- Employee berstatus Active.
- Belum melakukan Check In hari ini.

---

Process

1. Ambil Employee Login.
2. Ambil Work Schedule aktif.
3. Ambil waktu server.
4. Validasi Attendance hari ini.
5. Tentukan Status Attendance.
6. Simpan Attendance.

---

Status

```
present
```

atau

```
late
```

ditentukan secara otomatis.

---

# 7. Check Out

Implementasikan proses Check Out.

Validation

- Employee sudah Check In.
- Belum Check Out.

---

Process

1. Ambil Attendance hari ini.
2. Simpan Check Out.
3. Hitung Working Duration.
4. Simpan perubahan.

---

Working Duration

```
Check Out

-

Check In
```

Disimpan dalam satuan menit.

---

# 8. Attendance Status

Implementasikan Status berikut.

```
present

late

leave

permission

absent
```

Status harus mengikuti Business Rules pada dokumen Attendance.

---

# 9. Attendance History

Implementasikan halaman Attendance History.

Kolom

- Date
- Check In
- Check Out
- Working Duration
- Status

Pagination

```
10 Data / Page
```

Filter

- Start Date
- End Date

Employee hanya dapat melihat data miliknya sendiri.

---

# 10. Attendance Monitoring

Implementasikan halaman Attendance Admin.

Kolom

- Employee Code
- Employee Name
- Attendance Date
- Check In
- Check Out
- Working Duration
- Status

---

Search

- Employee Code
- Employee Name

---

Filter

- Employee
- Status
- Start Date
- End Date

---

Sorting

```
Attendance Date DESC
```

---

Pagination

```
10 Data / Page
```

---

# 11. Attendance Detail

Implementasikan halaman Detail Attendance.

Informasi

- Employee
- Attendance Date
- Check In
- Check Out
- Working Duration
- Status
- Work Schedule

---

# 12. Form Request

Gunakan Laravel Form Request.

Minimal

```
CheckInRequest

CheckOutRequest
```

Controller tidak boleh melakukan validasi secara langsung.

---

# 13. Service Layer

Business Logic ditempatkan pada

```
AttendanceService
```

Service bertanggung jawab untuk:

- Check In
- Check Out
- Determine Status
- Calculate Working Duration
- Attendance History
- Attendance Monitoring
- Attendance Detail

Controller hanya menangani Request dan Response.

---

# 14. Views

Buat View berikut.

```
resources/views/attendance/

index.blade.php

history.blade.php

show.blade.php
```

Gunakan

```
layouts/app.blade.php
```

---

# 15. UI Components

Gunakan komponen sesuai UI Guidelines.

Minimal

- Check In Button
- Check Out Button
- Search
- Filter
- Table
- Badge
- Card
- Pagination
- Empty State

---

# 16. Empty State

Attendance History

```
No attendance records found.
```

Attendance Monitoring

```
No attendance data available.
```

---

# 17. Activity Log

Catat aktivitas berikut.

- Check In
- Check Out
- Attendance Correction oleh Admin

---

# 18. Deliverables

Task ini harus menghasilkan:

✅ Check In

✅ Check Out

✅ Attendance History

✅ Attendance Monitoring

✅ Attendance Detail

✅ AttendanceService

✅ Form Request

✅ Search

✅ Filter

✅ Pagination

---

# 19. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Employee berhasil Check In.
- Employee tidak dapat Check In dua kali.
- Employee berhasil Check Out.
- Employee tidak dapat Check Out sebelum Check In.
- Working Duration dihitung otomatis.
- Status Attendance ditentukan otomatis.
- Attendance History berjalan.
- Attendance Monitoring berjalan.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Activity Log berjalan.

---

# 20. Expected Output

Employee dapat:

- Check In.
- Check Out.
- Melihat Attendance History.

Admin dapat:

- Melihat seluruh Attendance.
- Mencari Attendance.
- Melakukan Filter.
- Melihat Detail Attendance.

Tidak terdapat Error.

---

# 21. Constraints

AI TIDAK BOLEH:

- Mengimplementasikan Leave Request.
- Mengimplementasikan Reporting.
- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Mengubah Dashboard.

Seluruh implementasi harus mengikuti:

```
docs/09_ATTENDANCE.md
```

---

# 22. Definition of Done

Task dinyatakan selesai apabila:

- Check In berjalan.
- Check Out berjalan.
- Working Duration dihitung otomatis.
- Status Attendance ditentukan otomatis.
- Attendance History berjalan.
- Attendance Monitoring berjalan.
- Attendance Detail berjalan.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Menggunakan Form Request.
- Menggunakan Service Layer.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-07-Leave-Request.
