<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../App/Classes/Database.php';
require_once __DIR__ . '/../../App/Classes/Dashboard.php';

use App\Classes\Dashboard;

session_start();

// Only a logged-in admin can open this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ' . BASE_URL . '/views/Login.php');
    exit;
}

$dash   = new Dashboard();
$stats  = $dash->adminStats();
$today  = $dash->todayAppointments();
$recent = $dash->adminRecent();
$top    = $dash->topDoctors();
$status = [
    'pending'   => 0,
    'confirmed' => 0,
    'completed' => 0,
    'cancelled' => 0,
];
$totalAppts = max(1, array_sum($status));  
  
function h(?string $text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

$badges = [
    'pending'   => 'warning',
    'confirmed' => 'primary',
    'completed' => 'success',
    'cancelled' => 'secondary',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <span class="navbar-brand">Clinic admin</span>
    <span class="text-white">
      <?= h($_SESSION['name'] ?? '') ?>
      <a href="<?= BASE_URL ?>/views/logout.php" class="btn btn-sm btn-light ms-3">Logout</a>
    </span>
  </div>
</nav>

<div class="container pb-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
      <h3 class="mb-0">Overview</h3>
      <small class="text-muted"><?= date('l, F j, Y') ?></small>
    </div>
    <a href="<?= BASE_URL ?>/views/admin/add_doctor.php" class="btn btn-success">+ Add doctor</a>
  </div>

  <!-- Stat cards -->
  <div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Patients',     $stats['patients'],     'primary'],
        ['Doctors',      $stats['doctors'],      'success'],
        ['Appointments', $stats['appointments'], 'info'],
        ['Pending',      $stats['pending'],      'warning'],
    ];
    foreach ($cards as [$label, $value, $color]): ?>
      <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm border-start border-4 border-<?= $color ?>">
          <div class="card-body">
            <div class="text-muted small text-uppercase"><?= h($label) ?></div>
            <div class="fs-2 fw-bold"><?= (int) $value ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-3 mb-4">
    <!-- Appointments by status -->
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white"><strong>Appointments by status</strong></div>
        <div class="card-body">
          <?php foreach ($status as $name => $count): ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between small mb-1">
                <span><?= h(ucfirst($name)) ?></span><span><?= (int) $count ?></span>
              </div>
              <div class="progress" style="height: 10px">
                <div class="progress-bar bg-<?= $badges[$name] ?? 'dark' ?>"
                     style="width: <?= round($count / $totalAppts * 100) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Busiest doctors -->
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white"><strong>Busiest doctors</strong></div>
        <div class="card-body">
          <?php if (!$top): ?>
            <p class="text-muted mb-0">No doctors yet.</p>
          <?php endif; ?>
          <?php foreach ($top as $d): ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between small mb-1">
                <span>Dr. <?= h($d['name']) ?></span><span><?= (int) $d['c'] ?></span>
              </div>
              <div class="progress" style="height: 10px">
                <div class="progress-bar" style="width: <?= round($d['c'] / $topMax * 100) ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Today's appointments -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
      <strong>Today's appointments</strong>
      <span class="badge text-bg-primary ms-2"><?= count($today) ?></span>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Type</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$today): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">Nothing scheduled for today.</td></tr>
        <?php endif; ?>
        <?php foreach ($today as $a): ?>
          <tr>
            <td><?= h(substr($a['appointment_time'], 0, 5)) ?></td>
            <td><?= h($a['patient_name']) ?></td>
            <td>Dr. <?= h($a['doctor_name']) ?></td>
            <td><?= h(ucfirst($a['type'])) ?></td>
            <td><span class="badge text-bg-<?= $badges[$a['status']] ?? 'dark' ?>"><?= h(ucfirst($a['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent bookings -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><strong>Recent bookings</strong></div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Type</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$recent): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">No appointments yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($recent as $a): ?>
          <tr>
            <td><?= h($a['appointment_date']) ?></td>
            <td><?= h(substr($a['appointment_time'], 0, 5)) ?></td>
            <td><?= h($a['patient_name']) ?></td>
            <td>Dr. <?= h($a['doctor_name']) ?></td>
            <td><?= h(ucfirst($a['type'])) ?></td>
            <td><span class="badge text-bg-<?= $badges[$a['status']] ?? 'dark' ?>"><?= h(ucfirst($a['status'])) ?></span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>