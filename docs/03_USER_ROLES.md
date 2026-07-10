
# User Roles & Permissions

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh role, hak akses, batasan akses, serta permission yang digunakan pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi authentication, authorization, middleware, menu, API, dan business rule wajib mengacu pada dokumen ini.

---

# 2. User Roles

Sistem hanya memiliki dua role utama.

| Role     | Description                                                |
| -------- | ---------------------------------------------------------- |
| admin    | Memiliki akses penuh terhadap seluruh sistem.              |
| employee | Hanya dapat mengakses data dan aktivitas miliknya sendiri. |

Tidak diperbolehkan menambahkan role lain tanpa perubahan requirement.

---

# 3. Admin Role

## Description

Admin merupakan pemilik UMKM atau pegawai yang dipercaya untuk mengelola sistem.

Admin bertanggung jawab terhadap seluruh data operasional aplikasi.

---

## Responsibilities

- Mengelola data karyawan.
- Mengelola akun pengguna.
- Mengatur jam kerja.
- Melihat seluruh data absensi.
- Memverifikasi izin dan cuti.
- Melihat dashboard.
- Membuat laporan.
- Mencetak laporan.

---

## Dashboard Access

Admin dapat melihat:

- Total Karyawan
- Hadir Hari Ini
- Terlambat
- Izin
- Cuti
- Belum Absen
- Grafik Kehadiran
- Aktivitas Terbaru

---

## Employee Management

Admin dapat:

✅ Menambah karyawan

✅ Mengubah data karyawan

✅ Menghapus karyawan

✅ Melihat detail karyawan

✅ Mengaktifkan akun

✅ Menonaktifkan akun

---

## Attendance

Admin dapat:

- Melihat seluruh absensi.
- Melakukan pencarian.
- Melakukan filter.
- Melihat detail absensi.
- Mengoreksi data absensi apabila diperlukan sesuai kebijakan operasional.

Admin tidak melakukan Check In maupun Check Out sebagai bagian dari proses operasional sistem.

---

## Leave Request

Admin dapat:

- Melihat seluruh pengajuan.
- Menyetujui pengajuan.
- Menolak pengajuan.
- Memberikan catatan pada hasil verifikasi.

---

## Reporting

Admin dapat:

- Melihat laporan harian.
- Melihat laporan bulanan.
- Melakukan filter laporan.
- Mencetak laporan.
- Mengekspor laporan.

---

## Settings

Admin dapat:

- Mengatur jam kerja.
- Mengubah profil sendiri.
- Mengubah password sendiri.

---

# 4. Employee Role

## Description

Employee merupakan pengguna yang bekerja pada UMKM Nafessa Snack.

Employee hanya memiliki akses terhadap data miliknya sendiri.

---

## Responsibilities

- Login.
- Check In.
- Check Out.
- Melihat riwayat absensi.
- Mengajukan izin atau cuti.
- Mengubah profil sendiri.
- Mengubah password sendiri.

---

## Dashboard Access

Employee dapat melihat:

- Status absensi hari ini.
- Riwayat absensi.
- Status pengajuan izin.
- Informasi jam kerja.

Employee tidak dapat melihat data karyawan lain.

---

## Attendance

Employee dapat:

- Melakukan Check In.
- Melakukan Check Out.
- Melihat histori absensi sendiri.

Employee tidak dapat:

- Mengubah data absensi.
- Menghapus data absensi.
- Mengubah jam absensi.
- Melihat absensi pengguna lain.

---

## Leave Request

Employee dapat:

- Membuat pengajuan.
- Melihat status pengajuan.
- Membatalkan pengajuan yang masih berstatus Pending.

Employee tidak dapat:

- Menyetujui pengajuan.
- Menolak pengajuan.
- Mengubah pengajuan yang telah diproses.

---

## Employee Profile

Employee dapat:

- Mengubah password.
- Mengubah nomor telepon.
- Mengubah alamat.

Employee tidak dapat mengubah:

- Nama.
- Username.
- Role.
- Status akun.

