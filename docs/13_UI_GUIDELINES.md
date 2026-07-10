
# UI Guidelines

Project:
Nafessa Attendance System

Version:
1.0

Status:
Approved

---

# 1. Purpose

Dokumen ini mendefinisikan standar desain antarmuka (UI) yang digunakan pada Aplikasi Absensi UMKM Nafessa Snack.

Seluruh implementasi halaman, komponen, warna, tipografi, ikon, layout, dan interaksi pengguna wajib mengikuti dokumen ini.

---

# 2. Design Principles

UI harus mengikuti prinsip berikut:

- Simple
- Clean
- Consistent
- Responsive
- Accessible
- Easy to Learn
- Fast to Navigate

Seluruh halaman harus memiliki tampilan yang konsisten.

---

# 3. Layout Structure

Seluruh halaman menggunakan struktur berikut.

```text
+------------------------------------------------------+

Navbar

+------------------------------------------------------+

Sidebar | Main Content

|

|

|

+------------------------------------------------------+

Footer

+------------------------------------------------------+
```

---

# 4. Color Palette

## Primary

```
#2563EB
```

---

## Secondary

```
#1E293B
```

---

## Success

```
#16A34A
```

---

## Warning

```
#F59E0B
```

---

## Danger

```
#DC2626
```

---

## Background

```
#F8FAFC
```

---

## White

```
#FFFFFF
```

---

## Border

```
#E5E7EB
```

---

## Text Primary

```
#111827
```

---

## Text Secondary

```
#6B7280
```

---

# 5. Typography

Font Family

```
Inter
```

Fallback

```
sans-serif
```

---

Heading 1

```
32px

Bold
```

---

Heading 2

```
24px

Bold
```

---

Heading 3

```
20px

Semi Bold
```

---

Body

```
16px

Regular
```

---

Small Text

```
14px
```

---

Caption

```
12px
```

---

# 6. Spacing

Base Unit

```
8px
```

Spacing

```
8

16

24

32

40

48
```

---

# 7. Border Radius

Small

```
6px
```

Medium

```
10px
```

Large

```
16px
```

---

# 8. Shadow

Card

```
shadow-md
```

---

Modal

```
shadow-lg
```

---

Dropdown

```
shadow
```

---

# 9. Buttons

## Primary Button

Color

Primary

Text

White

Action

Main Action

---

## Secondary Button

Outline

Primary

---

## Success Button

Green

---

## Danger Button

Red

---

## Disabled Button

Gray

Tidak dapat diklik.

---

# 10. Forms

Seluruh Form memiliki:

- Label
- Placeholder
- Validation Message
- Required Indicator

---

Input Height

```
44px
```

---

Border

```
1px
```

---

Focus

Primary Color

---

# 11. Tables

Seluruh tabel memiliki:

- Search
- Pagination
- Sorting
- Responsive
- Empty State

---

Columns harus rata kiri kecuali data numerik.

---

# 12. Badges

## Present

Green

---

## Late

Orange

---

## Leave

Blue

---

## Permission

Purple

---

## Absent

Red

---

## Pending

Yellow

---

## Approved

Green

---

## Rejected

Red

---

# 13. Cards

Seluruh Dashboard menggunakan Card.

Isi Card:

- Icon
- Title
- Value

Optional

- Description

---

# 14. Icons

Menggunakan

```
Heroicons
```

---

Contoh

Dashboard

Users

Clock

Calendar

Report

Logout

Settings

Profile

Search

Filter

Download

Edit

Delete

---

# 15. Navigation

Sidebar berisi:

Admin

- Dashboard
- Employees
- Attendance
- Leave Requests
- Reports
- Work Schedule
- Profile

---

Employee

- Dashboard
- Attendance
- Leave Requests
- Profile

---

# 16. Breadcrumb

Seluruh halaman selain Dashboard menggunakan Breadcrumb.

Contoh

```text
Dashboard

>

Employees

>

Create Employee
```

---

# 17. Empty State

Jika data kosong tampilkan:

Icon

Judul

Deskripsi

Action Button

Contoh

```
No attendance records found.
```

---

# 18. Loading State

Gunakan:

- Spinner
- Skeleton Loading

Loading tidak boleh memblokir seluruh halaman apabila tidak diperlukan.

---

# 19. Toast Notification

## Success

Green

Contoh

```
Employee created successfully.
```

---

## Error

Red

Contoh

```
Validation failed.
```

---

## Warning

Yellow

---

## Info

Blue

---

# 20. Modal

Digunakan untuk:

- Delete Confirmation
- Approval
- Rejection
- Logout Confirmation

Modal harus memiliki:

- Title
- Description
- Cancel Button
- Confirm Button

---

# 21. Responsive Design

Desktop

```
≥1024px
```

---

Tablet

```
768px–1023px
```

---

Mobile

```
≤767px
```

Sidebar pada Mobile berubah menjadi Drawer.

---

# 22. Accessibility

Seluruh Form memiliki Label.

Seluruh Button memiliki Tooltip apabila diperlukan.

Kontras warna memenuhi standar WCAG.

Seluruh halaman dapat digunakan menggunakan Keyboard.

---

# 23. Page Structure

Seluruh halaman memiliki urutan berikut:

Page Title

↓

Breadcrumb

↓

Action Button

↓

Filter

↓

Content

↓

Pagination

---

# 24. Module UI

## Login

- Username
- Password
- Login Button

---

## Dashboard

- Summary Cards
- Recent Attendance
- Quick Actions

---

## Employee

- Search
- Filter
- Table
- CRUD Modal

---

## Attendance

- Check In Button
- Check Out Button
- Attendance History

---

## Leave Request

- Leave Form
- History
- Status Badge

---

## Reporting

- Filter
- Report Table
- Export PDF
- Export Excel

---

# 25. Error Page

## 401

Unauthorized

---

## 403

Forbidden

---

## 404

Not Found

---

## 500

Internal Server Error

Seluruh Error Page menggunakan layout yang konsisten.

---

# 26. Definition of Done

Implementasi UI dianggap selesai apabila:

- Konsisten dengan seluruh halaman.
- Responsive.
- Accessible.
- Mengikuti Color Palette.
- Mengikuti Typography.
- Mengikuti Component Standard.
- Tidak terdapat Layout Shift.
- Tidak terdapat Overflow pada Desktop, Tablet, maupun Mobile.

---

# 27. Future Enhancement

- Dark Mode.
- Theme Customization.
- Multi Language.
- Animation.
- Advanced Dashboard Widgets.
- Progressive Web App (PWA).
- Offline UI State.
- User Theme Preference.
- Accessibility Enhancement.
- Design System Documentation.
