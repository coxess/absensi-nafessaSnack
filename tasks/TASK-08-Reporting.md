
# TASK-08 — Reporting Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-08

Priority:
High

Estimated Time:
4–6 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Reporting sesuai spesifikasi dokumentasi.

Task ini mencakup Attendance Report, Daily Report, Monthly Report, Employee Report, Filtering, Searching, Export PDF, Export Excel, serta Summary Report.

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

11_REPORTING.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Attendance Report
- Daily Report
- Monthly Report
- Employee Report
- Search
- Filter
- Export PDF
- Export Excel
- Report Summary
- Reporting Service

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Dashboard
- Attendance
- Leave Request
- Authentication
- Deployment
- Testing

---

# 5. Routes

Implementasikan Route berikut.

```
GET /reports

GET /reports/attendance

GET /reports/daily

GET /reports/monthly

GET /reports/employee/{id}

GET /reports/attendance/export/pdf

GET /reports/attendance/export/excel
```

Seluruh Route hanya dapat diakses oleh Admin.

Middleware

```
auth

role:admin
```

---

# 6. Attendance Report

Implementasikan halaman Attendance Report.

Kolom

- Attendance Date
- Employee Code
- Employee Name
- Position
- Check In
- Check Out
- Working Duration
- Status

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

# 7. Daily Report

Implementasikan laporan harian.

Output

- Total Employees
- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

Gunakan tanggal yang dipilih oleh Admin.

---

# 8. Monthly Report

Implementasikan laporan bulanan.

Output per Employee

- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

Perhitungan harus berdasarkan data Attendance pada bulan yang dipilih.

---

# 9. Employee Report

Implementasikan laporan berdasarkan Employee.

Kolom

- Attendance Date
- Check In
- Check Out
- Working Duration
- Status

Filter berdasarkan Employee yang dipilih.

---

# 10. Search

Implementasikan Search berdasarkan:

- Employee Code
- Employee Name

Gunakan Partial Matching.

---

# 11. Filter

Implementasikan Filter berikut.

Employee

Status

```
present

late

leave

permission

absent
```

Start Date

End Date

Filter dapat digunakan secara bersamaan.

---

# 12. Report Summary

Tampilkan Summary Card.

- Total Employees
- Total Attendance
- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

Summary harus mengikuti Filter yang sedang aktif.

---

# 13. Export PDF

Implementasikan Export PDF.

Endpoint

```
GET /reports/attendance/export/pdf
```

Nama File

```
attendance-report-yyyy-mm-dd.pdf
```

Isi file harus mengikuti Filter yang sedang digunakan.

---

# 14. Export Excel

Implementasikan Export Excel.

Endpoint

```
GET /reports/attendance/export/excel
```

Nama File

```
attendance-report-yyyy-mm-dd.xlsx
```

Isi file harus mengikuti Filter yang sedang digunakan.

---

# 15. Service Layer

Business Logic ditempatkan pada

```
ReportService
```

Service bertanggung jawab untuk:

- Attendance Report
- Daily Report
- Monthly Report
- Employee Report
- Summary Calculation
- Export PDF
- Export Excel
- Search
- Filter

Controller hanya menangani Request dan Response.

---

# 16. Views

Buat View berikut.

```
resources/views/reports/

index.blade.php

daily.blade.php

monthly.blade.php

employee.blade.php
```

Gunakan

```
layouts/app.blade.php
```

---

# 17. UI Components

Gunakan komponen sesuai UI Guidelines.

Minimal

- Search Box
- Employee Filter
- Status Filter
- Date Range Picker
- Summary Cards
- Table
- Badge
- Pagination
- Export PDF Button
- Export Excel Button
- Empty State

---

# 18. Empty State

Attendance Report

```
No attendance records found.
```

Daily Report

```
No attendance data available.
```

Monthly Report

```
No attendance data available.
```

---

# 19. Performance Requirements

Report harus memenuhi:

- Response Time < 3 Detik.
- Menggunakan Pagination.
- Menggunakan Eager Loading.
- Menggunakan Database Index.
- Menghindari N+1 Query.
- Export tetap stabil pada data berjumlah besar.

---

# 20. Activity Log

Catat aktivitas berikut.

- Generate Attendance Report
- Generate Daily Report
- Generate Monthly Report
- Export PDF
- Export Excel

---

# 21. Deliverables

Task ini harus menghasilkan:

✅ Attendance Report

✅ Daily Report

✅ Monthly Report

✅ Employee Report

✅ Search

✅ Filter

✅ Report Summary

✅ Export PDF

✅ Export Excel

✅ ReportService

---

# 22. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Attendance Report tampil.
- Daily Report tampil.
- Monthly Report tampil.
- Employee Report tampil.
- Search berjalan.
- Filter berjalan.
- Summary mengikuti Filter.
- Export PDF berhasil.
- Export Excel berhasil.
- Pagination berjalan.
- Activity Log berjalan.

---

# 23. Expected Output

Admin dapat:

- Melihat seluruh laporan.
- Melakukan pencarian.
- Melakukan filtering.
- Melihat Summary.
- Mengunduh PDF.
- Mengunduh Excel.

Employee tidak dapat mengakses modul Reporting.

Tidak terdapat Error.

---

# 24. Constraints

AI TIDAK BOLEH:

- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Mengubah Dashboard.
- Mengimplementasikan fitur di luar Reporting Module.

Seluruh implementasi harus mengikuti:

```
docs/11_REPORTING.md
```

---

# 25. Definition of Done

Task dinyatakan selesai apabila:

- Attendance Report berjalan.
- Daily Report berjalan.
- Monthly Report berjalan.
- Employee Report berjalan.
- Search berjalan.
- Filter berjalan.
- Summary Report berjalan.
- Export PDF berjalan.
- Export Excel berjalan.
- Menggunakan Form Request apabila diperlukan.
- Menggunakan Service Layer.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-09-Testing.