---

# 5. Permission Matrix

| Module                   | Admin | Employee |
| ------------------------ | :---: | :------: |
| Login                    |  ✅  |    ✅    |
| Logout                   |  ✅  |    ✅    |
| Dashboard                |  ✅  |    ✅    |
| Employee List            |  ✅  |    ❌    |
| Employee Detail          |  ✅  |    ❌    |
| Create Employee          |  ✅  |    ❌    |
| Update Employee          |  ✅  |    ❌    |
| Delete Employee          |  ✅  |    ❌    |
| Work Schedule            |  ✅  |    ❌    |
| Check In                 |  ❌  |    ✅    |
| Check Out                |  ❌  |    ✅    |
| Attendance History (Own) |  ❌  |    ✅    |
| Attendance History (All) |  ✅  |    ❌    |
| Leave Request            |  ❌  |    ✅    |
| Leave Approval           |  ✅  |    ❌    |
| Reports                  |  ✅  |    ❌    |
| Export Reports           |  ✅  |    ❌    |
| Update Own Profile       |  ✅  |    ✅    |
| Update Own Password      |  ✅  |    ✅    |

---

# 6. Route Authorization

## Public Route

```
/login
```

---

## Authenticated Route

```
/logout

/profile

/change-password
```

---

## Admin Route

```
/dashboard

/employees

/work-schedules

/attendance

/leave-requests

/reports

/settings
```

Middleware

```
auth

role:admin
```

---

## Employee Route

```
/dashboard

/my-attendance

/check-in

/check-out

/my-leave

/profile
```

Middleware

```
auth

role:employee
```

---

# 7. API Authorization

## Admin API

Admin dapat mengakses seluruh endpoint administrasi.

Contoh:

```
GET /api/employees

POST /api/employees

PUT /api/employees/{id}

DELETE /api/employees/{id}

GET /api/reports

PUT /api/leave-requests/{id}/approve
```

---

## Employee API

Employee hanya dapat mengakses endpoint miliknya sendiri.

Contoh:

```
POST /api/check-in

POST /api/check-out

GET /api/my-attendance

POST /api/leave-request

GET /api/profile
```

---

# 8. Security Rules

Employee tidak boleh:

- Mengakses URL Admin.
- Mengakses API Admin.
- Melihat data employee lain.
- Mengubah role.
- Mengubah jam kerja.
- Mengubah laporan.
- Mengubah data absensi.

Admin memiliki akses penuh terhadap seluruh modul sesuai kebutuhan operasional.

---

# 9. Session Rules

Seluruh pengguna wajib login sebelum mengakses sistem.

Session akan berakhir apabila:

- Logout.
- Session timeout.
- Session dihapus oleh server.

Pengguna harus melakukan login kembali setelah session berakhir.

---

# 10. Audit Rules

Seluruh aktivitas berikut harus dapat dicatat dalam log sistem:

- Login.
- Logout.
- Pembuatan data karyawan.
- Perubahan data karyawan.
- Penghapusan data karyawan.
- Approval izin.
- Penolakan izin.
- Perubahan jam kerja.

---

# 11. Acceptance Criteria

## Admin

- Dapat mengakses seluruh menu administrasi.
- Tidak dapat mengakses halaman Employee yang bersifat personal melalui endpoint khusus pengguna.
- Seluruh aksi CRUD berjalan sesuai permission.

---

## Employee

- Hanya dapat mengakses data miliknya sendiri.
- Tidak dapat mengakses menu Admin.
- Tidak dapat memodifikasi data pengguna lain.
- Dapat melakukan Check In.
- Dapat melakukan Check Out.
- Dapat membuat pengajuan izin.
- Dapat melihat status pengajuan.

---

# 12. Future Compatibility

Dokumen ini disusun agar dapat dikembangkan di masa depan dengan penambahan role baru seperti:

- supervisor
- manager
- hr

Penambahan role tersebut tidak termasuk dalam ruang lingkup MVP dan memerlukan perubahan requirement sebelum diimplementasikan.
