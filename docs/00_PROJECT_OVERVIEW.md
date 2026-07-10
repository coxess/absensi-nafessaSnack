
# Project Overview

## Project Name

Nafessa Attendance System

---

# Vision

Membangun aplikasi absensi berbasis web yang sederhana, cepat, dan mudah digunakan oleh UMKM Nafessa Snack untuk menggantikan proses absensi manual menjadi sistem digital yang lebih efektif.

---

# Problem Statement

Saat ini proses absensi masih dilakukan secara manual sehingga menimbulkan beberapa masalah:

- Data absensi mudah hilang.
- Sulit melakukan rekap bulanan.
- Tidak ada monitoring secara real-time.
- Pengajuan izin dilakukan melalui chat.
- Riwayat absensi sulit ditelusuri.

---

# Project Goals

Aplikasi harus mampu:

- Mengelola data karyawan.
- Melakukan absensi masuk.
- Melakukan absensi pulang.
- Mengelola jam kerja.
- Mengelola izin dan cuti.
- Menampilkan laporan absensi.
- Memberikan dashboard monitoring kepada admin.

---

# Target Users

## Admin

Pemilik UMKM atau pegawai yang bertugas mengelola sistem.

## Employee

Karyawan UMKM Nafessa Snack.

---

# Project Scope

## Included

- Authentication
- Dashboard
- Employee Management
- Attendance
- Leave Request
- Reporting

## Excluded

- Payroll
- Accounting
- Inventory
- Multi Company
- Fingerprint Device
- Face Recognition
- GPS Tracking

---

# Technology Stack

## Backend

Laravel 12

## Frontend

Blade + Tailwind CSS

## Database

MySQL

## Authentication

Laravel Breeze

## Deployment

Apache / Nginx

---

# Coding Principles

Seluruh implementasi harus mengikuti prinsip berikut:

- Clean Code
- SOLID
- RESTful API
- MVC Pattern
- DRY (Don't Repeat Yourself)
- KISS (Keep It Simple)
- Validation pada seluruh input.
- Menggunakan migration.
- Menggunakan Eloquent ORM.
- Tidak menggunakan hardcoded value.
- Semua business rule dipisahkan dari controller apabila memungkinkan.

---

# Folder Structure

Seluruh project harus mengikuti struktur bawaan Laravel.

Resource tambahan diletakkan pada folder yang sesuai.

---

# Documentation Structure

Dokumen pendukung:

- Business Rules
- Database Design
- API Specification
- Authentication
- Attendance
- Reporting
- UI Guidelines

Semua implementasi wajib mengacu pada dokumen tersebut.

---

# AI Instructions

Seluruh implementasi yang dilakukan AI harus:

- Tidak mengubah business rule tanpa instruksi.
- Tidak mengubah struktur database tanpa persetujuan.
- Mengikuti seluruh validation yang terdapat pada dokumentasi.
- Menghasilkan kode yang mudah dipelihara.
- Menghindari duplikasi kode.
- Menambahkan komentar hanya jika diperlukan.
