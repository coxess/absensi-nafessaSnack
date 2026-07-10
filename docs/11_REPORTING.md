
# Reporting Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan spesifikasi modul Reporting pada Aplikasi Absensi UMKM Nafessa Snack.

Modul ini digunakan untuk menghasilkan laporan kehadiran karyawan berdasarkan data absensi yang tersimpan pada sistem.

Seluruh implementasi Reporting wajib mengacu pada dokumen ini.

---

# 2. Module Overview

Reporting Module bertanggung jawab untuk:

- Menampilkan Laporan Absensi
- Filtering Data
- Searching Data
- Export PDF
- Export Excel
- Rekap Kehadiran
- Monitoring Kehadiran

---

# 3. User Story

## REP-001

Sebagai Admin saya ingin melihat laporan absensi sehingga dapat memonitor kehadiran seluruh karyawan.

---

## REP-002

Sebagai Admin saya ingin memfilter laporan berdasarkan periode tertentu.

---

## REP-003

Sebagai Admin saya ingin mengekspor laporan sehingga dapat digunakan sebagai dokumentasi.

---

## REP-004

Sebagai Admin saya ingin mencari data absensi berdasarkan nama karyawan.

---

# 4. Report Flow

```text
Admin Login

↓

Dashboard

↓

Reporting Module

↓

Select Filter

↓

Generate Report

↓

Display Result

↓

Export PDF / Excel
```

---

# 5. Features

Reporting Module terdiri dari:

- Attendance Report
- Daily Report
- Monthly Report
- Employee Report
- Search
- Filter
- Export PDF
- Export Excel

---

# 6. Attendance Report

## Purpose

Menampilkan seluruh data absensi berdasarkan filter yang dipilih.

---

## Actor

Admin

---

## Columns

| Column           |
| ---------------- |
| Attendance Date  |
| Employee Code    |
| Employee Name    |
| Position         |
| Check In         |
| Check Out        |
| Working Duration |
| Status           |

---

## Default Sorting

```
Attendance Date DESC
```

---

## Pagination

```
10 Data / Page
```

---

# 7. Report Filter

Admin dapat melakukan filter berdasarkan:

- Employee
- Status
- Start Date
- End Date

---

## Employee

Menampilkan data satu karyawan.

---

## Status

Allowed Value

```
present

late

leave

permission

absent
```

---

## Date Range

Filter berdasarkan:

- Start Date
- End Date

---

# 8. Search

Pencarian berdasarkan:

- Employee Code
- Employee Name

Search bersifat Partial Matching.

---

# 9. Daily Report

Menampilkan seluruh absensi pada satu hari tertentu.

---

## Output

- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

---

# 10. Monthly Report

Menampilkan rekap absensi satu bulan.

---

## Output

Per Employee

- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

---

# 11. Employee Report

Menampilkan riwayat absensi berdasarkan Employee.

---

## Output

- Attendance Date
- Check In
- Check Out
- Working Duration
- Status

---

# 12. Report Summary

Dashboard laporan menampilkan:

- Total Employees
- Total Attendance
- Total Present
- Total Late
- Total Leave
- Total Permission
- Total Absent

---

# 13. Export PDF

## Endpoint

```
GET /reports/attendance/export/pdf
```

---

## Output

PDF

---

## File Name

```
attendance-report-yyyy-mm-dd.pdf
```

---

# 14. Export Excel

## Endpoint

```
GET /reports/attendance/export/excel
```

---

## Output

Excel (.xlsx)

---

## File Name

```
attendance-report-yyyy-mm-dd.xlsx
```

---

# 15. Business Rules

- Hanya Admin yang dapat mengakses Reporting Module.
- Report menggunakan data Attendance terbaru.
- Report menggunakan waktu server.
- Export mengikuti filter yang sedang digunakan.
- Data yang diekspor harus sama dengan data yang ditampilkan pada halaman laporan.

---

# 16. Database Tables

## attendance_records

Digunakan sebagai sumber utama laporan.

---

## employees

Digunakan untuk informasi karyawan.

---

## work_schedules

Digunakan sebagai referensi jadwal kerja.

---

## leave_requests

Digunakan untuk menentukan status Leave dan Permission.

---

# 17. API Endpoints

## Attendance Report

```
GET /reports/attendance
```

---

## Daily Report

```
GET /reports/daily
```

---

## Monthly Report

```
GET /reports/monthly
```

---

## Employee Report

```
GET /reports/employee/{id}
```

---

## Export PDF

```
GET /reports/attendance/export/pdf
```

---

## Export Excel

```
GET /reports/attendance/export/excel
```

---

# 18. Activity Diagram

```text
Admin

↓

Reporting

↓

Select Filter

↓

Generate Report

↓

View Report

↓

Export PDF / Excel
```

---

# 19. Sequence Diagram

```mermaid
sequenceDiagram

participant Admin
participant Browser
participant Server
participant Database

Admin->>Browser: Open Report Page

Browser->>Server: Request Report

Server->>Database: Query Attendance

Database-->>Server: Attendance Data

Server-->>Browser: Display Report

Admin->>Browser: Export PDF / Excel

Browser->>Server: Export Request

Server-->>Browser: Download File
```

---

# 20. UI Specification

## Components

- Employee Filter
- Status Filter
- Date Range Picker
- Search Box
- Generate Button
- Export PDF Button
- Export Excel Button
- Summary Cards
- Report Table
- Pagination

---

## Summary Cards

- Total Employees
- Present
- Late
- Leave
- Permission
- Absent

---

## Report Table

Columns

- Date
- Employee Code
- Employee Name
- Position
- Check In
- Check Out
- Working Duration
- Status

---

# 21. Performance Requirements

- Response Time < 2 detik.
- Pagination wajib digunakan.
- Query menggunakan Index.
- Menggunakan Eager Loading.
- Menghindari N+1 Query.
- Export harus tetap stabil untuk data dalam jumlah besar.

---

# 22. Security Requirements

- Hanya Admin yang dapat mengakses Reporting Module.
- Seluruh request wajib melalui Authentication.
- Seluruh endpoint menggunakan Middleware Role Admin.
- Employee tidak dapat mengakses laporan.
- Export hanya dapat dilakukan oleh Admin.
- Seluruh aktivitas Export dicatat dalam Activity Log.

---

# 23. Acceptance Criteria

## Reporting

- Admin dapat melihat seluruh laporan.
- Admin dapat melakukan pencarian.
- Admin dapat melakukan filtering.
- Admin dapat melihat rekap harian.
- Admin dapat melihat rekap bulanan.
- Data yang ditampilkan sesuai dengan database.

---

## Export

- Admin dapat mengekspor PDF.
- Admin dapat mengekspor Excel.
- File berhasil diunduh.
- Isi file sesuai dengan filter yang dipilih.
- Nama file mengikuti standar sistem.

---

# 24. Future Enhancement

- Grafik Kehadiran.
- Grafik Bulanan.
- Grafik Tahunan.
- Export CSV.
- Scheduled Report.
- Email Report Otomatis.
- Dashboard Analytics.
- Prediksi Kehadiran.
- Integrasi Business Intelligence (BI).
- Audit Report.
