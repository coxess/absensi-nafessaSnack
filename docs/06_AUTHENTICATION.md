
# Authentication Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh mekanisme autentikasi dan otorisasi pengguna pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi Login, Logout, Middleware, Session, Authorization, serta keamanan akun wajib mengacu pada dokumen ini.

---

# 2. Module Overview

Authentication Module bertanggung jawab untuk:

- Melakukan autentikasi pengguna.
- Menentukan hak akses berdasarkan Role.
- Mengelola Session pengguna.
- Mengamankan akses terhadap seluruh modul aplikasi.
- Mengelola perubahan password.
- Mengelola profil pengguna.

---

# 3. Authentication Flow

```text
User

↓

Login Page

↓

Input Username & Password

↓

Validation

↓

Authentication

↓

Session Created

↓

Role Checking

↓

Redirect Dashboard

↓

User Activity
```

---

# 4. User Story

## US-001

Sebagai Admin saya ingin login sehingga dapat mengelola seluruh sistem.

---

## US-002

Sebagai Employee saya ingin login sehingga dapat melakukan absensi.

---

## US-003

Sebagai User saya ingin logout sehingga akun saya aman ketika selesai menggunakan aplikasi.

---

## US-004

Sebagai User saya ingin mengganti password sehingga akun tetap aman.

---

# 5. Functional Requirements

---

## AUTH-001 Login

Priority

High

Description

Pengguna dapat login menggunakan Username dan Password.

Actor

- Admin
- Employee

---

### Input

| Field    | Type     | Required |
| -------- | -------- | -------- |
| username | String   | Yes      |
| password | Password | Yes      |

---

### Validation

Username

- Required

Password

- Required

---

### Process

1. User membuka halaman Login.
2. User memasukkan Username.
3. User memasukkan Password.
4. Sistem melakukan validasi input.
5. Sistem mencari Username.
6. Sistem memverifikasi Password.
7. Sistem membuat Session.
8. Sistem menentukan Role.
9. Sistem mengarahkan pengguna ke Dashboard.

---

### Success

- Login berhasil.
- Session dibuat.
- Redirect Dashboard sesuai Role.

---

### Failure

- Username tidak ditemukan.
- Password salah.
- Akun tidak aktif.

---

### Error Messages

```
Username is required.

Password is required.

Invalid username or password.

Your account is inactive.
```

---

## AUTH-002 Logout

Priority

High

Description

User dapat keluar dari sistem.

---

### Process

1. User klik Logout.
2. Session dihapus.
3. User diarahkan ke halaman Login.

---

### Success

```
Logout successful.
```

---

## AUTH-003 Session Validation

Priority

High

Description

Seluruh halaman selain Login harus memiliki Session aktif.

---

### Business Rules

Jika Session tidak ada

↓

Redirect Login

---

Jika Session valid

↓

Halaman dapat diakses.

---

## AUTH-004 Role Authorization

Priority

High

Description

Sistem menentukan hak akses berdasarkan Role.

---

### Admin

Memiliki akses penuh.

---

### Employee

Hanya dapat mengakses data miliknya sendiri.

---

### Unauthorized Access

Jika Employee mengakses halaman Admin

↓

403 Forbidden

---

## AUTH-005 Change Password

Priority

Medium

Description

User dapat mengganti Password.

---

### Input

| Field            | Required |
| ---------------- | -------- |
| Current Password | Yes      |
| New Password     | Yes      |
| Confirm Password | Yes      |

---

### Validation

Current Password

- Required

New Password

- Required
- Minimum 8 karakter

Confirm Password

- Harus sama dengan New Password

---

### Process

1. User memasukkan Password lama.
2. Sistem memverifikasi Password lama.
3. Sistem memvalidasi Password baru.
4. Password di-hash.
5. Password disimpan.

---

### Success

```
Password changed successfully.
```

---

### Error

```
Current password is incorrect.

Password confirmation does not match.
```

