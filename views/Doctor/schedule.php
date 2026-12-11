<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../App/Classes/Database.php';
require_once __DIR__ . '/../../App/Classes/DoctorSchedule.php';

use App\Classes\DoctorSchedule;

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'doctor') {
    header('Location: ' . BASE_URL . '/views/Login.php');
    exit;
}

$doctorId = (int) $_SESSION['user_id'];
$schedule = new DoctorSchedule();
$error    = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['delete_id'])) {
        $schedule->delete((int) $_POST['delete_id'], $doctorId);
    } else {
        $error = $schedule->add(
            $doctorId,
            (int) ($_POST['day'] ?? -1),
            trim($_POST['start_time'] ?? ''),
            trim($_POST['end_time'] ?? '')
        ) ?? '';
    }
    if ($error === '') {
        header('Location: ' . BASE_URL . '/views/doctor/schedule.php');   // reload the page
        exit;
    }
}

$rows = $schedule->getForDoctor($doctorId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My schedule</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 640px">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">My working hours</h3>
    <a href="<?= BASE_URL ?>/views/doctor/Dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <!-- Add one working period -->
  <form method="POST" class="card card-body border-0 shadow-sm mb-4">
    <div class="row g-2">
      <div class="col-sm-4">
        <select name="day" class="form-select" required>
          <?php foreach (DoctorSchedule::DAYS as $num => $name): ?>
            <option value="<?= $num ?>"><?= $name ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-sm-3"><input type="time" name="start_time" class="form-control" value="09:00" required></div>
      <div class="col-sm-3"><input type="time" name="end_time" class="form-control" value="14:00" required></div>
      <div class="col-sm-2 d-grid"><button class="btn btn-success">Add</button></div>
    </div>
  </form>

  <!-- Current schedule -->
  <div class="card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
      <thead><tr><th>Day</th><th>From</th><th>To</th><th></th></tr></thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="4" class="text-center text-muted py-3">No working hours yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= DoctorSchedule::DAYS[(int) $r['day_of_week']] ?></td>
          <td><?= substr($r['start_time'], 0, 5) ?></td>
          <td><?= substr($r['end_time'], 0, 5) ?></td>
          <td class="text-end">
            <form method="POST">
              <input type="hidden" name="delete_id" value="<?= (int) $r['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Remove</button>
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