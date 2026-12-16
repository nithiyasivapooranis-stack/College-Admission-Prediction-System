<?php
/**
 * admin.php — Admin Dashboard
 * College Admission Prediction System
 *
 * Features:
 *  - Total student count
 *  - Department-wise student count
 *  - Search students by name
 *  - Delete student record
 *  - View all student records in a paginated table
 */

require_once 'db.php';

// ── Handle DELETE request ──────────────────────
$deleteMsg = '';
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delId   = intval($_GET['delete']);
    $delStmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $delStmt->bind_param('i', $delId);
    if ($delStmt->execute() && $delStmt->affected_rows > 0) {
        $deleteMsg = 'success';
    } else {
        $deleteMsg = 'error';
    }
    $delStmt->close();
    // Redirect to remove GET param from URL (PRG pattern)
    header("Location: admin.php?msg=$deleteMsg");
    exit;
}
$msg = $_GET['msg'] ?? '';

// ── Search filter ──────────────────────────────
$search     = trim($_GET['search'] ?? '');
$deptFilter = trim($_GET['dept']   ?? '');

// ── Build query ────────────────────────────────
$where  = [];
$params = [];
$types  = '';

if ($search !== '') {
    $where[]  = 'name LIKE ?';
    $params[] = "%$search%";
    $types   .= 's';
}
if ($deptFilter !== '') {
    $where[]  = 'allotted_department = ?';
    $params[] = $deptFilter;
    $types   .= 's';
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Total records (for filtered count)
$countSQL = "SELECT COUNT(*) as total FROM students $whereSQL";
$countStmt = $conn->prepare($countSQL);
if ($params) $countStmt->bind_param($types, ...$params);
$countStmt->execute();
$totalFiltered = $countStmt->get_result()->fetch_assoc()['total'];
$countStmt->close();

// Fetch matching students
$studentsSQL = "SELECT * FROM students $whereSQL ORDER BY student_id DESC";
$studStmt = $conn->prepare($studentsSQL);
if ($params) $studStmt->bind_param($types, ...$params);
$studStmt->execute();
$students = $studStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$studStmt->close();

// ── Dashboard stats ────────────────────────────
// Overall totals
$statsResult = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(allotted_department = 'CSE')   AS cse,
        SUM(allotted_department = 'IT')    AS it,
        SUM(allotted_department = 'ECE')   AS ece,
        SUM(allotted_department = 'EEE')   AS eee,
        SUM(allotted_department = 'Civil') AS civil,
        SUM(admission_status = 'Admitted') AS admitted,
        ROUND(AVG(cutoff), 1)              AS avg_cutoff,
        MAX(cutoff)                        AS max_cutoff
     FROM students"
);
$stats = $statsResult->fetch_assoc();

// ── Helper: dept icon ─────────────────────────
function deptIcon($dept) {
    $icons = [
        'CSE'   => 'fas fa-laptop-code',
        'IT'    => 'fas fa-network-wired',
        'ECE'   => 'fas fa-microchip',
        'EEE'   => 'fas fa-bolt',
        'Civil' => 'fas fa-hard-hat',
    ];
    return $icons[$dept] ?? 'fas fa-university';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard — College Admission Prediction System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body class="admin-page">

<!-- ── Navbar ─────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.html">
      <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
      <div>
        <span class="brand-title">CollegeAdmit</span>
        <small class="d-block brand-sub">Prediction System</small>
      </div>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="index.html"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus me-1"></i>Register</a></li>
        <li class="nav-item"><a class="nav-link nav-admin-btn active" href="admin.php"><i class="fas fa-shield-alt me-1"></i>Admin Dashboard</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ── Admin Header ────────────────────────────── -->
<div class="admin-header">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <div>
        <h1 class="mb-1"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h1>
        <p class="mb-0">Manage all student registrations and admission allotments</p>
      </div>
      <div class="d-flex gap-2">
        <a href="register.php" class="btn btn-sm"
           style="background:var(--primary);color:#fff;border-radius:8px;padding:.5rem 1rem;font-weight:600">
          <i class="fas fa-user-plus me-1"></i>New Registration
        </a>
        <a href="view_students.php" class="btn btn-sm"
           style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2);border-radius:8px;padding:.5rem 1rem;font-weight:600">
          <i class="fas fa-download me-1"></i>Export View
        </a>
      </div>
    </div>
  </div>
