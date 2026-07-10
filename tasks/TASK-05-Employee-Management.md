
# TASK-05 — Employee Management Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-05

Priority:
High

Estimated Time:
4–6 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Employee Management sesuai spesifikasi dokumentasi.

Task ini mencakup CRUD Employee, Employee Detail, Search, Filter, Pagination, Status Management, serta seluruh Business Rules yang berkaitan dengan data karyawan.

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

08_EMPLOYEE_MANAGEMENT.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Employee List
- Employee Detail
- Create Employee
- Update Employee
- Delete Employee
- Employee Search
- Employee Filter
- Employee Status
- Employee Service

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Attendance Module
- Leave Request Module
- Reporting Module
- Dashboard Widget
- Export
- Testing

---

# 5. Routes

Implementasikan Route berikut.

```
GET /employees

GET /employees/create

POST /employees

GET /employees/{id}

GET /employees/{id}/edit

PUT /employees/{id}

DELETE /employees/{id}
```

Seluruh Route hanya dapat diakses oleh Admin.

Middleware

```
auth

role:admin
```

---

# 6. Employee List

Implementasikan halaman daftar Employee.

Kolom

- Employee Code
- Full Name
- Position
- Phone
- Status
- Created At
- Action

Action

- View
- Edit
- Delete

---

Pagination

```
10 Data / Page
```

---

Sorting

```
Newest First
```

---

# 7. Search

Implementasikan pencarian berdasarkan:

- Employee Code
- Full Name
- Position

Gunakan Partial Matching.

---

# 8. Filter

Implementasikan Filter:

Status

```
active

inactive
```

Position

```
Semua Jabatan
```

Filter dapat digunakan bersamaan dengan Search.

---

# 9. Employee Detail

Implementasikan halaman Detail Employee.

Informasi

- Employee Code
- Full Name
- Username
- Position
- Phone
- Address
- Status
- Created At
- Updated At

Tambahkan Ringkasan:

- Total Attendance
- Total Leave Request

---

# 10. Create Employee

Implementasikan Form Create Employee.

Field

- Employee Code
- Full Name
- Position
- Phone
- Address
- Username
- Password
- Status

---

Validation

Employee Code

```
required

unique

max:20
```

---

Full Name

```
required

max:100
```

---

Position

```
required

max:100
```

---

Phone

```
nullable

max:20
```

---

Address

```
nullable
```

---

Username

```
required

unique

max:50
```

---

Password

```
required

min:8
```

---

Status

```
required

in:active,inactive
```

---

Password wajib di-hash menggunakan bcrypt.

---

# 11. Update Employee

Field yang dapat diubah

- Full Name
- Position
- Phone
- Address
- Status

Field yang tidak dapat diubah

- Employee Code
- Username

---

# 12. Delete Employee

Implementasikan Delete Employee.

Business Rules

Employee tidak boleh dihapus apabila:

- Memiliki Attendance Record.
- Memiliki Leave Request.

Gunakan Konfirmasi sebelum menghapus.

---

# 13. Employee Status

Status

```
active
```

Employee dapat Login.

---

Status

```
inactive
```

Employee tidak dapat Login.

---

# 14. Form Request

Gunakan Laravel Form Request.

Minimal

```
StoreEmployeeRequest

UpdateEmployeeRequest
```

Controller tidak boleh melakukan validasi secara langsung.

---

# 15. Service Layer

Business Logic ditempatkan pada

```
EmployeeService
```

Service bertanggung jawab untuk:

- Create Employee
- Update Employee
- Delete Employee
- Search Employee
- Filter Employee
- Validation Business Rules

Controller hanya menangani Request dan Response.

---

# 16. Views

Buat View berikut.

```
resources/views/employees/

index.blade.php

create.blade.php

edit.blade.php

show.blade.php

_form.blade.php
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
- Filter
- Table
- Pagination
- Button
- Badge
- Form
- Modal
- Alert
- Empty State

---

# 18. Empty State

Jika tidak terdapat Employee.

```
No employee records found.
```

---

# 19. Activity Log

Catat aktivitas berikut.

- Create Employee
- Update Employee
- Delete Employee
- Change Employee Status

---

# 20. Deliverables

Task ini harus menghasilkan:

✅ Employee List

✅ Employee Detail

✅ Create Employee

✅ Update Employee

✅ Delete Employee

✅ Search

✅ Filter

✅ Pagination

✅ EmployeeService

✅ Form Request

---

# 21. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Employee berhasil dibuat.
- Employee berhasil diperbarui.
- Employee berhasil dihapus sesuai Business Rules.
- Employee Code unik.
- Username unik.
- Password berhasil di-hash.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Activity Log berjalan.

---

# 22. Expected Output

Admin dapat:

- Melihat daftar Employee.
- Menambahkan Employee.
- Mengubah Employee.
- Menghapus Employee.
- Melakukan pencarian.
- Melakukan filter.

Employee tidak dapat mengakses modul ini.

Tidak terdapat Error.

---

# 23. Constraints

AI TIDAK BOLEH:

- Mengimplementasikan Attendance.
- Mengimplementasikan Leave Request.
- Mengimplementasikan Reporting.
- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Mengubah Dashboard.

Seluruh implementasi harus mengikuti:

```
docs/08_EMPLOYEE_MANAGEMENT.md
```

---

# 24. Definition of Done

Task dinyatakan selesai apabila:

- Employee CRUD berjalan.
- Search berjalan.
- Filter berjalan.
- Pagination berjalan.
- Password tersimpan dalam bentuk Hash.
- Business Rules diterapkan.
- Menggunakan Form Request.
- Menggunakan Service Layer.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-06-Attendance.
