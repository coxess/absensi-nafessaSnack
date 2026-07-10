
# Attendance Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan spesifikasi modul Attendance pada Aplikasi Absensi UMKM Nafessa Snack.

Modul ini digunakan untuk mencatat kehadiran karyawan melalui proses Check In dan Check Out, melakukan validasi jam kerja, menentukan status kehadiran, serta menyediakan riwayat absensi.

Seluruh implementasi Attendance wajib mengacu pada dokumen ini.

---

# 2. Module Overview

Attendance Module bertanggung jawab untuk:

- Check In
- Check Out
- Validasi Jam Kerja
- Perhitungan Status Kehadiran
- Perhitungan Durasi Kerja
- Riwayat Absensi
- Monitoring Absensi

---

# 3. User Story

## ATT-001

Sebagai Employee saya ingin melakukan Check In sehingga kehadiran saya tercatat.

---

## ATT-002

Sebagai Employee saya ingin melakukan Check Out sehingga jam pulang saya tercatat.

---

## ATT-003

Sebagai Employee saya ingin melihat riwayat absensi saya.

---

## ATT-004

Sebagai Admin saya ingin memonitor seluruh absensi karyawan.

---

## ATT-005

Sebagai Admin saya ingin mengetahui siapa yang terlambat, hadir, izin, cuti, maupun belum melakukan absensi.

---

# 4. Attendance Flow

```text
Employee Login

↓

Dashboard

↓

Check In

↓

Validation

↓

Attendance Saved

↓

Employee Working

↓

Check Out

↓

Validation

↓

Attendance Updated

↓

Attendance History
```

---

# 5. Features

Attendance Module terdiri dari:

- Check In
- Check Out
- Attendance History
- Attendance Monitoring
- Attendance Detail
- Attendance Filtering

---

# 6. Check In

## Purpose

Mencatat jam masuk kerja karyawan.

---

## Actor

Employee

---

## Input

Tidak memerlukan input manual.

Sistem menggunakan:

- Employee Login
- Waktu Server
- Jadwal Kerja Aktif

---

## Process

1. Employee Login.
2. Employee membuka Dashboard.
3. Employee menekan tombol Check In.
4. Sistem mengambil waktu server.
5. Sistem mengambil jadwal kerja aktif.
6. Sistem memvalidasi apakah sudah Check In hari ini.
7. Sistem menentukan Status Kehadiran.
8. Sistem menyimpan Attendance.

---

## Validation

Employee harus Login.

Employee Status harus Active.

Belum memiliki Attendance hari ini.

---

## Success Message

```
Check In successful.
```

---

## Error Message

```
You have already checked in today.

Your account is inactive.

Authentication required.
```

---

# 7. Check Out

## Purpose

Mencatat jam pulang kerja.

---

## Actor

Employee

---

## Process

1. Employee membuka Dashboard.
2. Employee menekan tombol Check Out.
3. Sistem memvalidasi Check In.
4. Sistem mengambil waktu server.
5. Sistem menghitung durasi kerja.
6. Sistem menyimpan Check Out.

---

## Validation

Sudah Check In.

Belum Check Out.

---

## Success Message

```
Check Out successful.
```

---

## Error Message

```
You have not checked in today.

You have already checked out today.
```

---

# 8. Attendance Status

Status Attendance ditentukan secara otomatis.

| Status     | Description                       |
| ---------- | --------------------------------- |
| present    | Check In tepat waktu              |
| late       | Check In melebihi batas toleransi |
| leave      | Disetujui cuti                    |
| permission | Disetujui izin                    |
| absent     | Tidak memiliki absensi            |

---

# 9. Late Rules

Status

```
present
```

Jika

```
check_in <= working_hour + late_tolerance
```

---

Status

```
late
```

Jika

```
check_in > working_hour + late_tolerance
```

---

# 10. Work Duration

Durasi kerja dihitung otomatis.

Formula

```
Work Duration

=

Check Out

-

Check In
```

Disimpan dalam satuan menit.

---

# 11. Attendance History

Employee dapat melihat histori absensi miliknya.

---

## Columns

- Date
- Check In
- Check Out
- Working Hours
- Status

---

## Filter

- Start Date
- End Date

---

## Pagination

```
10 Data / Page
```

---

# 12. Attendance Monitoring

