
# Leave Request Module

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan spesifikasi modul Leave Request pada Aplikasi Absensi UMKM Nafessa Snack.

Modul ini digunakan untuk mengelola proses pengajuan izin dan cuti oleh Employee serta proses verifikasi oleh Admin.

Seluruh implementasi Leave Request wajib mengacu pada dokumen ini.

---

# 2. Module Overview

Leave Request Module bertanggung jawab untuk:

- Membuat Pengajuan Izin
- Membuat Pengajuan Cuti
- Melihat Riwayat Pengajuan
- Approval Pengajuan
- Rejection Pengajuan
- Monitoring Pengajuan

---

# 3. User Story

## LEAVE-001

Sebagai Employee saya ingin mengajukan izin sehingga ketidakhadiran saya tercatat.

---

## LEAVE-002

Sebagai Employee saya ingin mengajukan cuti sehingga saya dapat mengajukan hari libur resmi.

---

## LEAVE-003

Sebagai Employee saya ingin mengetahui status pengajuan saya.

---

## LEAVE-004

Sebagai Admin saya ingin memverifikasi seluruh pengajuan izin dan cuti.

---

## LEAVE-005

Sebagai Admin saya ingin memberikan catatan pada hasil verifikasi.

---

# 4. Leave Request Flow

```text
Employee Login

↓

Dashboard

↓

Leave Request

↓

Fill Form

↓

Submit

↓

Status = Pending

↓

Admin Review

↓

Approved / Rejected

↓

Employee Receives Status
```

---

# 5. Features

Leave Request Module terdiri dari:

- Create Leave Request
- Leave Request History
- Leave Request Detail
- Leave Request Approval
- Leave Request Rejection
- Leave Monitoring

---

# 6. Create Leave Request

## Purpose

Membuat pengajuan izin atau cuti.

---

## Actor

Employee

---

## Input

| Field      | Required |
| ---------- | -------- |
| Type       | Yes      |
| Leave Date | Yes      |
| Reason     | Yes      |

---

## Allowed Type

```
leave

permission
```

---

## Process

1. Employee membuka halaman Leave Request.
2. Employee memilih jenis pengajuan.
3. Employee memilih tanggal.
4. Employee mengisi alasan.
5. Employee mengirim pengajuan.
6. Sistem melakukan validasi.
7. Sistem menyimpan data.
8. Status otomatis menjadi Pending.

---

## Validation

- Employee harus Login.
- Employee Status harus Active.
- Leave Date wajib diisi.
- Reason wajib diisi.
- Leave Date tidak boleh kurang dari tanggal hari ini.
- Employee tidak boleh memiliki pengajuan lain pada tanggal yang sama dengan status Pending atau Approved.

---

## Success Message

```
Leave request submitted successfully.
```

---

## Error Message

```
Leave date is required.

Reason is required.

Leave request already exists for selected date.

Invalid leave date.
```

---

# 7. Leave Request History

Employee dapat melihat seluruh riwayat pengajuan miliknya.

---

## Columns

- Submission Date
- Leave Date
- Type
- Status
- Admin Note

---

## Filter

- Status
- Start Date
- End Date

---

## Pagination

```
10 Data / Page
```

---

# 8. Leave Request Detail

Menampilkan:

- Employee Information
- Leave Type
- Leave Date
- Reason
- Status
- Admin Note
- Created At
- Updated At

---

# 9. Approval Process

## Actor

Admin

---

## Process

1. Admin membuka daftar Leave Request.
2. Admin memilih salah satu pengajuan.
3. Admin membaca detail pengajuan.
4. Admin memilih Approve atau Reject.
5. Admin mengisi catatan (opsional).
6. Sistem memperbarui status pengajuan.
7. Sistem memperbarui status Attendance pada tanggal terkait apabila pengajuan disetujui.

---

## Status

```
pending

↓

approved
```

atau

```
pending

↓

rejected
```

---

## Success Message

```
Leave request updated successfully.
```

---

# 10. Business Rules

