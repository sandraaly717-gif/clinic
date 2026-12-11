<?php

namespace App\Classes;
use App\Classes\{Appointment,Dashboard};
require_once __DIR__ . '/../../config/config.php';   
require_once __DIR__.'/../../Core/functions.php';
require_once __DIR__ . '/../../App/Classes/Appointment.php';
require_once __DIR__ . '/../../App/Classes/Dashboard.php';
requireRole('patient');

$dash =new Dashboard();
$appt    = new Appointment();
$stats        = $dash->patientStats((int) $_SESSION['user_id']);
$appointments = $dash->patientUpcoming((int) $_SESSION['user_id']);

// All doctors, optionally filtered by specialty
$allDoctors  = $appt->getDoctors();
$specialties = array_values(array_unique(array_column($allDoctors, 'speciality')));
$filter      = $_GET['speciality'] ?? '';
$doctors     = $filter === ''
    ? $allDoctors
    : array_values(array_filter($allDoctors, fn($d) => $d['speciality'] === $filter));

$pageTitle = 'Patient Dashboard';  
//require __DIR__.'/../../inc/header.php';
require __DIR__.'/../../inc/nav.php';
?>
<h3 class="mb-4">Welcome, <?= $_SESSION['name'] ?></h3>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> | Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card text-center border-0 shadow-sm"><div class="card-body">
            <h2><?= $stats['upcoming'] ?></h2><p class="text-muted mb-0">Upcoming appointments</p>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card text-center border-0 shadow-sm"><div class="card-body">
            <h2><?= $stats['total'] ?></h2><p class="text-muted mb-0">Total appointments</p>
        </div></div>
    </div>
</div>

<!-- Doctors -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Doctors</h4>
    <form method="GET" class="d-flex gap-2">
        <select name="specialty" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All specialties</option>
            <?php foreach ($specialties as $spec): ?>
                <option value="<?= $spec ?>" <?= $filter === $spec ? 'selected' : '' ?>><?= $spec ?></option>
            <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-sm btn-primary">Filter</button></noscript>
    </form>
</div>

<?php if (!$doctors): ?>
    <div class="alert alert-info">No doctors found.</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <?php foreach ($doctors as $d):
        $initial = mb_strtoupper(mb_substr($d['name'], 0, 1));
        $bio     = (string) ($d['bio'] ?? '');
        if (mb_strlen($bio) > 90) $bio = mb_substr($bio, 0, 90) . '…';
    ?>
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center d-flex flex-column">
                    <div class="mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fs-3 fw-bold"
                         style="width:64px;height:64px"><?= $initial ?></div>
                    <h5 class="mb-1">Dr. <?= $d['name'] ?></h5>
                    <div class="mb-2"><span class="badge text-bg-info"><?= $d['speciality'] ?></span></div>
                     <div class="small mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Examination</span>
                            <strong class="text-success"><?= $d['examination_price'] ?? null ?></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Consultation</span>
                            <strong class="text-success"><?= $d['consultation_price'] ?? null ?></strong>
                        </div>
                    <a href="<?=BASE_URL?>views/user/Book.php?doctor_id=<?= (int) $d['id'] ?>" class="btn btn-primary w-100">Book appointment</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Upcoming appointments -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between">
        <strong>My upcoming appointments</strong>
        <a href="<?=BASE_URL?>/views/user/my_appointments.php">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Date</th><th>Time</th><th>Doctor</th><th>type</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (!$appointments): ?>
                <tr><td colspan="5" class="text-center text-muted">No upcoming appointments.</td></tr>
            <?php endif; ?>
            <?php foreach ($appointments as $a): ?>
                <tr>
                    <td><?= $a['appointment_date'] ?></td>
                    <td><?=substr($a['appointment_time'], 0, 5) ?></td>
                    <td><?= $a['doctor_name'] ?></td>
                    <td><?= $a['type'] ?></td>
                    <td><?= $a['status'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__.'/../../inc/footer.php'; ?>