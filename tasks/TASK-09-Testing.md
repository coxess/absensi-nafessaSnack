
# TASK-09 — Testing

Project:
Nafessa Attendance System

Task ID:
TASK-09

Priority:
High

Estimated Time:
3–5 Hours

Status:
Ready

---

# 1. Objective

Melakukan pengujian terhadap seluruh modul aplikasi untuk memastikan implementasi sesuai dengan requirement, business rules, serta standar kualitas yang telah ditetapkan.

Task ini mencakup Functional Testing, Integration Testing, Authorization Testing, Validation Testing, Security Testing, dan User Acceptance Testing (UAT).

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

02_PRODUCT_REQUIREMENTS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

05_API_SPECIFICATION.md

14_TESTING.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Feature Test
- Unit Test
- Validation Test
- Authorization Test
- Integration Test
- Manual Testing
- Bug Verification
- Regression Testing

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Penambahan fitur baru
- Perubahan Database
- Perubahan Business Rules
- Refactor besar
- Deployment

Bug yang ditemukan boleh diperbaiki apabila tidak mengubah requirement.

---

# 5. Testing Framework

Gunakan:

```
PHPUnit
```

Laravel Testing

```
Feature Test

Unit Test
```

---

# 6. Feature Test

Implementasikan Feature Test untuk modul berikut.

```
Authentication

Dashboard

Employee

Attendance

Leave Request

Reporting
```

---

# 7. Unit Test

Implementasikan Unit Test untuk:

```
AuthenticationService

DashboardService

EmployeeService

AttendanceService

LeaveRequestService

ReportService
```

Pastikan seluruh Business Logic utama diuji.

---

# 8. Authentication Testing

Lakukan pengujian berikut.

- Login berhasil.
- Login gagal.
- Logout berhasil.
- Session dibuat.
- Session dihapus.
- Password Hash berjalan.
- Redirect sesuai Role.
- Middleware berjalan.

---

# 9. Employee Testing

Lakukan pengujian berikut.

- Create Employee.
- Update Employee.
- Delete Employee.
- Search Employee.
- Filter Employee.
- Pagination.
- Employee Code unik.
- Username unik.
- Status Active.
- Status Inactive.

---

# 10. Attendance Testing

Lakukan pengujian berikut.

- Check In.
- Double Check In.
- Check Out.
- Check Out sebelum Check In.
- Attendance History.
- Attendance Monitoring.
- Working Duration.
- Attendance Status.

---

# 11. Leave Request Testing

Lakukan pengujian berikut.

- Create Leave Request.
- Duplicate Leave Request.
- Approval.
- Rejection.
- Attendance Integration.
- Leave History.
- Leave Detail.

---

# 12. Reporting Testing

Lakukan pengujian berikut.

- Attendance Report.
- Daily Report.
- Monthly Report.
- Employee Report.
- Search.
- Filter.
- Export PDF.
- Export Excel.
- Report Summary.

---

# 13. Authorization Testing

Pastikan:

Admin

- Dapat mengakses seluruh modul Admin.

Employee

- Tidak dapat mengakses modul Admin.
- Hanya dapat mengakses data miliknya sendiri.

Guest

- Tidak dapat mengakses halaman yang memerlukan Login.

---

# 14. Validation Testing

Seluruh Form wajib diuji.

Minimal:

- Required Field.
- Invalid Data.
- Empty Data.
- Duplicate Data.
- Maximum Length.
- Minimum Length.
- Invalid Date.
- Invalid Status.

---

# 15. Security Testing

Lakukan pengujian terhadap:

- Authentication.
- Authorization.
- CSRF Protection.
- Password Hashing.
- Session Management.
- Input Validation.

Pastikan tidak terdapat akses tanpa otorisasi.

---

# 16. Performance Testing

Pastikan:

Dashboard

```
< 2 Detik
```

Attendance

```
< 2 Detik
```

Reporting

```
< 3 Detik
```

Export PDF dan Excel tetap berjalan dengan baik pada data dalam jumlah besar.

---

# 17. Regression Testing

Lakukan Regression Test terhadap seluruh modul setelah perbaikan bug.

Pastikan:

- Tidak terdapat fitur yang rusak.
- Tidak terdapat perubahan Business Rules.
- Tidak terdapat Error baru.

---

# 18. Bug Verification

Seluruh Bug yang ditemukan harus:

- Direproduksi.
- Diperbaiki.
- Diuji kembali.
- Didokumentasikan.

Bug Critical dan High wajib diselesaikan sebelum aplikasi dinyatakan siap.

---

# 19. Deliverables

Task ini harus menghasilkan:

✅ Feature Test

✅ Unit Test

✅ Manual Testing Report

✅ Bug Fix

✅ Regression Test

✅ UAT Checklist

---

# 20. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Authentication lulus.
- Dashboard lulus.
- Employee lulus.
- Attendance lulus.
- Leave Request lulus.
- Reporting lulus.
- Authorization lulus.
- Validation lulus.
- Security lulus.
- Performance memenuhi standar.
- Tidak terdapat Bug Critical.
- Tidak terdapat Bug High.

---

# 21. Expected Output

Seluruh fitur berjalan sesuai requirement.

Business Rules diterapkan.

Role berjalan dengan benar.

Tidak terdapat Error.

Seluruh Test Case pada:

```
docs/14_TESTING.md
```

berhasil dilalui.

---

# 22. Constraints

AI TIDAK BOLEH:

- Menambah fitur baru.
- Mengubah struktur Database.
- Mengubah Business Rules.
- Mengubah API Specification.
- Mengubah UI tanpa alasan yang jelas.
- Menghapus Test Case.

Perbaikan hanya dilakukan untuk Bug yang ditemukan selama proses Testing.

---

# 23. Definition of Done

Task dinyatakan selesai apabila:

- Seluruh Feature Test lulus.
- Seluruh Unit Test lulus.
- Seluruh Validation Test lulus.
- Seluruh Authorization Test lulus.
- Seluruh Regression Test lulus.
- Tidak terdapat Bug Critical.
- Tidak terdapat Bug High.
- Aplikasi siap untuk Deployment.
- Siap melanjutkan ke TASK-10-Deployment.
