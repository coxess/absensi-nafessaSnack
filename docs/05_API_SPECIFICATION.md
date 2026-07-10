
# API Specification

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan seluruh spesifikasi REST API yang digunakan pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi Backend, Frontend, Mobile (Future), maupun integrasi sistem wajib mengacu pada dokumen ini.

---

# 2. API Standards

## Architecture

REST API

---

## Data Format

```
JSON
```

---

## Authentication

Laravel Session Authentication (Web)

Future:

```
Laravel Sanctum
```

---

## Base URL

Development

```
http://localhost:8000/api
```

Production

```
https://domain.com/api
```

---

## Character Encoding

```
UTF-8
```

---

## Content Type

```
application/json
```

---

# 3. Standard Response

## Success Response

```json
{
    "success": true,
    "message": "Success",
    "data": {}
}
```

---

## Error Response

```json
{
    "success": false,
    "message": "Validation Error",
    "errors": {}
}
```

---

## Validation Error

```json
{
    "success": false,
    "message": "Validation Error",
    "errors": {
        "username": [
            "Username is required."
        ]
    }
}
```

---

## Unauthorized

```json
{
    "success": false,
    "message": "Unauthorized"
}
```

---

## Forbidden

```json
{
    "success": false,
    "message": "Forbidden"
}
```

---

## Not Found

```json
{
    "success": false,
    "message": "Data not found"
}
```

---

# 4. HTTP Status Code

| Code | Description           |
| ---- | --------------------- |
| 200  | Success               |
| 201  | Created               |
| 204  | No Content            |
| 400  | Bad Request           |
| 401  | Unauthorized          |
| 403  | Forbidden             |
| 404  | Not Found             |
| 422  | Validation Error      |
| 500  | Internal Server Error |

---

# 5. Authentication API

---

## Login

### Endpoint

```
POST /login
```

### Authentication

Public

---

### Request

```json
{
    "username": "admin",
    "password": "password"
}
```

---

### Validation

| Field    | Rule     |
| -------- | -------- |
| username | required |
| password | required |

---

### Success Response

```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {},
        "role": "admin"
    }
}
```

---

### Error Response

```json
{
    "success": false,
    "message": "Invalid username or password"
}
```

---

## Logout

### Endpoint

```
POST /logout
```

### Authentication

Required

---

### Success Response

```json
{
    "success": true,
    "message": "Logout successful"
}
```

---

# 6. Employee API

---

## Get Employee List

### Endpoint

```
GET /employees
```

Authentication

Admin

---

### Query Parameter

| Parameter | Type    |
| --------- | ------- |
| keyword   | string  |
| page      | integer |
| limit     | integer |

---

### Success Response

```json
{
    "success": true,
    "data": []
}
```

---

## Get Employee Detail

### Endpoint

```
GET /employees/{id}
```

Authentication

Admin

---

## Create Employee

### Endpoint

```
POST /employees
```

Authentication

Admin

---

### Request

```json
{
    "full_name": "",
    "employee_code": "",
    "position": "",
    "phone": "",
    "address": "",
    "username": "",
    "password": ""
}
```

---

### Validation

| Field         | Rule             |
| ------------- | ---------------- |
| full_name     | required         |
| employee_code | required, unique |
| position      | required         |
| username      | required, unique |
| password      | required, min:8  |

---

## Update Employee

### Endpoint

```
PUT /employees/{id}
```

Authentication

Admin

---

## Delete Employee

### Endpoint

```
DELETE /employees/{id}
```

Authentication

Admin

---

# 7. Attendance API

---

## Check In

### Endpoint

```
POST /attendance/check-in
```

Authentication

Employee

---

### Request

```json
{}
```

---

### Business Rules

- Employee harus login.
- Belum melakukan Check In hari ini.
- Menggunakan waktu server.
- Status otomatis dihitung.

---

### Success Response

```json
{
    "success": true,
    "message": "Check In successful"
}
```

---

## Check Out

### Endpoint

```
POST /attendance/check-out
```

Authentication

Employee

---

### Business Rules

- Sudah Check In.
- Belum Check Out.

---

### Success Response

