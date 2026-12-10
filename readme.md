
# Nafessa Attendance System

[![CI](https://github.com/coxess/absensi-nafessaSnack/actions/workflows/ci.yml/badge.svg)](https://github.com/coxess/absensi-nafessaSnack/actions/workflows/ci.yml)

A web-based employee attendance management system developed for **UMKM Nafessa Snack** using **Laravel 12**, **Blade**, **Tailwind CSS**, and **MySQL**.

The system is designed to simplify attendance management, leave requests, employee administration, and attendance reporting while maintaining a clean, modular, and scalable architecture.

---

# Project Information

| Item           | Value                            |
| -------------- | -------------------------------- |
| Project Name   | Nafessa Attendance System        |
| Version        | 1.0                              |
| Status         | In Development                   |
| Architecture   | MVC + Service Layer              |
| Backend        | Laravel 12                       |
| Frontend       | Blade + Tailwind CSS + Alpine.js |
| Database       | MySQL 8+                         |
| Authentication | Laravel Breeze                   |
| PHP Version    | 8.3+                             |

---

# Features

## Authentication

- Login
- Logout
- Session Authentication
- Role Authorization
- Change Password
- Profile Management

---

## Dashboard

### Admin

- Dashboard Summary
- Attendance Summary
- Recent Attendance
- Pending Leave Requests
- Quick Actions

### Employee

- Attendance Status
- Work Schedule
- Attendance History
- Leave Request Summary
- Quick Actions

---

## Employee Management

- Employee List
- Employee Detail
- Create Employee
- Update Employee
- Delete Employee
- Search
- Filter
- Pagination
- Employee Status Management

---

## Attendance

- Check In
- Check Out
- Attendance History
- Attendance Monitoring
- Attendance Detail
- Working Duration
- Automatic Attendance Status

---

## Leave Request

- Create Leave Request
- Leave Request History
- Approval
- Rejection
- Attendance Integration

---

## Reporting

- Attendance Report
- Daily Report
- Monthly Report
- Employee Report
- Search
- Filter
- Export PDF
- Export Excel

---

# Technology Stack

## Backend

- Laravel 12
- PHP 8.3+

---

## Frontend

- Blade
- Tailwind CSS
- Alpine.js

---

## Database

- MySQL 8+

---

## Authentication

- Laravel Breeze

---

## Development Tools

- Composer
- Node.js
- NPM
- Git

---

# Project Structure

```text
nafessa-attendance-system/

├── app/
│   ├── Http/
│   ├── Models/
│   ├── Services/
│   ├── Policies/
│   ├── Providers/
│   └── Helpers/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│
├── storage/
│
├── tests/
│
├── docs/
│
├── tasks/
│
└── README.md
```

---

# Documentation

All project documentation is stored in the `docs/` directory.

```text
docs/

00_PROJECT_OVERVIEW.md

01_PROJECT_CONVENTIONS.md

02_PRODUCT_REQUIREMENTS.md

03_USER_ROLES.md

04_DATABASE_DESIGN.md

05_API_SPECIFICATION.md

06_AUTHENTICATION.md

07_DASHBOARD.md

08_EMPLOYEE_MANAGEMENT.md

09_ATTENDANCE.md

10_LEAVE_REQUEST.md

11_REPORTING.md

12_PROJECT_STRUCTURE.md

13_UI_GUIDELINES.md

14_TESTING.md

15_DEPLOYMENT.md
```

---

# Development Tasks

Implementation is divided into independent tasks located in the `tasks/` directory.

```text
tasks/

TASK-01-Project-Setup.md

TASK-02-Database.md

TASK-03-Authentication.md

TASK-04-Dashboard.md

TASK-05-Employee-Management.md

TASK-06-Attendance.md

TASK-07-Leave-Request.md

TASK-08-Reporting.md

TASK-09-Testing.md

TASK-10-Deployment.md
```

---

# Installation

Clone repository.

```bash
git clone <repository-url>

cd nafessa-attendance-system
```

---

Install PHP dependencies.

```bash
composer install
```

---

Install JavaScript dependencies.

```bash
npm install
```

---

Copy environment file.

```bash
cp .env.example .env
```

---

Generate application key.

```bash
php artisan key:generate
```

---

Configure database inside `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nafessa_attendance
DB_USERNAME=root
DB_PASSWORD=
```

---

Run database migration.

```bash
php artisan migrate --seed
```

---

Compile frontend assets.

```bash
npm run build
```

---

Start development server.

```bash
php artisan serve
```

---

# Default Account

Administrator

```text
Username

admin
```

Password

```text
password
```

> Credentials are intended for development purposes only.

---

# Development Workflow

Development follows the sequence below.

```text
Documentation

↓

Task

↓

Implementation

↓

Review

↓

Commit

↓

Next Task
```

Each implementation must follow exactly one task at a time.

---

# Coding Standards

The project follows the following standards.

- PSR-12
- SOLID Principles
- DRY
- KISS
- Service Layer Pattern
- RESTful Design
- Laravel Best Practices

---

# Architecture

```text
Browser

↓

Routes

↓

Middleware

↓

Controller

↓

Service

↓

Model

↓

Database
```

Business Logic must be implemented inside the Service Layer.

Controllers should only handle Requests and Responses.

---

# Branch Strategy

```text
main

develop

feature/*
```

Example.

```text
feature/authentication

feature/attendance

feature/reporting
```

---

# Commit Convention

```text
type(scope): description
```

Examples.

```text
feat(auth): implement login

feat(employee): create employee module

fix(attendance): prevent duplicate check-in

refactor(report): optimize report queries

docs(readme): update installation guide
```

---

# Testing

Before deployment, ensure:

- Feature Tests pass.
- Unit Tests pass.
- Validation Tests pass.
- Authorization Tests pass.
- No Critical Bugs.
- No High Severity Bugs.

Testing standards are documented in:

```text
docs/14_TESTING.md
```

---

# Deployment

Deployment instructions are documented in:

```text
docs/15_DEPLOYMENT.md
```

---

# Future Enhancements

- QR Code Attendance
- GPS Attendance
- Face Recognition
- Multi Shift
- Multi Branch
- Payroll Integration
- Push Notifications
- Progressive Web App (PWA)
- REST API
- Mobile Application

---

# License

This project was developed for **UMKM Nafessa Snack** as an academic and business information system project.

All rights reserved.