- Status awal selalu Pending.
- Hanya Admin yang dapat melakukan Approval.
- Employee tidak dapat mengubah pengajuan setelah dikirim.
- Employee hanya dapat membatalkan pengajuan dengan status Pending.
- Leave Request yang telah Approved akan mempengaruhi Attendance pada tanggal yang diajukan.
- Leave Request yang Rejected tidak mengubah Attendance.
- Satu Employee hanya dapat memiliki satu Leave Request untuk satu tanggal.

---

# 11. Attendance Integration

Jika Status

```
approved
```

dan Type

```
leave
```

maka Attendance Status menjadi

```
leave
```

---

Jika Status

```
approved
```

dan Type

```
permission
```

maka Attendance Status menjadi

```
permission
```

---

Jika Status

```
rejected
```

Attendance tidak berubah.

---

# 12. Database Tables

## leave_requests

Digunakan untuk menyimpan:

- Leave Type
- Leave Date
- Reason
- Status
- Admin Note

---

## employees

Digunakan untuk:

- Employee Information

---

## attendance_records

Digunakan untuk memperbarui Status Attendance apabila Leave Request disetujui.

---

# 13. API Endpoints

## Create Leave Request

```
POST /leave-requests
```

---

## My Leave Requests

```
GET /leave-requests/my
```

---

## Leave Request Detail

```
GET /leave-requests/{id}
```

---

## Leave Request List

```
GET /leave-requests
```

---

## Approve Leave Request

```
PUT /leave-requests/{id}/approve
```

---

## Reject Leave Request

```
PUT /leave-requests/{id}/reject
```

---

# 14. Activity Diagram

```text
Employee

↓

Create Leave Request

↓

Validation

↓

Save

↓

Pending

↓

Admin Review

↓

Approve / Reject

↓

Employee View Status
```

---

# 15. Sequence Diagram

```mermaid
sequenceDiagram

participant Employee
participant Browser
participant Server
participant Database
participant Admin

Employee->>Browser: Submit Leave Request

Browser->>Server: POST Leave Request

Server->>Database: Validate Request

Database-->>Server: Valid

Server->>Database: Save Request

Database-->>Server: Success

Server-->>Browser: Pending

Admin->>Browser: Review Request

Browser->>Server: Approve / Reject

Server->>Database: Update Status

Database-->>Server: Success

Server-->>Browser: Success Response
```

---

# 16. UI Specification

## Employee

Components

- Leave Type
- Leave Date
- Reason
- Submit Button
- Leave History Table
- Status Badge

---

## Admin

Components

- Search
- Status Filter
- Date Filter
- Leave Request Table
- Detail Modal
- Approve Button
- Reject Button
- Admin Note

---

# 17. Security Requirements

- Hanya Employee yang dapat membuat Leave Request.
- Hanya Admin yang dapat melakukan Approval atau Rejection.
- Employee hanya dapat melihat Leave Request miliknya sendiri.
- Admin dapat melihat seluruh Leave Request.
- Seluruh request wajib melalui Authentication.
- Seluruh input wajib divalidasi.
- Seluruh perubahan status dicatat dalam Activity Log.

---

# 18. Acceptance Criteria

## Employee

- Dapat membuat Leave Request.
- Dapat melihat riwayat Leave Request.
- Dapat melihat status pengajuan.
- Tidak dapat mengubah pengajuan setelah dikirim.
- Dapat membatalkan pengajuan yang masih Pending.

---

## Admin

- Dapat melihat seluruh Leave Request.
- Dapat melakukan Approval.
- Dapat melakukan Rejection.
- Dapat memberikan Admin Note.
- Approval memperbarui Attendance.
- Rejection tidak mengubah Attendance.

---

# 19. Future Enhancement

- Upload Lampiran Pendukung.
- Approval Bertingkat (Multi Level Approval).
- Notifikasi Email.
- Notifikasi WhatsApp.
- Push Notification.
- Kalender Cuti.
- Kuota Cuti Tahunan.
- Half-Day Leave.
- Leave Balance.
- Public Holiday Integration.
