-- ============================================================
-- setup.sql — Database & Table Creation Script
-- College Admission Prediction System
--
-- HOW TO USE:
--   Option 1: Paste this in phpMyAdmin > SQL tab and click Go
--   Option 2: Import via phpMyAdmin > Import > choose this file
--   Option 3: mysql -u root -p < setup.sql   (command line)
-- ============================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS college_admission_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Step 2: Select the database
USE college_admission_db;

-- Step 3: Create the students table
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

-- Step 4 (Optional): Insert sample data for testing
INSERT INTO students
  (name, email, phone, address, gender, community,
   maths_mark, physics_mark, chemistry_mark,
   preferred_department, cutoff, allotted_department, admission_status)
VALUES
  ('Arjun Kumar',    'arjun@mail.com',    '9876543210', 'Chennai, TN',    'Male',   'OC',  98, 95, 92, 'CSE',   196.50, 'CSE',   'Admitted'),
  ('Priya Sharma',   'priya@mail.com',    '9123456780', 'Coimbatore, TN', 'Female', 'BC',  92, 88, 86, 'IT',    185.00, 'IT',    'Admitted'),
  ('Rahul Verma',    'rahul@mail.com',    '9988776655', 'Madurai, TN',    'Male',   'MBC', 88, 82, 80, 'ECE',   177.00, 'ECE',   'Admitted'),
  ('Sneha Patel',    'sneha@mail.com',    '8877665544', 'Salem, TN',      'Female', 'SC',  85, 78, 76, 'EEE',   163.00, 'EEE',   'Admitted'),
  ('Vikram Singh',   'vikram@mail.com',   '7766554433', 'Trichy, TN',     'Male',   'BC',  75, 70, 68, 'Civil', 144.00, 'Civil', 'Waitlisted'),
  ('Deepa Nair',     'deepa@mail.com',    '9012345678', 'Chennai, TN',    'Female', 'OC',  96, 92, 90, 'CSE',   193.00, 'CSE',   'Admitted'),
  ('Manoj Reddy',    'manoj@mail.com',    '8901234567', 'Vellore, TN',    'Male',   'BCM', 90, 86, 84, 'IT',    181.00, 'IT',    'Admitted');