```json
{
    "success": true,
    "message": "Check Out successful"
}
```

---

## Attendance History

### Endpoint

```
GET /attendance/history
```

Authentication

Employee

---

### Query Parameter

| Parameter  | Type |
| ---------- | ---- |
| start_date | date |
| end_date   | date |

---

## Attendance List

### Endpoint

```
GET /attendance
```

Authentication

Admin

---

### Query Parameter

| Parameter  | Type    |
| ---------- | ------- |
| employee   | integer |
| status     | string  |
| start_date | date    |
| end_date   | date    |
| page       | integer |

---

# 8. Leave Request API

---

## Create Leave Request

### Endpoint

```
POST /leave-requests
```

Authentication

Employee

---

### Request

```json
{
    "type": "leave",
    "leave_date": "2026-07-20",
    "reason": "Family Event"
}
```

---

### Validation

| Field      | Rule     |
| ---------- | -------- |
| type       | required |
| leave_date | required |
| reason     | required |

---

## My Leave Requests

### Endpoint

```
GET /leave-requests/my
```

Authentication

Employee

---

## Leave Request List

### Endpoint

```
GET /leave-requests
```

Authentication

Admin

---

## Approve Leave

### Endpoint

```
PUT /leave-requests/{id}/approve
```

Authentication

Admin

---

### Request

```json
{
    "admin_note": "Approved"
}
```

---

## Reject Leave

### Endpoint

```
PUT /leave-requests/{id}/reject
```

Authentication

Admin

---

### Request

```json
{
    "admin_note": "Rejected because ..."
}
```

---

# 9. Report API

---

## Attendance Report

### Endpoint

```
GET /reports/attendance
```

Authentication

Admin

---

### Query Parameter

| Parameter  | Type    |
| ---------- | ------- |
| employee   | integer |
| start_date | date    |
| end_date   | date    |

---

## Export PDF

### Endpoint

```
GET /reports/attendance/export/pdf
```

Authentication

Admin

---

## Export Excel

### Endpoint

```
GET /reports/attendance/export/excel
```

Authentication

Admin

---

# 10. Profile API

---

## My Profile

### Endpoint

```
GET /profile
```

Authentication

Required

---

## Update Profile

### Endpoint

```
PUT /profile
```

Authentication

Required

---

### Request

```json
{
    "phone": "",
    "address": ""
}
```

---

## Change Password

### Endpoint

```
PUT /profile/change-password
```

Authentication

Required

---

### Request

```json
{
    "current_password": "",
    "new_password": "",
    "confirm_password": ""
}
```

---

### Validation

| Field            | Rule              |
| ---------------- | ----------------- |
| current_password | required          |
| new_password     | required, min:8   |
| confirm_password | same:new_password |

---

# 11. Pagination Standard

Default

```
10 items/page
```

---

Response

```json
{
    "success": true,
    "data": [],
    "pagination": {
        "current_page": 1,
        "per_page": 10,
        "total": 100,
        "last_page": 10
    }
}
```

---

# 12. Filtering Standard

Filtering menggunakan Query Parameter.

Contoh

```
GET /attendance?status=late
```

```
GET /attendance?employee=5
```

```
GET /attendance?start_date=2026-07-01&end_date=2026-07-31
```

---

# 13. Sorting Standard

Contoh

```
GET /employees?sort=full_name
```

```
GET /attendance?sort=attendance_date
```

Default

```
DESC
```

---

# 14. Security Rules

- Seluruh endpoint selain Login wajib melalui Authentication.
- Seluruh endpoint Admin wajib menggunakan Middleware Role Admin.
- Employee hanya dapat mengakses data miliknya sendiri.
- Seluruh request wajib divalidasi.
- Seluruh response menggunakan format standar.
- Password tidak pernah dikirim kembali dalam response.
- Seluruh query menggunakan Eloquent ORM.

---

# 15. Future API

Endpoint berikut disiapkan untuk pengembangan berikutnya namun belum termasuk MVP.

```
POST /attendance/qr

POST /attendance/gps

POST /attendance/face-recognition

GET /dashboard/statistics

GET /notifications

POST /notifications/read

GET /payroll

POST /payroll
```
