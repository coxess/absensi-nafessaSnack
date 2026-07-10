
# TASK-07 — Leave Request Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-07

Priority:
High

Estimated Time:
4–6 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Leave Request sesuai spesifikasi dokumentasi.

Task ini mencakup Create Leave Request, Leave Request History, Leave Request Detail, Approval, Rejection, Attendance Integration, serta Monitoring Leave Request.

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

10_LEAVE_REQUEST.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Create Leave Request
- Leave Request History
- Leave Request Detail
- Leave Approval
- Leave Rejection
- Leave Monitoring
- Attendance Integration
- Leave Service

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Reporting
- Dashboard Widget
- Export
- Testing

---

# 5. Routes

Implementasikan Route berikut.

Employee

```
GET /leave-requests/my

GET /leave-requests/create

POST /leave-requests

GET /leave-requests/{id}
```

Admin

```
GET /leave-requests

PUT /leave-requests/{id}/approve

PUT /leave-requests/{id}/reject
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

# 6. Create Leave Request

Implementasikan Form Create Leave Request.

Field

- Type
- Leave Date
- Reason

Allowed Type

```
leave

permission
```

---

Validation

Type

```
required

in:leave,permission
```

Leave Date

```
required

date

after_or_equal:today
```

Reason

```
required

string
```

---

Process

1. Employee membuka halaman Leave Request.
2. Employee mengisi Form.
3. Sistem melakukan Validasi.
4. Sistem mengecek apakah sudah ada Leave Request pada tanggal tersebut.
5. Sistem menyimpan data.
6. Status otomatis menjadi Pending.

---

# 7. Leave Request History

Implementasikan halaman History.

Kolom

- Submission Date
- Leave Date
- Type
- Status
- Admin Note

Pagination

```
10 Data / Page
```

Filter

- Status
- Start Date
- End Date

Employee hanya dapat melihat data miliknya sendiri.

---

# 8. Leave Request Detail

Implementasikan halaman Detail.

Menampilkan:

- Employee
- Leave Type
- Leave Date
- Reason
- Status
- Admin Note
- Created At
- Updated At

---

# 9. Leave Approval

Implementasikan Approval.

Actor

Admin

---

Process

1. Admin membuka daftar Leave Request.
2. Admin memilih salah satu pengajuan.
3. Admin membaca Detail.
4. Admin memilih Approve.
5. Admin mengisi Admin Note (opsional).
6. Status berubah menjadi Approved.
7. Attendance diperbarui sesuai Business Rules.

---

# 10. Leave Rejection

Implementasikan Rejection.

Actor

Admin

---

Process

1. Admin membuka Detail.
2. Admin memilih Reject.
3. Admin mengisi Admin Note (opsional).
4. Status berubah menjadi Rejected.

Attendance tidak berubah.

---

# 11. Attendance Integration

Implementasikan sinkronisasi Attendance.

Jika

Status

```
approved
```

dan

Type

```
leave
```

Attendance Status

```
leave
```

---

Jika

Status

```
approved
```

dan

Type

```
permission
```

Attendance Status

```
permission
```

---

Jika

Status

```
rejected
```

Attendance tidak berubah.

---

# 12. Business Rules

- Status awal selalu Pending.
- Employee hanya dapat membuat satu Leave Request pada satu tanggal.
- Employee tidak dapat mengubah Leave Request setelah dikirim.
- Employee hanya dapat membatalkan Leave Request dengan status Pending.
- Admin adalah satu-satunya Role yang dapat melakukan Approval atau Rejection.
- Attendance diperbarui hanya apabila Leave Request disetujui.

---

# 13. Form Request

Gunakan Laravel Form Request.

Minimal

```
StoreLeaveRequest

ApproveLeaveRequest

RejectLeaveRequest
```

Controller tidak boleh melakukan validasi secara langsung.

---

# 14. Service Layer

Business Logic ditempatkan pada

```
LeaveRequestService
```

Service bertanggung jawab untuk:

- Create Leave Request
- Leave History
- Leave Detail
- Leave Approval
- Leave Rejection
- Attendance Synchronization
- Business Rule Validation

Controller hanya menangani Request dan Response.

---

# 15. Views

Buat View berikut.

```
resources/views/leave/

index.blade.php

create.blade.php

show.blade.php

_form.blade.php
```

Gunakan

```
layouts/app.blade.php
```

---

# 16. UI Components

Gunakan komponen sesuai UI Guidelines.

Minimal

- Form
- Date Picker
- Select
- Textarea
- Badge
- Table
- Search
- Filter
- Pagination
- Modal
- Alert
- Empty State

---

# 17. Empty State

Leave Request History

```
No leave requests found.
```

Leave Monitoring

```
No leave requests available.
```

---

# 18. Activity Log

Catat aktivitas berikut.

- Create Leave Request
- Cancel Leave Request
- Leave Approval
- Leave Rejection

---

# 19. Deliverables

Task ini harus menghasilkan:

✅ Create Leave Request

✅ Leave Request History

✅ Leave Request Detail

✅ Leave Approval

✅ Leave Rejection

✅ Attendance Integration

✅ LeaveRequestService

✅ Form Request

✅ Search

✅ Filter

✅ Pagination

---

# 20. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Employee berhasil membuat Leave Request.
- Status awal Pending.
- Employee tidak dapat membuat Leave Request ganda pada tanggal yang sama.
- Admin berhasil melakukan Approval.
- Admin berhasil melakukan Rejection.
- Attendance diperbarui setelah Approval.
- Attendance tidak berubah setelah Rejection.
- Leave History berjalan.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Activity Log berjalan.

---

# 21. Expected Output

Employee dapat:

- Membuat Leave Request.
- Melihat Leave History.
- Melihat Status Leave Request.

Admin dapat:

- Melihat seluruh Leave Request.
- Melakukan Approval.
- Melakukan Rejection.
- Memberikan Admin Note.

Attendance diperbarui otomatis sesuai Business Rules.

Tidak terdapat Error.

---

# 22. Constraints

AI TIDAK BOLEH:

- Mengimplementasikan Reporting.
- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Mengubah Dashboard.

Seluruh implementasi harus mengikuti:

```
docs/10_LEAVE_REQUEST.md
```

---

# 23. Definition of Done

Task dinyatakan selesai apabila:

- Create Leave Request berjalan.
- Leave History berjalan.
- Leave Detail berjalan.
- Approval berjalan.
- Rejection berjalan.
- Attendance Integration berjalan.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Menggunakan Form Request.
- Menggunakan Service Layer.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-08-Reporting.