---

## AUTH-006 Update Profile

Priority

Medium

Description

User dapat mengubah data profil pribadi.

---

### Employee

Dapat mengubah:

- Phone
- Address

Tidak dapat mengubah:

- Username
- Role
- Status
- Employee Code

---

### Admin

Dapat mengubah:

- Phone
- Address

Tidak dapat mengubah:

- Username
- Role

---

# 6. Authentication Rules

- Username harus unik.
- Password wajib di-hash menggunakan bcrypt.
- Password minimal 8 karakter.
- Session dibuat setelah Login berhasil.
- Logout menghapus seluruh Session.
- Role ditentukan setelah autentikasi berhasil.

---

# 7. Authorization Rules

## Admin

Dapat mengakses:

- Dashboard
- Employee
- Attendance
- Leave Request
- Report
- Work Schedule

---

## Employee

Dapat mengakses:

- Dashboard
- Attendance
- Leave Request
- Profile

---

# 8. Middleware

## Guest

```
guest
```

Digunakan untuk:

- Login

---

## Auth

```
auth
```

Digunakan untuk:

Seluruh halaman setelah Login.

---

## Role Admin

```
role:admin
```

---

## Role Employee

```
role:employee
```

---

# 9. Routes

## Public

```
GET /login

POST /login
```

---

## Protected

```
POST /logout

GET /profile

PUT /profile

PUT /profile/change-password
```

---

# 10. Session Management

Session dibuat ketika:

- Login berhasil.

Session dihapus ketika:

- Logout.
- Session Expired.
- Session Invalid.

---

Session Timeout

```
120 Minutes
```

---

# 11. Security Requirements

- Password wajib di-hash menggunakan bcrypt.
- Password tidak boleh disimpan dalam bentuk Plain Text.
- Session ID harus diperbarui setelah Login (Session Regeneration).
- Seluruh Form menggunakan CSRF Protection.
- Middleware wajib digunakan pada seluruh Route yang membutuhkan autentikasi.
- Seluruh Input wajib divalidasi.
- Password tidak boleh ditampilkan kembali pada Response maupun View.
- Seluruh komunikasi menggunakan HTTPS pada lingkungan Production.

---

# 12. Activity Diagram

```text
User

↓

Open Login Page

↓

Input Username

↓

Input Password

↓

Validation

↓

Authentication

↓

Role Checking

↓

Create Session

↓

Dashboard
```

---

# 13. Sequence Diagram

```mermaid
sequenceDiagram

participant User
participant Browser
participant Server
participant Database

User->>Browser: Open Login Page

Browser->>Server: POST Login

Server->>Database: Verify Username

Database-->>Server: User Found

Server->>Database: Verify Password

Database-->>Server: Valid

Server-->>Browser: Create Session

Browser-->>User: Redirect Dashboard
```

---

# 14. Acceptance Criteria

## Login

- Username wajib diisi.
- Password wajib diisi.
- Password diverifikasi menggunakan Hash.
- Session berhasil dibuat.
- Redirect sesuai Role.

---

## Logout

- Session dihapus.
- User kembali ke halaman Login.

---

## Change Password

- Password lama harus benar.
- Password baru minimal 8 karakter.
- Password baru berhasil disimpan dalam bentuk Hash.

---

## Authorization

- Admin dapat mengakses seluruh modul sesuai hak akses.
- Employee hanya dapat mengakses modul miliknya sendiri.
- Akses tanpa Session ditolak.
- Akses ke modul tanpa Role yang sesuai menghasilkan HTTP 403 Forbidden.

---

# 15. Future Enhancement

- Two Factor Authentication (2FA)
- Remember Me
- Login menggunakan Email
- Single Sign-On (SSO)
- Login menggunakan Google
- Login menggunakan Microsoft
- Login menggunakan QR Code
- Password Reset melalui Email
- Login Activity History
- Device Management
- Multi Session Management

```

```
