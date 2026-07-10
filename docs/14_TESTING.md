
# Testing

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan strategi, ruang lingkup, skenario, serta standar pengujian pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi wajib dinyatakan lulus pengujian sebelum dianggap selesai.

---

# 2. Testing Objectives

Tujuan pengujian adalah:

- Memastikan seluruh fitur berjalan sesuai requirement.
- Memastikan seluruh business rule diterapkan dengan benar.
- Memastikan keamanan sistem.
- Memastikan validasi berjalan dengan baik.
- Memastikan tidak terdapat bug kritis.
- Memastikan aplikasi siap digunakan.

---

# 3. Testing Scope

Modul yang wajib diuji:

- Authentication
- Dashboard
- Employee Management
- Attendance
- Leave Request
- Reporting
- Profile
- Authorization

---

# 4. Testing Types

## Functional Testing

Menguji seluruh fungsi sesuai requirement.

---

## Integration Testing

Menguji komunikasi antar modul.

---

## Validation Testing

Menguji seluruh validasi input.

---

## Authorization Testing

Menguji hak akses berdasarkan Role.

---

## Security Testing

Menguji keamanan Authentication dan Authorization.

---

## Performance Testing

Menguji performa aplikasi.

---

## User Acceptance Testing (UAT)

Menguji apakah aplikasi memenuhi kebutuhan pengguna.

---

# 5. Test Environment

Environment

Development

---

Operating System

- Windows
- Linux

---

Browser

- Google Chrome
- Microsoft Edge
- Mozilla Firefox

---

Database

MySQL 8+

---

PHP

8.3+

---

Laravel

12

---

# 6. Authentication Test Cases

## AUTH-001

Scenario

Login menggunakan Username dan Password yang benar.

Expected Result

- Login berhasil.
- Session dibuat.
- Redirect sesuai Role.

---

## AUTH-002

Scenario

Username kosong.

Expected Result

Validation Error.

---

## AUTH-003

Scenario

Password kosong.

Expected Result

Validation Error.

---

## AUTH-004

Scenario

Password salah.

Expected Result

Login gagal.

---

## AUTH-005

Scenario

Logout.

Expected Result

Session dihapus.

---

## AUTH-006

Scenario

Mengakses halaman tanpa Login.

Expected Result

Redirect ke Login.

---

# 7. Employee Management Test Cases

## EMP-001

Scenario

Membuat Employee baru.

Expected Result

Employee berhasil dibuat.

---

## EMP-002

Scenario

Employee Code duplikat.

Expected Result

Validation Error.

---

## EMP-003

Scenario

Username duplikat.

Expected Result

Validation Error.

---

## EMP-004

Scenario

Mengubah Employee.

Expected Result

Data berhasil diperbarui.

---

## EMP-005

Scenario

Menghapus Employee tanpa relasi.

Expected Result

Employee berhasil dihapus.

---

## EMP-006

Scenario

Menghapus Employee yang memiliki Attendance.

Expected Result

Penghapusan ditolak.

---

# 8. Attendance Test Cases

## ATT-001

Scenario

Check In pertama.

Expected Result

Attendance berhasil dibuat.

---

## ATT-002

Scenario

Check In dua kali.

Expected Result

Ditolak.

---

## ATT-003

Scenario

Check Out setelah Check In.

Expected Result

Attendance berhasil diperbarui.

---

## ATT-004

Scenario

Check Out sebelum Check In.

Expected Result

Ditolak.

---

## ATT-005

Scenario

Employee melihat Attendance History.

Expected Result

Hanya data miliknya sendiri.

---

## ATT-006

Scenario

Admin melihat Attendance Monitoring.

Expected Result

Seluruh Attendance tampil.

---

# 9. Leave Request Test Cases

## LEAVE-001

Scenario

Membuat Leave Request.

Expected Result

Status Pending.

---

## LEAVE-002

Scenario

Leave Date kosong.

Expected Result

Validation Error.

---

## LEAVE-003

Scenario

Approve Leave Request.

Expected Result

Status berubah menjadi Approved.

---

## LEAVE-004

Scenario

Reject Leave Request.

Expected Result

Status berubah menjadi Rejected.

---

## LEAVE-005

Scenario

Employee mengakses Leave Request milik orang lain.

Expected Result

Forbidden.

---

# 10. Reporting Test Cases

## REP-001

Scenario

Menampilkan Attendance Report.

Expected Result

Data tampil sesuai filter.

---

## REP-002

Scenario

Filter berdasarkan Employee.

Expected Result

Hanya data Employee tersebut.

---

## REP-003

Scenario

Export PDF.

Expected Result

PDF berhasil diunduh.

---

## REP-004

Scenario

Export Excel.

Expected Result

Excel berhasil diunduh.

---

# 11. Authorization Test Cases

## ROLE-001

Scenario

Employee mengakses halaman Admin.

Expected Result

HTTP 403 Forbidden.

---

## ROLE-002

Scenario

Admin mengakses Dashboard.

Expected Result

Berhasil.

---

## ROLE-003

Scenario

Employee membuka Report.

Expected Result

Ditolak.

---

# 12. Validation Test Cases

Seluruh Form wajib diuji:

- Required Field
- Maximum Length
- Minimum Length
- Unique Field
- Invalid Format
- Empty Value

---

# 13. Security Test Cases

Pengujian meliputi:

- Authentication
- Authorization
- CSRF Protection
- Password Hashing
- Session Management
- Input Validation

---

# 14. Performance Test Cases

Pengujian meliputi:

- Dashboard Response < 2 detik.
- Attendance Query < 2 detik.
- Report Query < 3 detik.
- Export PDF berjalan normal.
- Export Excel berjalan normal.

---

# 15. Browser Compatibility

Aplikasi wajib berjalan pada:

- Google Chrome
- Microsoft Edge
- Mozilla Firefox

Versi browser yang didukung adalah versi stabil terbaru.

---

# 16. Acceptance Testing

Aplikasi dinyatakan diterima apabila:

- Seluruh Functional Test lulus.
- Seluruh Validation Test lulus.
- Seluruh Authorization Test lulus.
- Tidak terdapat Bug Critical.
- Tidak terdapat Data Corruption.
- Seluruh Business Rule terpenuhi.

---

# 17. Bug Classification

## Critical

Aplikasi tidak dapat digunakan.

---

## High

Fitur utama gagal berjalan.

---

## Medium

Fitur berjalan tetapi tidak sesuai requirement.

---

## Low

Kesalahan tampilan atau minor bug.

---

# 18. Regression Testing

Regression Test wajib dilakukan setelah:

- Penambahan fitur baru.
- Perubahan Business Rule.
- Perbaikan Bug.
- Refactoring.

---

# 19. Definition of Done

Suatu modul dinyatakan selesai apabila:

- Seluruh Test Case lulus.
- Tidak terdapat Bug Critical.
- Tidak terdapat Bug High.
- Seluruh Business Rule telah diuji.
- Seluruh Validation berjalan.
- Seluruh API menghasilkan Response sesuai spesifikasi.
- Seluruh UI berjalan dengan baik pada browser yang didukung.

---

# 20. Future Enhancement

- Automated Testing menggunakan PHPUnit.
- Browser Testing menggunakan Laravel Dusk.
- API Testing.
- Load Testing.
- Stress Testing.
- Security Penetration Testing.
- Continuous Integration (CI) Testing.
- Code Coverage Report.
- Static Code Analysis.
- Automated Regression Testing.
