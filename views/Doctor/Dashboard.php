<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../App/Classes/Database.php';
require_once __DIR__ . '/../../App/Classes/Dashboard.php';
require_once __DIR__. '/../../App/Classes/DoctorSchedule.php';
use App\Classes\Dashboard;
use App\Classes\DoctorSchedule;
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'doctor') {
    header('Location: ' . BASE_URL . '/views/Login.php');
    exit;
}

$dash     = new Dashboard();
$doctorId = (int) $_SESSION['user_id'];   // 0 if the doctor row is missing
$stats    = $doctorId ? $dash->doctorStats($doctorId)    : ['today' => 0, 'pending' => 0, 'upcoming' => 0];
$upcoming = $doctorId ? $dash->doctorUpcoming($doctorId) : [];
$hasSchedule = (new DoctorSchedule())->getForDoctor($doctorId) !== [];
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
  <title>Doctor dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <span class="navbar-brand">Clinic</span>
    <span class="text-white">
      Dr. <?= h($_SESSION['name'] ?? '') ?>
      <a href="<?= BASE_URL ?>/views/logout.php" class="btn btn-sm btn-light ms-3">Logout</a>
    </span>
  </div>
</nav>

<div class="container pb-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
      <h3 class="mb-0">Welcome, Dr. <?= h($_SESSION['name'] ?? '') ?></h3>
      <small class="text-muted"><?= date('l, F j, Y') ?></small>
    </div>
    <a href="<?= BASE_URL ?>/views/doctor/appointment.php" class="btn btn-primary">All appointments</a>
  </div>
   <a href="<?= BASE_URL ?>/views/doctor/schedule.php" class="btn btn-success">My schedule</a>
  <?php if (!$doctorId): ?>
    <div class="alert alert-warning">Your doctor profile was not found. Please contact the admin.</div>
  <?php endif; ?>

 <?php if (!$hasSchedule): ?>
    <div class="alert alert-warning">
      You haven't set your working hours yet, so patients can't book you.
      <a href="<?= BASE_URL ?>/views/doctor/schedule.php" class="alert-link">Set my schedule</a>
    </div>
  <?php endif; ?>
  <!-- Stat cards -->
  <div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Today',        $stats['today'],    'primary', 'today'],
        ['Pending',      $stats['pending'],  'warning', 'pending'],
        ['Upcoming',     $stats['upcoming'], 'success', 'upcoming'],
    ];
    foreach ($cards as [$label, $value, $color, $filter]): ?>
      <div class="col-md-4">
        <a href="<?= BASE_URL ?>/views/doctor/appointment.php?filter=<?= $filter ?>" class="text-decoration-none text-reset">
          <div class="card border-0 shadow-sm border-start border-4 border-<?= $color ?> h-100">
            <div class="card-body">
              <div class="text-muted small text-uppercase"><?= h($label) ?></div>
              <div class="fs-2 fw-bold"><?= (int) $value ?></div>
            </div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Upcoming appointments -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between">
      <strong>Upcoming appointments</strong>
      <a href="<?= BASE_URL ?>/views/doctor/appointment.php?filter=upcoming">View all</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Type</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$upcoming): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">No upcoming appointments.</td></tr>
        <?php endif; ?>
        <?php foreach ($upcoming as $a): ?>
          <tr>
            <td><?= h($a['appointment_date']) ?></td>
            <td><?= h(substr($a['appointment_time'], 0, 5)) ?></td>
            <td><?= h($a['patient_name']) ?></td>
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