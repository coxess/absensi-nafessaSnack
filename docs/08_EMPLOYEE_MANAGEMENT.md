
# Employee Management Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan spesifikasi modul Employee Management pada Aplikasi Absensi UMKM Nafessa Snack.

Modul ini digunakan oleh Admin untuk mengelola seluruh data karyawan yang terdaftar dalam sistem.

Seluruh implementasi CRUD Employee wajib mengacu pada dokumen ini.

---

# 2. Module Overview

Employee Management bertanggung jawab untuk:

- Menambahkan data karyawan.
- Melihat daftar karyawan.
- Melihat detail karyawan.
- Mengubah data karyawan.
- Mengaktifkan atau menonaktifkan akun karyawan.
- Menghapus data karyawan.
- Melakukan pencarian data karyawan.

Seluruh aktivitas hanya dapat dilakukan oleh Admin.

---

# 3. User Story

## EMP-001

Sebagai Admin saya ingin menambahkan data karyawan sehingga karyawan dapat menggunakan sistem.

---

## EMP-002

Sebagai Admin saya ingin melihat daftar karyawan sehingga dapat memonitor seluruh data karyawan.

---

## EMP-003

Sebagai Admin saya ingin mengubah data karyawan apabila terjadi perubahan informasi.

---

## EMP-004

Sebagai Admin saya ingin menghapus data karyawan yang sudah tidak bekerja.

---

## EMP-005

Sebagai Admin saya ingin mengaktifkan atau menonaktifkan akun karyawan.

---

# 4. Features

Modul Employee Management terdiri dari:

- Employee List
- Employee Detail
- Create Employee
- Update Employee
- Delete Employee
- Employee Search
- Employee Status Management

---

# 5. Employee List

## Purpose

Menampilkan seluruh data karyawan.

---

## Columns

| Column        |
| ------------- |
| Employee Code |
| Full Name     |
| Position      |
| Phone         |
| Status        |
| Created At    |
| Action        |

---

## Action

Admin dapat:

- View
- Edit
- Delete

---

## Sorting

Default

```
Newest First
```

---

## Pagination

```
10 Data / Page
```

---

## Search

Pencarian berdasarkan:

- Employee Code
- Full Name
- Position

---

## Filter

Status

- Active
- Inactive

Position

- Semua Jabatan

---

# 6. Employee Detail

## Description

Menampilkan informasi lengkap karyawan.

---

## Information

- Employee Code
- Full Name
- Username
- Position
- Phone
- Address
- Status
- Created Date
- Updated Date

---

## Related Information

- Attendance Summary
- Leave Request Summary

---

# 7. Create Employee

## Purpose

Mendaftarkan karyawan baru ke dalam sistem.

---

## Input Fields

| Field         | Required |
| ------------- | -------- |
| Employee Code | Yes      |
| Full Name     | Yes      |
| Position      | Yes      |
| Phone         | No       |
| Address       | No       |
| Username      | Yes      |
| Password      | Yes      |
| Status        | Yes      |

---

## Validation

Employee Code

- Required
- Unique
- Maximum 20 Characters

---

Full Name

- Required
- Maximum 100 Characters

---

Position

- Required
- Maximum 100 Characters

---

Phone

- Nullable
- Maximum 20 Characters

---

Address

- Nullable

---

Username

- Required
- Unique
- Maximum 50 Characters

---

Password

- Required
- Minimum 8 Characters

---

Status

Allowed Value

```
active

inactive
```

---

## Process

1. Admin membuka halaman Employee.
2. Admin memilih Create Employee.
3. Admin mengisi seluruh data.
4. Sistem melakukan Validasi.
5. Sistem membuat User.
6. Sistem membuat Employee.
7. Password di-hash.
8. Data disimpan.

---

## Success Message

```
Employee created successfully.
```

---

## Error Message

```
Employee Code already exists.

Username already exists.

Validation failed.
```

---

# 8. Update Employee

## Editable Fields

- Full Name
- Position
- Phone
- Address
- Status

---

## Non Editable Fields

- Employee Code
- Username
- Created At

---

## Process

