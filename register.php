<?php
/**
 * register.php — Student Registration + Cutoff Calculation + Result
 * College Admission Prediction System
 *
 * Handles:
 *  1. Displays the registration form (GET)
 *  2. Processes form submission, calculates cutoff,
 *     determines department, saves to DB (POST)
 *  3. Shows result page with allotment details
 */

require_once 'db.php';

// ── Initialize variables ─────────────────────────
$errors      = [];
$success     = false;
$studentData = [];

// ────────────────────────────────────────────────
// PROCESS FORM SUBMISSION (POST)
// ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ── 1. Sanitize & Retrieve Input ─────────────
    $name        = trim(htmlspecialchars($_POST['name']        ?? ''));
    $email       = trim(htmlspecialchars($_POST['email']       ?? ''));
    $phone       = trim(htmlspecialchars($_POST['phone']       ?? ''));
    $address     = trim(htmlspecialchars($_POST['address']     ?? ''));
    $gender      = trim(htmlspecialchars($_POST['gender']      ?? ''));
    $community   = trim(htmlspecialchars($_POST['community']   ?? ''));
    $maths       = intval($_POST['maths']       ?? 0);
    $physics     = intval($_POST['physics']     ?? 0);
    $chemistry   = intval($_POST['chemistry']   ?? 0);
    $preferred   = trim(htmlspecialchars($_POST['preferred_department'] ?? ''));

    // ── 2. Validation ────────────────────────────
    if (empty($name))      $errors[] = 'Student name is required.';
    if (empty($email))     $errors[] = 'Email address is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (empty($phone))     $errors[] = 'Phone number is required.';
    if (!preg_match('/^[0-9]{10}$/', $phone))       $errors[] = 'Phone must be exactly 10 digits.';
    if (empty($address))   $errors[] = 'Address is required.';
    if (empty($gender))    $errors[] = 'Please select your gender.';
    if (empty($community)) $errors[] = 'Please select your community.';
    if (empty($preferred)) $errors[] = 'Please select a preferred department.';

    foreach (['maths' => $maths, 'physics' => $physics, 'chemistry' => $chemistry] as $subj => $mark) {
        if ($mark < 0 || $mark > 100) {
            $errors[] = ucfirst($subj) . ' mark must be between 0 and 100.';
        }
    }

    // ── 3. Cutoff Formula & Department Allotment ─
    if (empty($errors)) {
        // Cutoff = Maths + Physics/2 + Chemistry/2
        $cutoff = $maths + ($physics / 2) + ($chemistry / 2);
        $cutoff = round($cutoff, 2);

        // Department allotment based on cutoff range
        if ($cutoff > 190) {
            $dept = 'CSE';
            $deptFull = 'Computer Science Engineering';
        } elseif ($cutoff >= 180) {
            $dept = 'IT';
            $deptFull = 'Information Technology';
        } elseif ($cutoff >= 170) {
            $dept = 'ECE';
            $deptFull = 'Electronics & Communication Engineering';
        } elseif ($cutoff >= 160) {
            $dept = 'EEE';
            $deptFull = 'Electrical & Electronics Engineering';
        } else {
            $dept = 'Civil';
            $deptFull = 'Civil Engineering';
        }

        // Admission status based on cutoff
        $admissionStatus = ($cutoff >= 160) ? 'Admitted' : 'Waitlisted';

        // ── 4. Save to Database ───────────────────
        $stmt = $conn->prepare(
            "INSERT INTO students
             (name, email, phone, address, gender, community,
              maths_mark, physics_mark, chemistry_mark,
              preferred_department, cutoff,
              allotted_department, admission_status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
           'ssssssiiisdss',
            $name, $email, $phone, $address, $gender, $community,
            $maths, $physics, $chemistry,
            $preferred, $cutoff, $dept, $admissionStatus
        );

        if ($stmt->execute()) {
            $success = true;
            $studentData = [
                'name'             => $name,
                'email'            => $email,
                'phone'            => $phone,
                'gender'           => $gender,
                'community'        => $community,
                'maths'            => $maths,
                'physics'          => $physics,
                'chemistry'        => $chemistry,
                'preferred'        => $preferred,
                'cutoff'           => $cutoff,
                'dept'             => $dept,
                'dept_full'        => $deptFull,
                'admission_status' => $admissionStatus,
                'student_id'       => $conn->insert_id,
            ];
        } else {
            $errors[] = 'Database error: ' . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}

// ── Helper: department icon ──────────────────────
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
  <title><?= $success ? 'Admission Result' : 'Student Registration' ?> — College Admission Prediction System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css"/>
</head>
<body>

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
        <li class="nav-item"><a class="nav-link active" href="register.php"><i class="fas fa-user-plus me-1"></i>Register</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#about"><i class="fas fa-info-circle me-1"></i>About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#contact"><i class="fas fa-envelope me-1"></i>Contact</a></li>
        <li class="nav-item"><a class="nav-link nav-admin-btn" href="admin.php"><i class="fas fa-shield-alt me-1"></i>Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!$success): ?>
<!-- ════════════════════════════════════════════
     REGISTRATION FORM
     ════════════════════════════════════════════ -->

<!-- Page Header -->
<div class="form-page-header">
  <div class="container text-center position-relative" style="z-index:2">
    <div style="width:70px;height:70px;background:linear-gradient(135deg,#1a56db,#3b82f6);border-radius:18px;
                display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:#fff;
                margin:0 auto 1.25rem;box-shadow:0 8px 24px rgba(26,86,219,0.35)">
      <i class="fas fa-user-graduate"></i>
    </div>
    <h1 class="mb-2">Student Registration</h1>
    <p>Fill in your details accurately to receive your cutoff score and department allotment</p>
  </div>
</div>

<div class="register-page">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 col-xl-8">

        <!-- Validation Errors -->
        <?php if (!empty($errors)): ?>
        <div class="alert-error-custom mb-4">
          <strong><i class="fas fa-exclamation-circle me-2"></i>Please fix the following errors:</strong>
          <ul class="mb-0 mt-2 ps-3">
            <?php foreach ($errors as $err): ?>
              <li><?= $err ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <div class="form-card">
          <form method="POST" action="register.php" novalidate>

            <!-- ── PERSONAL INFORMATION ─────────── -->
            <p class="form-section-heading"><i class="fas fa-user me-2"></i>Personal Information</p>
            <div class="row g-3 mb-4">

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-user text-primary me-1"></i> Student Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control"
                       placeholder="Enter full name"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required/>
              </div>

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-envelope text-primary me-1"></i> Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                       placeholder="you@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required/>
              </div>

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-phone text-primary me-1"></i> Phone Number <span class="text-danger">*</span></label>
                <input type="tel" name="phone" class="form-control"
                       placeholder="10-digit mobile number" maxlength="10"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required/>
              </div>

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-venus-mars text-primary me-1"></i> Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                  <option value="">-- Select Gender --</option>
                  <option value="Male"   <?= (($_POST['gender'] ?? '') === 'Male')   ? 'selected' : '' ?>>Male</option>
                  <option value="Female" <?= (($_POST['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
                  <option value="Other"  <?= (($_POST['gender'] ?? '') === 'Other')  ? 'selected' : '' ?>>Other</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-users text-primary me-1"></i> Community <span class="text-danger">*</span></label>
                <select name="community" class="form-select" required>
                  <option value="">-- Select Community --</option>
                  <?php
                  $communities = ['OC', 'BC', 'BCM', 'MBC', 'SC', 'SCA', 'ST'];
                  $selComm = $_POST['community'] ?? '';
                  foreach ($communities as $c):
                  ?>
                  <option value="<?= $c ?>" <?= ($selComm === $c) ? 'selected' : '' ?>><?= $c ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label"><i class="fas fa-map-marker-alt text-primary me-1"></i> Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="1"
                          placeholder="Enter full address" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
              </div>

            </div><!-- /row personal -->

            <!-- ── ACADEMIC MARKS ────────────────── -->
            <p class="form-section-heading mt-2"><i class="fas fa-book-open me-2"></i>Academic Marks <span class="text-muted fw-normal" style="text-transform:none;font-size:.8rem">(out of 100 each)</span></p>
            <div class="row g-3 mb-4">

              <div class="col-md-4">
                <label class="form-label"><i class="fas fa-square-root-alt text-primary me-1"></i> Mathematics <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input type="number" name="maths" class="form-control" min="0" max="100"
                         placeholder="0 – 100"
                         value="<?= htmlspecialchars($_POST['maths'] ?? '') ?>" required/>
                  <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="font-size:.78rem;font-weight:600">/100</span>
                </div>
              </div>

              <div class="col-md-4">
                <label class="form-label"><i class="fas fa-atom text-primary me-1"></i> Physics <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input type="number" name="physics" class="form-control" min="0" max="100"
                         placeholder="0 – 100"
                         value="<?= htmlspecialchars($_POST['physics'] ?? '') ?>" required/>
                  <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="font-size:.78rem;font-weight:600">/100</span>
                </div>
              </div>

              <div class="col-md-4">
                <label class="form-label"><i class="fas fa-flask text-primary me-1"></i> Chemistry <span class="text-danger">*</span></label>
                <div class="position-relative">
                  <input type="number" name="chemistry" class="form-control" min="0" max="100"
                         placeholder="0 – 100"
                         value="<?= htmlspecialchars($_POST['chemistry'] ?? '') ?>" required/>
                  <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="font-size:.78rem;font-weight:600">/100</span>
                </div>
              </div>

              <!-- Cutoff preview (JS calculated) -->
              <div class="col-12">
                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:.75rem 1.25rem;
                            display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem">
                  <span style="font-size:.82rem;color:#1e40af;font-weight:600">
                    <i class="fas fa-calculator me-2"></i>
                    Formula: Cutoff = Maths + Physics/2 + Chemistry/2
                  </span>
                  <span style="font-size:.85rem;font-weight:700;color:#1a56db">
                    Preview: <span id="cutoffPreview">—</span>
                  </span>
                </div>
              </div>

            </div><!-- /row marks -->

            <!-- ── DEPARTMENT PREFERENCE ─────────── -->
            <p class="form-section-heading mt-2"><i class="fas fa-university me-2"></i>Department Preference</p>
            <div class="row g-3 mb-4">
              <div class="col-12">
                <label class="form-label"><i class="fas fa-list-alt text-primary me-1"></i> Preferred Department <span class="text-danger">*</span></label>
                <select name="preferred_department" class="form-select" required>
                  <option value="">-- Select Preferred Department --</option>
                  <?php
                  $depts = [
                    'CSE'   => 'Computer Science Engineering (CSE)',
                    'IT'    => 'Information Technology (IT)',
                    'ECE'   => 'Electronics & Communication Engineering (ECE)',
                    'EEE'   => 'Electrical & Electronics Engineering (EEE)',
                    'Civil' => 'Civil Engineering',
                  ];
                  $selDept = $_POST['preferred_department'] ?? '';
                  foreach ($depts as $val => $label):
                  ?>
                  <option value="<?= $val ?>" <?= ($selDept === $val) ? 'selected' : '' ?>><?= $label ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <!-- ── SUBMIT ─────────────────────────── -->
            <button type="submit" class="btn-submit">
              <i class="fas fa-paper-plane"></i>
              Submit Registration &amp; Get Result
            </button>

          </form>
        </div><!-- /form-card -->
      </div>
    </div>
  </div>
</div>

<!-- Live cutoff preview -->
<script>
function calcCutoff() {
  const m = parseFloat(document.querySelector('[name=maths]').value) || 0;
  const p = parseFloat(document.querySelector('[name=physics]').value) || 0;
  const c = parseFloat(document.querySelector('[name=chemistry]').value) || 0;
  const co = m + p/2 + c/2;
  document.getElementById('cutoffPreview').textContent =
    (m || p || c) ? co.toFixed(2) : '—';
}
['maths','physics','chemistry'].forEach(n => {
  document.querySelector('[name='+n+']').addEventListener('input', calcCutoff);
});
</script>

<?php else: ?>
<!-- ════════════════════════════════════════════
     RESULT PAGE
     ════════════════════════════════════════════ -->
<div class="result-wrapper">
  <div class="container py-5">

    <!-- Success alert -->
    <div class="alert-success-custom text-center mb-4" style="max-width:760px;margin:0 auto 1.5rem">
      <i class="fas fa-check-circle fa-lg me-2" style="color:#059669"></i>
      <strong>Registration Successful!</strong>
      Your application has been saved. Student ID: <strong>#<?= $studentData['student_id'] ?></strong>
    </div>

    <div class="result-card">
      <!-- Card Header -->
      <div class="result-card-header">
        <div class="result-avatar"><i class="fas fa-user-graduate"></i></div>
        <div class="result-student-name"><?= htmlspecialchars($studentData['name']) ?></div>
        <div class="text-white-50 mt-1" style="font-size:.85rem">
          <?= htmlspecialchars($studentData['email']) ?> &nbsp;|&nbsp;
          <?= htmlspecialchars($studentData['gender']) ?> &nbsp;|&nbsp;
          <?= htmlspecialchars($studentData['community']) ?>
        </div>
      </div>

      <!-- Card Body -->
      <div class="result-card-body">

        <!-- Marks -->
        <div class="result-metrics">
          <div class="metric-box">
            <div class="metric-val"><?= $studentData['maths'] ?></div>
            <div class="metric-label">Mathematics</div>
          </div>
          <div class="metric-box">
            <div class="metric-val"><?= $studentData['physics'] ?></div>
            <div class="metric-label">Physics</div>
          </div>
          <div class="metric-box">
            <div class="metric-val"><?= $studentData['chemistry'] ?></div>
            <div class="metric-label">Chemistry</div>
          </div>
        </div>

        <!-- Cutoff & Allotment -->
        <div class="allotment-banner <?= $studentData['dept'] ?>" style="flex-wrap:wrap">
          <div class="allotment-banner-icon">
            <i class="<?= deptIcon($studentData['dept']) ?>"></i>
          </div>
          <div class="flex-grow-1">
            <div style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:#64748b">
              Allotted Department
            </div>
            <div class="allotment-dept-name"><?= htmlspecialchars($studentData['dept_full']) ?></div>
            <div style="font-size:.82rem;color:#64748b;margin-top:2px">
              Calculated Cutoff: <strong style="color:var(--primary)"><?= $studentData['cutoff'] ?></strong>
            </div>
          </div>
          <div class="text-end">
            <div style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:#64748b;margin-bottom:4px">
              Admission Status
            </div>
            <span class="status-badge <?= strtolower($studentData['admission_status']) ?>">
              <?php if($studentData['admission_status'] === 'Admitted'): ?>
                <i class="fas fa-check-circle"></i>
              <?php else: ?>
                <i class="fas fa-clock"></i>
              <?php endif; ?>
              <?= $studentData['admission_status'] ?>
            </span>
          </div>
        </div>

        <!-- Preferred vs Allotted -->
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <div style="background:#f8faff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem 1.25rem">
              <div style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:#64748b">Preferred Department</div>
              <div style="font-weight:700;color:var(--navy);margin-top:4px"><?= htmlspecialchars($depts[$studentData['preferred']] ?? $studentData['preferred']) ?></div>
            </div>
          </div>
          <div class="col-md-6">
            <div style="background:#f8faff;border:1px solid #e2e8f0;border-radius:12px;padding:1rem 1.25rem">
              <div style="font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:#64748b">Cutoff Formula Applied</div>
              <div style="font-weight:700;color:var(--navy);margin-top:4px;font-family:'Courier New',monospace;font-size:.9rem">
                <?= $studentData['maths'] ?> + <?= $studentData['physics'] ?>/2 + <?= $studentData['chemistry'] ?>/2 = <span style="color:var(--primary)"><?= $studentData['cutoff'] ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Department Rules Reference -->
        <div style="background:#f8faff;border:1px solid #e2e8f0;border-radius:12px;padding:1.25rem 1.5rem;margin-bottom:1.5rem">
          <p style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#64748b;margin-bottom:.75rem">
            <i class="fas fa-table me-2" style="color:var(--primary)"></i>Department Cutoff Reference
          </p>
          <div class="row g-2">
            <?php
            $rules = [
              'CSE'   => ['&gt; 190',   'dp-CSE'],
              'IT'    => ['180 – 189', 'dp-IT'],
              'ECE'   => ['170 – 179', 'dp-ECE'],
              'EEE'   => ['160 – 169', 'dp-EEE'],
              'Civil' => ['&lt; 160',  'dp-Civil'],
            ];
            foreach ($rules as $d => [$range, $cls]):
              $isActive = ($d === $studentData['dept']);
            ?>
            <div class="col-md col-6">
              <div style="text-align:center;padding:.5rem;border-radius:8px;
                   background:<?= $isActive ? '#dbeafe' : 'transparent' ?>;
                   border:1.5px solid <?= $isActive ? '#93c5fd' : 'transparent' ?>">
                <span class="dept-pill <?= $cls ?>"><?= $d ?></span>
                <div style="font-size:.72rem;color:#64748b;margin-top:4px"><?= $range ?></div>
                <?php if ($isActive): ?>
                <div style="font-size:.65rem;font-weight:700;color:#1a56db;margin-top:2px">← YOUR ALLOTMENT</div>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex gap-3 flex-wrap">
          <a href="register.php" class="btn-primary-custom flex-grow-1 justify-content-center text-center">
            <i class="fas fa-user-plus me-2"></i>New Registration
          </a>
          <a href="admin.php" class="btn-primary-custom flex-grow-1 justify-content-center text-center"
             style="background:linear-gradient(135deg,#064e3b,#059669)">
            <i class="fas fa-table me-2"></i>View All Students
          </a>
          <button onclick="window.print()" class="btn-primary-custom flex-grow-1 justify-content-center"
                  style="background:linear-gradient(135deg,#374151,#6b7280)">
            <i class="fas fa-print me-2"></i>Print Result
          </button>
        </div>

      </div><!-- /result-card-body -->
    </div><!-- /result-card -->

  </div>
</div>
<?php endif; ?>

<!-- Footer -->
<footer class="site-footer" style="padding:1.5rem 0">
  <div class="container">
    <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
      <p class="mb-0 text-white-50 small">© 2025 College Admission Prediction System. All rights reserved.</p>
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