</div>

<div class="container pb-5">

  <!-- ── Flash messages ──────────────────────── -->
  <?php if ($msg === 'success'): ?>
  <div class="alert-success-custom mb-4">
    <i class="fas fa-check-circle me-2"></i>
    <strong>Student record deleted successfully.</strong>
  </div>
  <?php elseif ($msg === 'error'): ?>
  <div class="alert-error-custom mb-4">
    <i class="fas fa-exclamation-circle me-2"></i>
    <strong>Error:</strong> Could not delete the student record.
  </div>
  <?php endif; ?>

  <!-- ── Stats Row ───────────────────────────── -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="admin-stat-card">
        <div class="admin-stat-icon blue"><i class="fas fa-users"></i></div>
        <div>
          <div class="admin-stat-num"><?= $stats['total'] ?? 0 ?></div>
          <div class="admin-stat-label">Total Students</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="admin-stat-card">
        <div class="admin-stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
          <div class="admin-stat-num"><?= $stats['admitted'] ?? 0 ?></div>
          <div class="admin-stat-label">Admitted</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="admin-stat-card">
        <div class="admin-stat-icon purple"><i class="fas fa-chart-line"></i></div>
        <div>
          <div class="admin-stat-num"><?= $stats['avg_cutoff'] ?? '—' ?></div>
          <div class="admin-stat-label">Avg. Cutoff</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="admin-stat-card">
        <div class="admin-stat-icon amber"><i class="fas fa-trophy"></i></div>
        <div>
          <div class="admin-stat-num"><?= $stats['max_cutoff'] ?? '—' ?></div>
          <div class="admin-stat-label">Highest Cutoff</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Department-wise Count ───────────────── -->
  <div class="row g-3 mb-4">
    <?php
    $deptStats = [
      'CSE'   => ['cse',   'fas fa-laptop-code', '#1a56db', '#eff6ff'],
      'IT'    => ['it',    'fas fa-network-wired','#7c3aed','#f5f3ff'],
      'ECE'   => ['ece',   'fas fa-microchip',   '#059669', '#ecfdf5'],
      'EEE'   => ['eee',   'fas fa-bolt',        '#d97706', '#fffbeb'],
      'Civil' => ['civil', 'fas fa-hard-hat',    '#dc2626', '#fef2f2'],
    ];
    foreach ($deptStats as $dName => [$key, $icon, $color, $bg]):
    ?>
    <div class="col-6 col-md">
      <div class="admin-stat-card" style="border-left:4px solid <?= $color ?>">
        <div class="admin-stat-icon" style="background:<?= $bg ?>;color:<?= $color ?>">
          <i class="<?= $icon ?>"></i>
        </div>
        <div>
          <div class="admin-stat-num" style="color:<?= $color ?>"><?= $stats[$key] ?? 0 ?></div>
          <div class="admin-stat-label"><?= $dName ?></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ── Student Table ───────────────────────── -->
  <div class="admin-table-card">
    <div class="admin-table-header">
      <h5><i class="fas fa-table me-2" style="color:var(--primary)"></i>
        Student Records
        <span style="background:#eff6ff;color:var(--primary);padding:2px 10px;border-radius:100px;
                     font-size:.72rem;font-weight:700;margin-left:8px"><?= $totalFiltered ?></span>
      </h5>

      <!-- Search & Filter Form -->
      <form method="GET" action="admin.php" class="d-flex align-items-center gap-2 flex-wrap">
        <div class="search-wrap">
          <i class="fas fa-search"></i>
          <input type="text" name="search" class="search-input"
                 placeholder="Search by name…"
                 value="<?= htmlspecialchars($search) ?>"/>
        </div>
        <select name="dept" class="form-select form-select-sm"
                style="width:auto;border-radius:8px;border:1.5px solid #e2e8f0;font-size:.82rem">
          <option value="">All Depts</option>
          <?php foreach (['CSE','IT','ECE','EEE','Civil'] as $d): ?>
          <option value="<?= $d ?>" <?= ($deptFilter === $d) ? 'selected' : '' ?>><?= $d ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-primary-custom"
                style="padding:.42rem 1rem;font-size:.82rem">
          <i class="fas fa-filter me-1"></i>Filter
        </button>
        <?php if ($search || $deptFilter): ?>
        <a href="admin.php" class="btn btn-sm"
           style="background:#fef2f2;color:#dc2626;border:1px solid #fca5a5;border-radius:8px;padding:.42rem .85rem;font-size:.82rem">
          <i class="fas fa-times me-1"></i>Clear
        </a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Student Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Community</th>
            <th>Maths</th>
            <th>Physics</th>
            <th>Chemistry</th>
            <th>Cutoff</th>
            <th>Preferred</th>
            <th>Allotted Dept</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($students)): ?>
          <tr>
            <td colspan="14" class="text-center py-5" style="color:var(--gray-500)">
              <i class="fas fa-inbox fa-2x d-block mb-2" style="color:#cbd5e1"></i>
              <?= $search || $deptFilter ? 'No students match your filter.' : 'No students registered yet.' ?>
              <?php if (!$search && !$deptFilter): ?>
              <br/><a href="register.php" style="color:var(--primary);font-weight:600">Register first student →</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php else: ?>
          <?php foreach ($students as $i => $s): ?>
          <tr>
            <td style="color:var(--gray-500);font-weight:500"><?= $s['student_id'] ?></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div style="width:34px;height:34px;border-radius:10px;background:#eff6ff;color:var(--primary);
                            display:flex;align-items:center;justify-content:center;font-weight:700;
                            font-size:.82rem;flex-shrink:0">
                  <?= strtoupper(substr($s['name'],0,1)) ?>
                </div>
                <strong><?= htmlspecialchars($s['name']) ?></strong>
              </div>
            </td>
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
                <i class="<?= deptIcon($s['allotted_department']) ?> me-1"></i>
                <?= htmlspecialchars($s['allotted_department']) ?>
              </span>
            </td>
            <td>
              <?php if ($s['admission_status'] === 'Admitted'): ?>
                <span style="background:#d1fae5;color:#065f46;padding:3px 10px;border-radius:100px;
                             font-size:.72rem;font-weight:700">
                  <i class="fas fa-check me-1"></i>Admitted
                </span>
              <?php else: ?>
                <span style="background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:100px;
                             font-size:.72rem;font-weight:700">
                  <i class="fas fa-clock me-1"></i>Waitlisted
                </span>
              <?php endif; ?>
            </td>
            <td>
              <!-- Delete with confirmation -->
              <a href="admin.php?delete=<?= $s['student_id'] ?>"
                 class="btn-delete"
                 onclick="return confirm('Delete <?= htmlspecialchars(addslashes($s['name'])) ?>\'s record? This cannot be undone.')">
                <i class="fas fa-trash-alt me-1"></i>Delete
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div><!-- /table-responsive -->

    <!-- Table footer info -->
    <?php if (!empty($students)): ?>
    <div style="padding:.75rem 1.5rem;border-top:1px solid #f1f5f9;
                font-size:.78rem;color:var(--gray-500);
                display:flex;justify-content:space-between;flex-wrap:wrap;gap:.5rem">
      <span>Showing <strong><?= count($students) ?></strong> of <strong><?= $stats['total'] ?></strong> students</span>
      <span>
        <?php if ($search): ?><strong>Search:</strong> "<?= htmlspecialchars($search) ?>"<?php endif; ?>
        <?php if ($deptFilter): ?> &nbsp;|&nbsp; <strong>Dept:</strong> <?= $deptFilter ?><?php endif; ?>
      </span>
    </div>
    <?php endif; ?>

  </div><!-- /admin-table-card -->

</div><!-- /container -->

<!-- Footer -->
<footer class="site-footer" style="padding:1.5rem 0;margin-top:3rem">
  <div class="container">
    <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
      <p class="mb-0 text-white-50 small">© 2025 College Admission Prediction System — Admin Panel</p>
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
