
# TASK-02 — Database Implementation

Project:
Nafessa Attendance System

Task ID:
TASK-02

Priority:
High

Estimated Time:
1–2 Hours

Status:
Ready

---

# 1. Objective

Mengimplementasikan seluruh struktur database sesuai dokumen Database Design.

Task ini hanya berfokus pada implementasi database, migration, model, relasi, factory, dan seeder.

Tidak diperbolehkan mengimplementasikan business logic maupun tampilan aplikasi.

---

# 2. References

Seluruh implementasi WAJIB mengacu pada dokumen berikut.

```
docs/

01_PROJECT_CONVENTIONS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

12_PROJECT_STRUCTURE.md
```

---

# 3. Scope

Task ini hanya mencakup:

- Membuat Migration.
- Membuat Model.
- Membuat Relationship Model.
- Membuat Factory.
- Membuat Seeder.
- Menjalankan Migration.
- Menjalankan Seeder.

---

# 4. Out of Scope

Task ini TIDAK BOLEH mengerjakan:

- Authentication
- Authorization
- Dashboard
- Employee CRUD
- Attendance Logic
- Leave Request
- Reporting
- API
- Controller
- Service
- View
- Unit Test
- Feature Test

---

# 5. Database Tables

Implementasikan tabel berikut.

```
users

employees

work_schedules

attendance_records

leave_requests
```

Seluruh struktur harus sesuai dokumen:

```
docs/04_DATABASE_DESIGN.md
```

---

# 6. Migration

Buat migration untuk:

```
users

employees

work_schedules

attendance_records

leave_requests
```

Migration wajib memiliki:

- Primary Key
- Foreign Key
- Index
- Constraint
- Timestamp

Gunakan tipe data sesuai spesifikasi.

---

# 7. Foreign Key

Implementasikan seluruh relasi.

```
employees.user_id

→ users.id
```

```
attendance_records.employee_id

→ employees.id
```

```
attendance_records.work_schedule_id

→ work_schedules.id
```

```
leave_requests.employee_id

→ employees.id
```

Gunakan:

```
foreignId()

constrained()
```

apabila memungkinkan.

---

# 8. Index

Tambahkan Index sesuai dokumentasi.

Minimal:

```
employee_id

attendance_date

status

leave_date

user_id
```

Gunakan:

```
index()

unique()
```

sesuai kebutuhan.

---

# 9. Models

Buat Model berikut.

```
User

Employee

WorkSchedule

AttendanceRecord

LeaveRequest
```

---

# 10. Model Relationship

Implementasikan Relationship.

## User

```
hasOne(Employee)
```

---

## Employee

```
belongsTo(User)

hasMany(AttendanceRecord)

hasMany(LeaveRequest)
```

---

## AttendanceRecord

```
belongsTo(Employee)

belongsTo(WorkSchedule)
```

---

## LeaveRequest

```
belongsTo(Employee)
```

---

## WorkSchedule

```
hasMany(AttendanceRecord)
```

---

# 11. Fillable

Seluruh Model wajib menggunakan:

```
protected $fillable
```

Jangan menggunakan:

```
protected $guarded = [];
```

---

# 12. Attribute Casting

Gunakan Cast apabila diperlukan.

Contoh:

```
attendance_date

leave_date

check_in

check_out
```

menggunakan:

```
datetime

date
```

---

# 13. Factory

Buat Factory untuk:

```
EmployeeFactory

AttendanceRecordFactory

LeaveRequestFactory

WorkScheduleFactory
```

Factory harus menghasilkan data dummy yang valid.

---

# 14. Seeder

Buat Seeder berikut.

```
AdminUserSeeder

WorkScheduleSeeder

EmployeeSeeder

AttendanceSeeder

LeaveRequestSeeder
```

---

Buat:

```
DatabaseSeeder
```

untuk memanggil seluruh Seeder.

---

# 15. Default Data

Seeder harus membuat:

Admin

```
Username

admin
```

Role

```
admin
```

Password

```
password
```

Password wajib di-hash.

---

Work Schedule

```
Check In

08:00
```

```
Check Out

17:00
```

Late Tolerance

```
15 Minutes
```

---

Employee

Minimal

```
10 Employee
```

Status

```
active
```

---

Attendance

Minimal

```
30 Attendance Records
```

---

Leave Request

Minimal

```
10 Leave Requests
```

Status dibuat secara acak:

```
pending

approved

rejected
```

---

# 16. Migration Order

Pastikan urutan migration.

```
users

↓

employees

↓

work_schedules

↓

attendance_records

↓

leave_requests
```

---

# 17. Seeder Order

```
AdminUserSeeder

↓

WorkScheduleSeeder

↓

EmployeeSeeder

↓

AttendanceSeeder

↓

LeaveRequestSeeder
```

---

# 18. Validation

Pastikan:

- Seluruh Foreign Key valid.
- Seluruh Constraint berjalan.
- Tidak ada duplicate Employee Code.
- Tidak ada duplicate Username.

---

# 19. Deliverables

Task ini harus menghasilkan:

✅ Migration

✅ Model

✅ Relationship

✅ Factory

✅ Seeder

✅ DatabaseSeeder

---

# 20. Validation Checklist

Pastikan seluruh poin berikut berhasil.

- Migration berhasil dijalankan.
- Tidak terdapat Error Migration.
- Seluruh Foreign Key terbentuk.
- Seluruh Index terbentuk.
- Seeder berhasil dijalankan.
- Admin berhasil dibuat.
- Work Schedule berhasil dibuat.
- Employee berhasil dibuat.
- Attendance Dummy berhasil dibuat.
- Leave Request Dummy berhasil dibuat.

---

# 21. Expected Output

Perintah berikut berhasil dijalankan.

```
php artisan migrate:fresh --seed
```

Database berhasil dibuat.

Semua tabel tersedia.

Semua relasi berjalan.

Data dummy berhasil dibuat.

Tidak terdapat Error.

---

# 22. Constraints

AI TIDAK BOLEH:

- Membuat Controller.
- Membuat Service.
- Membuat API.
- Membuat Dashboard.
- Membuat Blade View.
- Membuat Business Logic.
- Mengubah struktur tabel.
- Mengubah nama tabel.
- Mengubah nama kolom.
- Mengubah relasi yang telah ditentukan.

Seluruh implementasi harus sesuai:

```
docs/04_DATABASE_DESIGN.md
```

---

# 23. Definition of Done

Task dinyatakan selesai apabila:

- Seluruh Migration berhasil dijalankan.
- Seluruh Model selesai dibuat.
- Seluruh Relationship selesai dibuat.
- Seluruh Factory selesai dibuat.
- Seluruh Seeder selesai dibuat.
- DatabaseSeeder berhasil dijalankan.
- Database dapat diinisialisasi menggunakan:

```
php artisan migrate:fresh --seed
```

- Database siap digunakan pada TASK-03-Authentication.
