
# TASK-03 — Authentication Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-03

Priority:
High

Estimated Time:
2–4 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh modul Authentication sesuai spesifikasi pada dokumentasi.

Task ini mencakup Login, Logout, Session Management, Authorization, Profile, dan Change Password.

Implementasi harus menggunakan Laravel Breeze sebagai dasar Authentication.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

03_USER_ROLES.md

05_API_SPECIFICATION.md

06_AUTHENTICATION.md

12_PROJECT_STRUCTURE.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Authentication
- Authorization
- Login
- Logout
- Middleware
- Role Checking
- Session Management
- Profile
- Change Password

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Dashboard
- Employee CRUD
- Attendance
- Leave Request
- Reporting
- Business Logic modul lain
- Dashboard Widget
- Export
- Testing

---

# 5. Authentication

Implementasikan Login menggunakan Laravel Breeze.

Gunakan:

```
Session Authentication
```

Field Login

```
Username

Password
```

Bukan menggunakan Email.

---

# 6. Login

Halaman Login harus memiliki:

- Username
- Password
- Login Button

---

Validation

Username

```
required
```

Password

```
required
```

---

Process

1. User membuka halaman Login.
2. User mengisi Username.
3. User mengisi Password.
4. Sistem melakukan Validasi.
5. Sistem mencari Username.
6. Sistem memverifikasi Password.
7. Sistem membuat Session.
8. Sistem menentukan Role.
9. Redirect ke Dashboard.

---

Success

```
Login successful.
```

---

Error

```
Username is required.

Password is required.

Invalid username or password.

Your account is inactive.
```

---

# 7. Logout

Implementasikan Logout.

Process

1. User klik Logout.
2. Session dihapus.
3. Redirect ke Login.

---

Success

```
Logout successful.
```

---

# 8. Session Management

Session dibuat setelah Login berhasil.

Session dihapus ketika:

- Logout
- Session Expired
- Session Invalid

Session Timeout

```
120 Minutes
```

Gunakan Session Regeneration setelah Login.

---

# 9. Role Authorization

Role yang digunakan

```
admin

employee
```

---

Admin

Redirect

```
/dashboard
```

---

Employee

Redirect

```
/dashboard
```

Dashboard akan menyesuaikan Role.

---

# 10. Middleware

Implementasikan Middleware.

```
auth

guest

role:admin

role:employee
```

Seluruh Route wajib menggunakan Middleware yang sesuai.

---

# 11. Route Protection

Public

```
GET /login

POST /login
```

---

Protected

```
POST /logout

GET /profile

PUT /profile

PUT /profile/change-password
```

---

Admin Route

```
/dashboard

/employees

/work-schedules

/attendance

/leave-requests

/reports
```

---

Employee Route

```
/dashboard

/my-attendance

/check-in

/check-out

/my-leave
```

---

# 12. Profile

Implementasikan halaman Profile.

Employee dapat mengubah:

- Phone
- Address

---

Admin dapat mengubah:

- Phone
- Address

---

Tidak boleh mengubah:

- Username
- Role
- Employee Code

---

# 13. Change Password

Implementasikan:

```
Current Password

New Password

Confirm Password
```

Validation

Current Password

```
required
```

---

New Password

```
required

min:8
```

---

Confirm Password

Harus sama dengan Password Baru.

---

Password wajib di-hash menggunakan bcrypt.

---

# 14. Form Request

Gunakan Laravel Form Request.

Minimal:

```
LoginRequest

UpdateProfileRequest

ChangePasswordRequest
```

Controller tidak boleh melakukan validasi secara langsung.

---

# 15. Services

Business Logic Authentication ditempatkan pada:

```
AuthenticationService
```

Business Logic Profile ditempatkan pada:

```
ProfileService
```

Controller hanya menangani Request dan Response.

---

# 16. Deliverables

Task ini harus menghasilkan:

✅ Login

✅ Logout

✅ Session Management

✅ Middleware

✅ Role Authorization

✅ Profile

✅ Change Password

✅ Form Request

✅ Authentication Service

✅ Profile Service

---

# 17. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Login berhasil.
- Logout berhasil.
- Password diverifikasi menggunakan Hash.
- Session dibuat.
- Session dihapus saat Logout.
- Redirect sesuai Role.
- Middleware berjalan.
- Employee tidak dapat mengakses halaman Admin.
- Admin dapat mengakses seluruh halaman Admin.
- Change Password berjalan.
- Profile berhasil diperbarui.

---

# 18. Expected Output

Authentication berjalan sepenuhnya.

Halaman Login dapat digunakan.

Halaman Profile dapat digunakan.

Logout berjalan.

Middleware berjalan.

Role berjalan.

Belum terdapat Dashboard.

Belum terdapat Employee CRUD.

Belum terdapat Attendance.

Belum terdapat Leave Request.

Belum terdapat Reporting.

---

# 19. Constraints

AI TIDAK BOLEH:

- Membuat Dashboard.
- Membuat CRUD Employee.
- Membuat Attendance.
- Membuat Leave Request.
- Membuat Reporting.
- Mengubah struktur Database.
- Mengubah API Specification.
- Mengubah Business Rules.

Seluruh implementasi harus mengikuti:

```
docs/06_AUTHENTICATION.md
```

---

# 20. Definition of Done

Task dinyatakan selesai apabila:

- Login berjalan.
- Logout berjalan.
- Session Management berjalan.
- Middleware berjalan.
- Authorization berjalan.
- Profile berjalan.
- Change Password berjalan.
- Password tersimpan dalam bentuk Hash.
- Seluruh Route terlindungi sesuai Role.
- Tidak terdapat Error.
- Siap melanjutkan ke TASK-04-Dashboard.
