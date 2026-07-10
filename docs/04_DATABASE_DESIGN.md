
# Database Design

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan struktur database yang digunakan pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi migration, model, relasi database, query, API, serta business rule wajib mengacu pada dokumen ini.

---

# 2. Database Management System

Database Engine

```
MySQL 8+
```

Character Set

```
utf8mb4
```

Collation

```
utf8mb4_unicode_ci
```

Timezone

```
Asia/Jakarta
```

Storage Engine

```
InnoDB
```

---

# 3. Database Principles

Seluruh tabel wajib mengikuti aturan berikut:

- Menggunakan Primary Key berupa `id`.
- Menggunakan Foreign Key pada relasi antar tabel.
- Menggunakan timestamp `created_at` dan `updated_at`.
- Menggunakan `deleted_at` hanya jika diperlukan (Soft Delete).
- Seluruh relasi menggunakan Foreign Key Constraint.
- Tidak diperbolehkan menyimpan data yang redundan.
- Menggunakan Eloquent ORM sebagai standar akses database.

---

# 4. Entity Relationship Diagram

```mermaid
erDiagram

users ||--|| employees : owns
employees ||--o{ attendance_records : has
employees ||--o{ leave_requests : creates
work_schedules ||--o{ attendance_records : validates

users {
    bigint id PK
    string username
    string password
    string role
}

employees {
    bigint id PK
    bigint user_id FK
    string employee_code
    string full_name
    string phone
    string address
    string position
    enum status
}

work_schedules {
    bigint id PK
    time check_in_time
    time check_out_time
    integer late_tolerance
}

attendance_records {
    bigint id PK
    bigint employee_id FK
    bigint work_schedule_id FK
    datetime check_in
    datetime check_out
    enum status
    integer work_duration
}

leave_requests {
    bigint id PK
    bigint employee_id FK
    enum type
    date leave_date
    text reason
    enum status
    text admin_note
}
```

---

# 5. Database Tables

| Table              | Description                            |
| ------------------ | -------------------------------------- |
| users              | Menyimpan akun login seluruh pengguna. |
| employees          | Menyimpan data karyawan.               |
| work_schedules     | Menyimpan konfigurasi jam kerja.       |
| attendance_records | Menyimpan data absensi harian.         |
| leave_requests     | Menyimpan data izin dan cuti.          |

---

# 6. Table Specification

---

## users

Description

Menyimpan akun autentikasi pengguna.

### Columns

| Column     | Type         | Constraint      |
| ---------- | ------------ | --------------- |
| id         | bigint       | PK              |
| username   | varchar(50)  | UNIQUE          |
| password   | varchar(255) | NOT NULL        |
| role       | enum         | admin, employee |
| created_at | timestamp    |                 |
| updated_at | timestamp    |                 |

---

### Index

```
PRIMARY(id)

UNIQUE(username)
```

---

## employees

Description

Menyimpan data identitas karyawan.

### Columns

| Column        | Type         | Constraint       |
| ------------- | ------------ | ---------------- |
| id            | bigint       | PK               |
| user_id       | bigint       | FK               |
| employee_code | varchar(20)  | UNIQUE           |
| full_name     | varchar(100) | NOT NULL         |
| phone         | varchar(20)  | NULL             |
| address       | text         | NULL             |
| position      | varchar(100) | NOT NULL         |
| status        | enum         | active, inactive |
| created_at    | timestamp    |                  |
| updated_at    | timestamp    |                  |

---

### Foreign Key

```
user_id

references users(id)
```

---

### Index

```
PRIMARY(id)

INDEX(user_id)

UNIQUE(employee_code)
```

---

## work_schedules

Description

Menyimpan aturan jam kerja perusahaan.

### Columns

| Column         | Type      | Constraint |
| -------------- | --------- | ---------- |
| id             | bigint    | PK         |
| check_in_time  | time      | NOT NULL   |
| check_out_time | time      | NOT NULL   |
| late_tolerance | integer   | default 0  |
| created_at     | timestamp |            |
| updated_at     | timestamp |            |

---

### Business Rules

- Hanya terdapat satu jadwal kerja aktif pada MVP.
- Perubahan jadwal hanya dapat dilakukan Admin.

---

## attendance_records

Description

Menyimpan seluruh aktivitas absensi.

### Columns

