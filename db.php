<?php
/**
 * db.php — Database Connection File
 * College Admission Prediction System
 *
 * Include this file in any PHP page that needs
 * database access:  require_once 'db.php';
 *
 * XAMPP Default Credentials:
 *   Host    : localhost
 *   Username: root
 *   Password: (empty)
 *   Database: college_admission_db
 */

// ── Database Configuration ──────────────────────
define('DB_HOST',     'localhost');
define('DB_USER',     'root');
define('DB_PASS',     '');          // Leave empty for XAMPP default
define('DB_NAME',     'college_admission_db');
define('DB_CHARSET',  'utf8mb4');

// ── Create MySQLi Connection ────────────────────
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ── Check Connection ────────────────────────────
if ($conn->connect_error) {
    // In production, log this error instead of displaying it
    die("
        <div style='font-family:sans-serif;background:#fef2f2;border:1px solid #fca5a5;
                    color:#991b1b;padding:1.5rem;border-radius:10px;max-width:600px;margin:3rem auto;'>
            <h3 style='margin:0 0 .5rem'><i class='fas fa-exclamation-triangle'></i> Database Connection Failed</h3>
            <p style='margin:0'>Error: " . htmlspecialchars($conn->connect_error) . "</p>
            <hr style='border-color:#fca5a5;margin:1rem 0'/>
            <p style='margin:0;font-size:.85rem'>
                Make sure XAMPP is running and the database
                <strong>college_admission_db</strong> exists in phpMyAdmin.
            </p>
        </div>
    ");
}

// ── Set character encoding ──────────────────────
$conn->set_charset(DB_CHARSET);
?>
