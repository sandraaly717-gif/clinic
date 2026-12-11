<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../App/Classes/Database.php';
require_once __DIR__ . '/../../App/Classes/Appointment.php';

use App\Classes\Appointment;

session_start();


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'doctor') {
    header('Location: ' . BASE_URL . '/views/Login.php');
    exit;
}

$doctorId = (int) $_SESSION['user_id'];
$list     = new Appointment();


if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $list->changeStatus((int) ($_POST['id'] ?? 0), $doctorId, $_POST['action'] ?? '');
    header('Location: ' . BASE_URL . '/views/doctor/appointment.php');  
    exit;
}

$appointments = $list->getForDoctor($doctorId, 'all');

function h($text) { return htmlspecialchars((string) $text); }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">My appointments</h3>
    <a href="<?= BASE_URL ?>/views/doctor/Dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
  </div>

  <div class="card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
      <thead>
        <tr><th>Date</th><th>Time</th><th>Patient</th><th>Type</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
      <?php if (!$appointments): ?>
        <tr><td colspan="6" class="text-center text-muted py-3">No appointments yet.</td></tr>
      <?php endif; ?>

      <?php foreach ($appointments as $a): ?>
        <tr>
          <td><?= h($a['appointment_date']) ?></td>
          <td><?= h(substr($a['appointment_time'], 0, 5)) ?></td>
          <td><?= h($a['patient_name']) ?></td>
          <td><?= h(ucfirst($a['type'])) ?></td>
          <td><?= h(ucfirst($a['status'])) ?></td>
          <td class="text-end">
            <form method="POST" class="d-inline">
              <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">

              <?php if ($a['status'] === 'pending'): ?>
                <button name="action" value="confirm" class="btn btn-sm btn-success">Confirm</button>
              <?php endif; ?>

              <?php if ($a['status'] === 'confirmed'): ?>
                <button name="action" value="complete" class="btn btn-sm btn-primary">Complete</button>
              <?php endif; ?>

              <?php if (in_array($a['status'], ['pending', 'confirmed'])): ?>
                <button name="action" value="cancel" class="btn btn-sm btn-outline-danger">Cancel</button>
              <?php endif; ?>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>
</body>
</html>