Admin dapat melihat seluruh absensi.

---

## Columns

- Employee Code
- Employee Name
- Date
- Check In
- Check Out
- Status
- Working Hours

---

## Filter

Employee

Status

Start Date

End Date

---

## Search

- Employee Code
- Employee Name

---

## Sorting

Default

```
Newest First
```

---

# 13. Attendance Detail

Menampilkan:

- Employee Information
- Attendance Date
- Check In
- Check Out
- Status
- Working Duration
- Work Schedule

---

# 14. Business Rules

- Employee hanya dapat Check In satu kali setiap hari.
- Employee hanya dapat Check Out satu kali setiap hari.
- Check Out hanya dapat dilakukan setelah Check In.
- Jam menggunakan waktu server.
- Attendance mengikuti jadwal kerja aktif.
- Attendance otomatis menentukan Status.
- Attendance tidak dapat diubah oleh Employee.
- Admin dapat mengoreksi data Attendance apabila diperlukan sesuai kebijakan operasional.

---

# 15. Database Tables

## attendance_records

Digunakan untuk menyimpan:

- Attendance Date
- Check In
- Check Out
- Status
- Working Duration

---

## employees

Digunakan untuk:

- Employee Information

---

## work_schedules

Digunakan untuk:

- Working Hour
- Late Tolerance

---

# 16. API Endpoints

## Check In

```
POST /attendance/check-in
```

---

## Check Out

```
POST /attendance/check-out
```

---

## My Attendance

```
GET /attendance/history
```

---

## Attendance List

```
GET /attendance
```

---

## Attendance Detail

```
GET /attendance/{id}
```

---

# 17. Activity Diagram

```text
Employee

↓

Dashboard

↓

Check In

↓

Validation

↓

Attendance Saved

↓

Working

↓

Check Out

↓

Attendance Updated
```

---

# 18. Sequence Diagram

```mermaid
sequenceDiagram

participant Employee
participant Browser
participant Server
participant Database

Employee->>Browser: Click Check In

Browser->>Server: POST Check In

Server->>Database: Validate Attendance

Database-->>Server: Valid

Server->>Database: Save Attendance

Database-->>Server: Success

Server-->>Browser: Success Response

Employee->>Browser: Click Check Out

Browser->>Server: POST Check Out

Server->>Database: Update Attendance

Database-->>Server: Success

Server-->>Browser: Success Response
```

---

# 19. UI Specification

## Dashboard Card

Components

- Check In Button
- Check Out Button
- Attendance Status
- Working Schedule

---

## Attendance History

Components

- Filter Date
- Search
- Table
- Pagination

---

## Admin Attendance

Components

- Employee Filter
- Status Filter
- Date Filter
- Search
- Attendance Table
- Pagination

---

# 20. Security Requirements

- Hanya Employee yang dapat melakukan Check In.
- Hanya Employee yang dapat melakukan Check Out.
- Admin tidak dapat melakukan Attendance.
- Attendance menggunakan waktu server.
- Employee hanya dapat melihat Attendance miliknya sendiri.
- Admin dapat melihat seluruh Attendance.
- Seluruh request wajib melalui Authentication.
- Seluruh input wajib divalidasi.

---

# 21. Acceptance Criteria

## Check In

- Employee berhasil Check In.
- Attendance tersimpan.
- Status otomatis ditentukan.
- Tidak dapat Check In dua kali.

---

## Check Out

- Employee berhasil Check Out.
- Working Duration dihitung otomatis.
- Tidak dapat Check Out sebelum Check In.
- Tidak dapat Check Out dua kali.

---

## Attendance History

- Employee hanya melihat data miliknya sendiri.
- Data dapat difilter berdasarkan tanggal.
- Data ditampilkan dengan Pagination.

---

## Attendance Monitoring

- Admin dapat melihat seluruh Attendance.
- Admin dapat melakukan pencarian.
- Admin dapat melakukan filtering.
- Seluruh data sesuai dengan database.

---

# 22. Future Enhancement

- QR Code Attendance.
- GPS Validation.
- Face Recognition.
- Selfie Verification.
- Geofencing.
- Shift Kerja.
- Multi Schedule.
- Attendance Correction Request.
- Overtime Calculation.
- Real-time Attendance Monitoring.