| Column           | Type      | Constraint                               |
| ---------------- | --------- | ---------------------------------------- |
| id               | bigint    | PK                                       |
| employee_id      | bigint    | FK                                       |
| work_schedule_id | bigint    | FK                                       |
| attendance_date  | date      | NOT NULL                                 |
| check_in         | datetime  | NULL                                     |
| check_out        | datetime  | NULL                                     |
| status           | enum      | present, late, absent, leave, permission |
| work_duration    | integer   | NULL                                     |
| created_at       | timestamp |                                          |
| updated_at       | timestamp |                                          |

---

### Foreign Key

```
employee_id

references employees(id)
```

```
work_schedule_id

references work_schedules(id)
```

---

### Index

```
PRIMARY(id)

INDEX(employee_id)

INDEX(attendance_date)

INDEX(status)
```

---

### Business Rules

- Satu karyawan hanya memiliki satu data absensi setiap hari.
- Check In hanya boleh dilakukan satu kali.
- Check Out hanya boleh dilakukan setelah Check In.
- Status ditentukan otomatis berdasarkan jam server.

---

## leave_requests

Description

Menyimpan seluruh pengajuan izin dan cuti.

### Columns

| Column      | Type      | Constraint                  |
| ----------- | --------- | --------------------------- |
| id          | bigint    | PK                          |
| employee_id | bigint    | FK                          |
| type        | enum      | leave, permission           |
| leave_date  | date      | NOT NULL                    |
| reason      | text      | NOT NULL                    |
| status      | enum      | pending, approved, rejected |
| admin_note  | text      | NULL                        |
| created_at  | timestamp |                             |
| updated_at  | timestamp |                             |

---

### Foreign Key

```
employee_id

references employees(id)
```

---

### Index

```
PRIMARY(id)

INDEX(employee_id)

INDEX(status)

INDEX(leave_date)
```

---

### Business Rules

- Status awal selalu `pending`.
- Hanya Admin yang dapat mengubah status.
- Employee tidak dapat mengubah pengajuan setelah diproses.

---

# 7. Relationships

| Parent         | Child              | Relationship |
| -------------- | ------------------ | ------------ |
| users          | employees          | One to One   |
| employees      | attendance_records | One to Many  |
| employees      | leave_requests     | One to Many  |
| work_schedules | attendance_records | One to Many  |

---

# 8. Cascade Rules

| Table                               | On Update | On Delete |
| ----------------------------------- | --------- | --------- |
| employees.user_id                   | CASCADE   | RESTRICT  |
| attendance_records.employee_id      | CASCADE   | RESTRICT  |
| attendance_records.work_schedule_id | CASCADE   | RESTRICT  |
| leave_requests.employee_id          | CASCADE   | RESTRICT  |

---

# 9. Constraints

- Username harus unik.
- Employee Code harus unik.
- Attendance Date wajib diisi.
- Leave Date wajib diisi.
- Password wajib di-hash.
- Role hanya dapat berupa `admin` atau `employee`.
- Status Employee hanya dapat berupa `active` atau `inactive`.
- Status Attendance hanya dapat berupa `present`, `late`, `absent`, `leave`, atau `permission`.
- Status Leave Request hanya dapat berupa `pending`, `approved`, atau `rejected`.

---

# 10. Migration Order

Migration harus dijalankan dengan urutan berikut:

```
1. users

2. employees

3. work_schedules

4. attendance_records

5. leave_requests
```

---

# 11. Seeder Order

Seeder dijalankan dengan urutan:

```
1. Admin User

2. Work Schedule

3. Employee

4. Attendance Dummy Data

5. Leave Request Dummy Data
```

---

# 12. Data Integrity Rules

- Employee tidak dapat dibuat tanpa User.
- Attendance tidak dapat dibuat tanpa Employee.
- Attendance harus mengacu pada Work Schedule aktif.
- Leave Request harus mengacu pada Employee yang aktif.
- Penghapusan User tidak diperbolehkan apabila masih memiliki Employee.
- Penghapusan Employee tidak diperbolehkan apabila masih memiliki Attendance atau Leave Request.

---

# 13. Performance Considerations

- Seluruh Foreign Key wajib memiliki Index.
- Kolom yang sering digunakan untuk pencarian wajib di-index.
- Query laporan harus menggunakan Index pada `attendance_date`, `status`, dan `employee_id`.
- Hindari N+1 Query dengan memanfaatkan Eager Loading.

---

# 14. Future Compatibility

Struktur database dirancang agar dapat dikembangkan untuk mendukung:

- Multi Work Schedule
- Multi Branch
- Shift Kerja
- Payroll
- GPS Attendance
- Face Recognition
- QR Code Attendance
- Mobile Application
- Audit Trail