1. Admin memilih Employee.
2. Admin memilih Edit.
3. Admin mengubah data.
4. Sistem melakukan Validasi.
5. Sistem menyimpan perubahan.

---

## Success Message

```
Employee updated successfully.
```

---

# 9. Delete Employee

## Description

Menghapus data karyawan.

---

## Business Rules

Employee tidak dapat dihapus apabila:

- Masih memiliki Attendance Record.
- Masih memiliki Leave Request.

---

## Process

1. Admin klik Delete.
2. Sistem meminta konfirmasi.
3. Sistem melakukan pengecekan relasi.
4. Sistem menghapus data apabila memenuhi syarat.

---

## Success Message

```
Employee deleted successfully.
```

---

## Error Message

```
Employee cannot be deleted because related data exists.
```

---

# 10. Employee Status

## Active

Employee dapat:

- Login
- Check In
- Check Out
- Leave Request

---

## Inactive

Employee tidak dapat:

- Login
- Check In
- Check Out
- Leave Request

---

# 11. Business Rules

- Employee Code wajib unik.
- Username wajib unik.
- Password wajib di-hash.
- Employee harus memiliki User.
- Employee Status menentukan akses Login.
- Admin tidak boleh membuat Employee tanpa Username.
- Employee tidak dapat mengubah datanya sendiri melalui modul ini.

---

# 12. Database Tables

## users

Digunakan untuk:

- Authentication
- Role

---

## employees

Digunakan untuk:

- Biodata
- Informasi pekerjaan

---

# 13. API Endpoints

## Get Employee List

```
GET /employees
```

---

## Get Employee Detail

```
GET /employees/{id}
```

---

## Create Employee

```
POST /employees
```

---

## Update Employee

```
PUT /employees/{id}
```

---

## Delete Employee

```
DELETE /employees/{id}
```

---

# 14. Activity Diagram

```text
Admin

↓

Employee Menu

↓

Employee List

↓

Create / Edit / Delete

↓

Validation

↓

Save Database

↓

Success Message
```

---

# 15. Sequence Diagram

```mermaid
sequenceDiagram

participant Admin
participant Browser
participant Server
participant Database

Admin->>Browser: Open Employee Page

Browser->>Server: Request Employee List

Server->>Database: Get Employees

Database-->>Server: Employee Data

Server-->>Browser: Employee List

Admin->>Browser: Submit Employee Form

Browser->>Server: Create Employee

Server->>Database: Insert User

Server->>Database: Insert Employee

Database-->>Server: Success

Server-->>Browser: Success Response
```

---

# 16. UI Specification

## Employee List

Components:

- Search Box
- Status Filter
- Position Filter
- Create Button
- Data Table
- Pagination

---

## Employee Form

Components:

- Employee Code
- Full Name
- Position
- Phone
- Address
- Username
- Password
- Status
- Save Button
- Cancel Button

---

## Employee Detail

Components:

- Employee Information
- Attendance Summary
- Leave Request Summary
- Edit Button
- Back Button

---

# 17. Security Requirements

- Hanya Admin yang dapat mengakses modul ini.
- Seluruh request wajib melalui Authentication.
- Seluruh input wajib divalidasi.
- Password wajib menggunakan bcrypt.
- Username tidak boleh duplikat.
- Employee Code tidak boleh duplikat.
- Seluruh perubahan data dicatat dalam Activity Log.

---

# 18. Acceptance Criteria

- Admin dapat membuat Employee baru.
- Admin dapat melihat seluruh Employee.
- Admin dapat mengubah Employee.
- Admin dapat menghapus Employee sesuai Business Rules.
- Employee Code selalu unik.
- Username selalu unik.
- Password tersimpan dalam bentuk Hash.
- Seluruh aksi CRUD berjalan sesuai Permission.
- Seluruh perubahan tercatat pada Activity Log.

---

# 19. Future Enhancement

- Import Employee melalui Excel.
- Export Employee ke Excel.
- Upload Foto Karyawan.
- Jabatan Master Data.
- Departemen.
- Riwayat Perubahan Data.
- Bulk Delete.
- Bulk Update Status.
- Bulk Import.
- Employee Archive.
