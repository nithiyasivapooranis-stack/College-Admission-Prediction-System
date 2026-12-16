<?php
/**
 * view_students.php — Printable / Export Student List
 * College Admission Prediction System
 *
 * Shows a clean, print-friendly table of all students.
 * Can also be used as a CSV export with ?export=csv
 */

require_once 'db.php';

// ── Optional CSV export ────────────────────────
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="students_' . date('Ymd_His') . '.csv"');

    $result = $conn->query("SELECT * FROM students ORDER BY student_id DESC");
    $out = fopen('php://output', 'w');

    // CSV Header row
    fputcsv($out, [
        'ID','Name','Email','Phone','Address','Gender','Community',
        'Maths','Physics','Chemistry',
        'Cutoff','Preferred Dept','Allotted Dept','Admission Status'
    ]);

    while ($row = $result->fetch_assoc()) {
        fputcsv($out, [
            $row['student_id'], $row['name'], $row['email'], $row['phone'],
            $row['address'], $row['gender'], $row['community'],
            $row['maths_mark'], $row['physics_mark'], $row['chemistry_mark'],
            $row['cutoff'], $row['preferred_department'],
            $row['allotted_department'], $row['admission_status']
        ]);
    }
    fclose($out);
    exit;
}

// ── Fetch all students ─────────────────────────
$result   = $conn->query("SELECT * FROM students ORDER BY cutoff DESC");
$students = $result->fetch_all(MYSQLI_ASSOC);
$total    = count($students);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>All Students — College Admission Prediction System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
  <style>
    @media print {
      .no-print { display: none !important; }
      body { background: #fff; }
      .admin-page { background: #fff; }
      .table thead th { background: #f1f5fb !important; -webkit-print-color-adjust: exact; }
    }
  </style>
</head>
<body class="admin-page">

<!-- Navbar (no print) -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top no-print" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
      <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
      <div>
        <span class="brand-title">CollegeAdmit</span>
        <small class="d-block brand-sub">Prediction System</small>
      </div>
    </a>
    <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
      <li class="nav-item"><a class="nav-link" href="index.html"><i class="fas fa-home me-1"></i>Home</a></li>
      <li class="nav-item"><a class="nav-link" href="admin.php"><i class="fas fa-shield-alt me-1"></i>Admin</a></li>
    </ul>
  </div>
</nav>

<!-- Page Header -->
<div class="admin-header no-print">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="mb-1"><i class="fas fa-list-alt me-2"></i>All Students List</h1>
        <p class="mb-0">Complete student allotment list sorted by cutoff (highest first)</p>
      </div>
      <div class="d-flex gap-2">
        <a href="?export=csv" class="btn btn-sm"
           style="background:#059669;color:#fff;border-radius:8px;padding:.5rem 1rem;font-weight:600">
          <i class="fas fa-file-csv me-1"></i>Export CSV
        </a>
        <button onclick="window.print()" class="btn btn-sm"
                style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2);
                       border-radius:8px;padding:.5rem 1rem;font-weight:600">
          <i class="fas fa-print me-1"></i>Print
        </button>
        <a href="admin.php" class="btn btn-sm"
           style="background:var(--primary);color:#fff;border-radius:8px;padding:.5rem 1rem;font-weight:600">
          <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
        </a>
      </div>
    </div>
  </div>
</div>

<div class="container py-4">

  <!-- Print header (only shows on print) -->
  <div class="d-none d-print-block text-center mb-4">
    <h2 style="font-family:'Poppins',sans-serif;font-weight:800">College Admission Prediction System</h2>
    <h4 style="font-family:'Poppins',sans-serif">Student Allotment List</h4>
    <p style="color:#64748b;font-size:.85rem">Generated on: <?= date('d M Y, H:i A') ?> &nbsp;|&nbsp; Total Students: <?= $total ?></p>
    <hr/>
  </div>

  <!-- Summary bar -->
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
    <span style="font-weight:600;color:var(--navy)">
      <i class="fas fa-users me-2" style="color:var(--primary)"></i>
      Total: <strong><?= $total ?></strong> students
    </span>
    <span style="font-size:.82rem;color:var(--gray-500)">
      Sorted by Cutoff (Highest First)
    </span>
  </div>

  <!-- Table -->
  <div class="admin-table-card">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Community</th>
            <th>Maths</th>
            <th>Physics</th>
            <th>Chemistry</th>
            <th>Cutoff</th>
            <th>Preferred</th>
            <th>Allotted</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($students)): ?>
          <tr>
            <td colspan="13" class="text-center py-5" style="color:var(--gray-500)">
              <i class="fas fa-inbox fa-2x d-block mb-2" style="color:#cbd5e1"></i>
              No students registered yet.
              <a href="register.php" style="color:var(--primary);font-weight:600">Register now →</a>
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($students as $i => $s): ?>
          <tr>
            <td style="color:var(--gray-500);font-weight:500"><?= $s['student_id'] ?></td>
            <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
            <td style="color:var(--gray-500)"><?= htmlspecialchars($s['email']) ?></td>
            <td><?= htmlspecialchars($s['phone']) ?></td>
            <td><?= htmlspecialchars($s['gender']) ?></td>
            <td><?= htmlspecialchars($s['community']) ?></td>
            <td><?= $s['maths_mark'] ?></td>
            <td><?= $s['physics_mark'] ?></td>
            <td><?= $s['chemistry_mark'] ?></td>
            <td><strong style="color:var(--primary)"><?= $s['cutoff'] ?></strong></td>
            <td>
              <span class="dept-pill dp-<?= $s['preferred_department'] ?>">
                <?= htmlspecialchars($s['preferred_department']) ?>
              </span>
            </td>
            <td>
              <span class="dept-pill dp-<?= $s['allotted_department'] ?>">
                <?= htmlspecialchars($s['allotted_department']) ?>
              </span>
            </td>
            <td>
              <?php if ($s['admission_status'] === 'Admitted'): ?>
                <span style="background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:100px;
                             font-size:.72rem;font-weight:700">Admitted</span>
              <?php else: ?>
                <span style="background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:100px;
                             font-size:.72rem;font-weight:700">Waitlisted</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div><!-- /container -->

<!-- Footer -->
<footer class="site-footer no-print" style="padding:1.5rem 0;margin-top:3rem">
  <div class="container">
    <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
      <p class="mb-0 text-white-50 small">© 2025 College Admission Prediction System</p>
      <p class="mb-0 text-white-50 small">Built with <i class="fas fa-heart text-danger mx-1"></i>PHP + MySQL + Bootstrap</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  window.addEventListener('scroll', () => {
    document.getElementById('mainNavbar').classList.toggle('scrolled', window.scrollY > 50);
  });
</script>
</body>
</html>
