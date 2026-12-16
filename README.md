# 🎓 College Admission Prediction System
### PHP + MySQL + Bootstrap | Run with XAMPP

---

## 📁 Folder Structure

```
college_admission_system/
├── index.html          ← Home Page (static HTML)
├── style.css           ← All styles (shared across pages)
├── db.php              ← MySQL database connection
├── register.php        ← Student registration form + result
├── admin.php           ← Admin dashboard (view, search, delete)
├── view_students.php   ← Printable student list + CSV export
├── setup.sql           ← Database & table creation SQL script
└── README.md           ← This setup guide
```

---

## ⚙️ Prerequisites

- **XAMPP** installed on Windows/Mac/Linux
  - Download: https://www.apachefriends.org/
- A modern web browser (Chrome, Firefox, Edge)

---

## 🚀 Step-by-Step Setup

### Step 1 — Place Files in XAMPP

1. Open your XAMPP installation folder
2. Navigate to: `C:\xampp\htdocs\`  *(Windows)*
   or `/Applications/XAMPP/htdocs/`  *(macOS)*
3. Create a new folder: **`college_admission_system`**
4. Copy **all 7 files** into that folder

Your path should look like:
```
C:\xampp\htdocs\college_admission_system\index.html
C:\xampp\htdocs\college_admission_system\style.css
C:\xampp\htdocs\college_admission_system\db.php
...
```

---

### Step 2 — Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both status lights should turn green ✅

---

### Step 3 — Create Database in phpMyAdmin

**Method A: Using the SQL script (recommended)**

1. Open browser → go to: `http://localhost/phpmyadmin`
2. Click **Import** tab in the top menu
3. Click **Choose File** → select `setup.sql`
4. Click **Go** at the bottom
5. You'll see: `college_admission_db` created with the `students` table

**Method B: Manual SQL**

1. Open: `http://localhost/phpmyadmin`
2. Click **SQL** tab
3. Paste and run:

```sql
CREATE DATABASE IF NOT EXISTS college_admission_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE college_admission_db;

CREATE TABLE IF NOT EXISTS students (
    student_id          INT AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(100)  NOT NULL,
    email               VARCHAR(100)  NOT NULL,
    phone               VARCHAR(15)   NOT NULL,
    address             TEXT,
    gender              VARCHAR(20),
    community           VARCHAR(50),
    maths_mark          INT           NOT NULL DEFAULT 0,
    physics_mark        INT           NOT NULL DEFAULT 0,
    chemistry_mark      INT           NOT NULL DEFAULT 0,
    preferred_department VARCHAR(100),
    cutoff              FLOAT         NOT NULL DEFAULT 0,
    allotted_department VARCHAR(100),
    admission_status    VARCHAR(50),
    created_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

### Step 4 — Run the Project

Open your browser and go to:

```
http://localhost/college_admission_system/
```

---

## 🌐 Page URLs

| Page               | URL                                                      |
|--------------------|----------------------------------------------------------|
| 🏠 Home            | `http://localhost/college_admission_system/`             |
| 📝 Register        | `http://localhost/college_admission_system/register.php` |
| 🛡️ Admin Dashboard | `http://localhost/college_admission_system/admin.php`    |
| 📋 View Students   | `http://localhost/college_admission_system/view_students.php` |

---

## 🔢 Cutoff Formula

```
Cutoff = Maths + Physics/2 + Chemistry/2
```

**Example:** Maths=98, Physics=94, Chemistry=90
```
Cutoff = 98 + 94/2 + 90/2 = 98 + 47 + 45 = 190
```

---

## 🏛️ Department Allotment Rules

| Cutoff Range | Department                           |
|-------------|--------------------------------------|
| > 190       | CSE — Computer Science Engineering   |
| 180 – 189   | IT — Information Technology          |
| 170 – 179   | ECE — Electronics & Communication    |
| 160 – 169   | EEE — Electrical & Electronics       |
| < 160       | Civil Engineering                     |

---

## 🛠️ Features Summary

| Feature                       | File               |
|-------------------------------|--------------------|
| Home page with hero section   | `index.html`       |
| Student registration form     | `register.php`     |
| Cutoff calculation + result   | `register.php`     |
| Department allotment display  | `register.php`     |
| Database connection           | `db.php`           |
| Admin dashboard               | `admin.php`        |
| Search by name & dept filter  | `admin.php`        |
| Delete student record         | `admin.php`        |
| Department-wise counts        | `admin.php`        |
| Print-friendly student list   | `view_students.php`|
| CSV export                    | `view_students.php?export=csv` |

---

## 🔧 Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page / 500 error | Enable PHP errors: add `ini_set('display_errors',1);` to db.php |
| Cannot connect to DB | Ensure MySQL is started in XAMPP; check db.php credentials |
| Page not found | Verify files are in `htdocs/college_admission_system/` |
| Table not found | Run `setup.sql` in phpMyAdmin |

---

## 📝 Technologies Used

- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Font Awesome 6
- **Backend:** PHP 8.x (MySQLi with Prepared Statements)
- **Database:** MySQL 8.x via XAMPP
- **Fonts:** Google Fonts (Poppins)
- **Server:** Apache (via XAMPP)
