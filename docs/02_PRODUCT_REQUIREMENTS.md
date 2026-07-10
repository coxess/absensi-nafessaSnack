
# Product Requirements Document (PRD)

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

Owner:
UMKM Nafessa Snack

---

# 1. Product Overview

## Background

UMKM Nafessa Snack masih menggunakan proses absensi manual sehingga pencatatan kehadiran membutuhkan waktu, rentan kesalahan, dan sulit direkap setiap bulan.

Aplikasi ini dikembangkan untuk menggantikan proses tersebut menjadi sistem digital berbasis web yang sederhana namun mudah dikembangkan di masa depan.

---

# 2. Product Vision

Menyediakan sistem absensi digital yang cepat, mudah digunakan, dan mampu membantu pemilik usaha memonitor kehadiran seluruh karyawan secara real-time.

---

# 3. Product Goals

Aplikasi harus mampu:

✅ Mengurangi pencatatan manual

✅ Mengurangi human error

✅ Menampilkan status kehadiran real-time

✅ Mempermudah pengajuan izin

✅ Mempermudah rekap absensi

✅ Menjadi dasar pengembangan payroll di masa depan

---

# 4. Success Metrics

## Business Metrics

100% karyawan menggunakan sistem.

100% absensi dilakukan melalui aplikasi.

Waktu rekap bulanan berkurang minimal 80%.

Tidak ada kehilangan data absensi.

---

## Technical Metrics

Response Time

< 2 detik

Availability

99%

Error Rate

< 1%

---

# 5. User Persona

## Admin

Deskripsi

Pemilik UMKM atau pegawai yang bertanggung jawab mengelola seluruh sistem.

Objectives

- Mengelola karyawan
- Mengatur jam kerja
- Memverifikasi izin
- Melihat laporan

Pain Points

- Rekap manual lama
- Sulit mengetahui siapa yang belum hadir
- Sulit mengecek histori

---

## Employee

Deskripsi

Karyawan yang menggunakan sistem untuk absensi.

Objectives

- Check In
- Check Out
- Melihat riwayat
- Mengajukan izin

Pain Points

- Proses izin melalui chat
- Tidak memiliki riwayat absensi

---

# 6. Product Scope

## Included

Authentication

Dashboard

Employee Management

Attendance

Leave Request

Reporting

---

## Excluded

Payroll

Inventory

Accounting

Fingerprint

Face Recognition

GPS

Multi Branch

Mobile App

Push Notification

---

# 7. Feature List

| ID   | Feature             | Priority |
| ---- | ------------------- | -------- |
| F001 | Authentication      | High     |
| F002 | Dashboard           | High     |
| F003 | Employee Management | High     |
| F004 | Attendance          | High     |
| F005 | Leave Request       | High     |
| F006 | Reporting           | High     |

---

# 8. User Journey

Employee

Login

↓

Dashboard

↓

Check In

↓

Work

↓

Check Out

↓

History

↓

Logout

---

Admin

Login

↓

Dashboard

↓

Employee Management

↓

Work Schedule

↓

Attendance Monitoring

↓

Leave Approval

↓

Report

↓

Logout

---

# 9. Product Assumptions

Semua pengguna memiliki akun.

Semua pengguna memiliki akses internet.

Jam server menjadi acuan.

Admin memasukkan seluruh data karyawan.

---

# 10. Constraints

Sistem hanya berbasis web.

Tidak mendukung absensi offline.

Tidak mendukung fingerprint.

Tidak mendukung GPS.

Tidak mendukung payroll.

---

# 11. Risks

## Risiko

Internet tidak stabil.

Mitigasi

Retry request.

---

Risiko

Server down.

Mitigasi

Backup database.

---

Risiko

Password diketahui orang lain.

Mitigasi

Password hashing.

---

# 12. MVP

Versi pertama wajib memiliki:

Login

Dashboard

CRUD Employee

Attendance

Leave Request

Reporting

---

# 13. Future Development

Export Excel

Export PDF

Email Notification

QR Code Attendance

GPS

Face Recognition

Payroll

Android Application

iOS Application

---

# 14. Dependencies

Laravel

MySQL

Tailwind CSS

Laravel Breeze

Apache / Nginx

PHP 8.3+

---

# 15. Acceptance

Produk dianggap selesai apabila:

Semua fitur MVP berjalan.

Seluruh business rule terpenuhi.

Tidak terdapat bug kritis.

Seluruh test case lulus.

Dokumentasi lengkap.

Deployment berhasil.
