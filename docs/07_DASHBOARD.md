
# Dashboard Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan spesifikasi Dashboard pada Aplikasi Absensi UMKM Nafessa Snack.

Dashboard merupakan halaman pertama yang ditampilkan setelah pengguna berhasil Login.

Dashboard harus memberikan informasi yang relevan sesuai dengan Role pengguna.

---

# 2. Module Overview

Dashboard terdiri dari dua jenis:

- Admin Dashboard
- Employee Dashboard

Setiap Dashboard memiliki informasi, widget, dan menu yang berbeda sesuai hak akses pengguna.

---

# 3. User Story

## DASH-001

Sebagai Admin saya ingin melihat ringkasan kondisi absensi sehingga dapat memonitor operasional setiap hari.

---

## DASH-002

Sebagai Admin saya ingin mengetahui jumlah karyawan yang hadir, terlambat, izin, dan belum melakukan absensi.

---

## DASH-003

Sebagai Employee saya ingin melihat status absensi hari ini sehingga saya mengetahui apakah sudah berhasil Check In maupun Check Out.

---

## DASH-004

Sebagai Employee saya ingin melihat riwayat absensi terbaru sehingga dapat memastikan data absensi saya telah tercatat.

---

# 4. Dashboard Flow

```text
Login

↓

Authentication

↓

Role Checking

↓

Admin Dashboard
        atau
Employee Dashboard
```

---

# 5. Admin Dashboard

## Purpose

Memberikan informasi operasional perusahaan secara real-time.

---

## Components

### Statistic Cards

Dashboard menampilkan:

- Total Employee
- Present Today
- Late Today
- Leave Today
- Permission Today
- Absent Today

---

### Attendance Summary

Menampilkan ringkasan absensi hari ini.

| Status     | Description                    |
| ---------- | ------------------------------ |
| Present    | Jumlah karyawan hadir          |
| Late       | Jumlah karyawan terlambat      |
| Leave      | Jumlah cuti                    |
| Permission | Jumlah izin                    |
| Absent     | Jumlah belum melakukan absensi |

---

### Recent Attendance

Menampilkan daftar absensi terbaru.

Kolom:

- Employee Name
- Check In
- Check Out
- Status

Default:

10 data terbaru.

---

### Pending Leave Requests

Menampilkan daftar pengajuan izin/cuti yang masih Pending.

Kolom:

- Employee
- Type
- Date
- Status

---

### Quick Actions

Dashboard menyediakan shortcut menuju:

- Employee Management
- Attendance
- Leave Requests
- Reports
- Work Schedule

---

# 6. Employee Dashboard

## Purpose

Memberikan informasi absensi pribadi kepada Employee.

---

## Components

### Attendance Status

Menampilkan:

- Check In Time
- Check Out Time
- Attendance Status

---

### Work Schedule

Menampilkan:

- Working Hour Start
- Working Hour End
- Late Tolerance

---

### My Attendance

Menampilkan 10 riwayat absensi terakhir.

Kolom:

- Date
- Check In
- Check Out
- Status

---

### My Leave Requests

Menampilkan:

- Leave Date
- Type
- Status

---

### Quick Actions

Dashboard menyediakan shortcut menuju:

- Check In
- Check Out
- Attendance History
- Leave Request
- Profile

---

# 7. Widget Specification

## Widget 1

Name

```
Total Employees
```

Visible

Admin

Source

```
employees
```

---

## Widget 2

Name

```
Present Today
```

Visible

Admin

Source

```
attendance_records
```

Condition

```
status = present
```

---

## Widget 3

Name

```
Late Today
```

Visible

Admin

Condition

```
status = late
```

---

## Widget 4

Name

```
Leave Today
```

Visible

Admin

Condition

```
status = leave
```

---

## Widget 5

Name

```
Permission Today
```

Visible

Admin

Condition

```
status = permission
```

---

## Widget 6

Name

```
Absent Today
```

Visible

Admin

Condition

Employee belum memiliki data attendance pada tanggal berjalan.

---

# 8. Business Rules

## Admin

- Hanya dapat melihat data seluruh Employee.
- Dashboard diperbarui berdasarkan data terbaru.
- Statistik menggunakan tanggal server.

---

## Employee

- Hanya dapat melihat data miliknya sendiri.
- Tidak dapat melihat data Employee lain.
- Tidak dapat melihat statistik perusahaan.

---

# 9. Data Source

| Component          | Table              |
| ------------------ | ------------------ |
| Total Employees    | employees          |
| Attendance Summary | attendance_records |
| Recent Attendance  | attendance_records |
| Leave Request      | leave_requests     |
| Work Schedule      | work_schedules     |

---

# 10. Dashboard Refresh

Dashboard diperbarui:

- Setelah Login.
- Setelah Check In.
- Setelah Check Out.
- Setelah Approval Leave.
- Setelah perubahan data Employee.

Tidak menggunakan Auto Refresh pada MVP.

---

# 11. Performance Requirements

Dashboard harus:

- Response Time < 2 detik.
- Menggunakan Query yang efisien.
- Menggunakan Eager Loading jika diperlukan.
- Menghindari N+1 Query.
- Membatasi daftar terbaru maksimal 10 data.

---

# 12. UI Layout

## Admin Dashboard

```text
----------------------------------------------------------

Dashboard

----------------------------------------------------------

[ Total Employee ]

[ Present ]

[ Late ]

[ Leave ]

[ Permission ]

[ Absent ]

----------------------------------------------------------

Recent Attendance

----------------------------------------------------------

Pending Leave Request

----------------------------------------------------------

Quick Actions

----------------------------------------------------------
```

---

## Employee Dashboard

```text
----------------------------------------------------------

Dashboard

----------------------------------------------------------

Attendance Status

----------------------------------------------------------

Today's Working Schedule

----------------------------------------------------------

Recent Attendance

----------------------------------------------------------

My Leave Requests

----------------------------------------------------------

Quick Actions

----------------------------------------------------------
```

---

# 13. Routes

## Admin

```
GET /dashboard
```

Middleware

```
auth

role:admin
```

---

## Employee

```
GET /dashboard
```

Middleware

```
auth

role:employee
```

---

# 14. Security Requirements

- Dashboard hanya dapat diakses oleh pengguna yang telah Login.
- Data Dashboard mengikuti Role pengguna.
- Employee tidak boleh mengakses statistik perusahaan.
- Seluruh query wajib memfilter data sesuai Role.

---

# 15. Acceptance Criteria

## Admin Dashboard

- Menampilkan seluruh statistik operasional.
- Menampilkan daftar absensi terbaru.
- Menampilkan daftar pengajuan Pending.
- Menampilkan Quick Actions.
- Seluruh data sesuai dengan kondisi database.

---

## Employee Dashboard

- Menampilkan status absensi hari ini.
- Menampilkan jam kerja.
- Menampilkan riwayat absensi pribadi.
- Menampilkan status pengajuan izin.
- Menampilkan Quick Actions.
- Tidak menampilkan data pengguna lain.

---

# 16. Future Enhancement

- Grafik Kehadiran Harian.
- Grafik Kehadiran Bulanan.
- Statistik Produktivitas.
- Notifikasi Pending Approval.
- Calendar Attendance.
- Announcement Widget.
- Birthday Reminder.
- Weather Widget.
- Dashboard Export.
- Real-time Dashboard menggunakan WebSocket.
