<?php

namespace App\Classes;
use App\Classes\Appointment;
require_once __DIR__ .'/../../config/config.php';   
require_once __DIR__.'/../../Core/functions.php';
require_once __DIR__.'/../../App/Classes/Appointment.php';
requireRole('patient');

$appt    = new Appointment();
$doctors = $appt->getDoctors();
$errors  = [];
$searched = false;
// Simple CSRF token for the confirm form
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$doctorId = (int) ($_GET['doctor_id'] ?? 0);
$date     = $_GET['date'] ?? '';

if ($doctorId && $date !== '') {
    $doctor   = $appt->getDoctor($doctorId);
    $slots    = $appt->getSlots($doctorId, $date);
    $searched = true;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int) ($_POST['doctor_id'] ?? 0);
    $date     = $_POST['date'] ?? '';
    $time     = $_POST['time'] ?? '';

    
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $errors[] = "Session expired. Please try again.";
    } elseif (!$appt->getDoctor($doctorId) ) {
        $errors[] = "Invalid doctor .";
    } elseif (!in_array($time, $appt->getSlots($doctorId, $date), true)) {
        $errors[] = "Sorry, that time is no longer available. Please choose another.";
    } elseif ($appt->book($doctorId,(int) $_SESSION['user_id'], $date, $type,$start)) {
        header("Location: book.php?booked=1");
        exit;
    } else {
        $errors[] = "Sorry, someone just booked that time. Please choose another.";
    }
      $_GET['doctor_id'] = $doctorId;
      $_GET['date']      = $date;
}
$pageTitle = 'Book an appointment';

require __DIR__.'/../../inc/header.php';
?>
<h3 class="mb-4">Book an appointment</h3>

<?php if (isset($_GET['booked'])): ?>
    <div class="alert alert-success">
        Your appointment was booked and is waiting for the doctor's confirmation.
        <a href="dashboard.php" class="alert-link">Back to dashboard</a>
    </div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endforeach; ?>

<?php if (!$doctors): ?>
    <div class="alert alert-info">No doctors are available yet. Please check back later.</div>
<?php else: ?>

<!-- Step 1: choose doctor and date -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white"><strong>1. Choose a doctor and a date</strong></div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Doctor</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">Select a doctor</option>
                    <?php
                    $lastSpecialty = null;
                    foreach ($doctors as $d):
                        if ($d['major'] !== $lastSpecialty):
                            if ($lastSpecialty !== null) echo '</optgroup>';
                            echo '<optgroup label="' . $d['major']. '">';
                            $lastSpecialty = $d['major'];
                        endif; ?>
                        <option value="<?= (int) $d['id'] ?>" <?= $doctorId === (int) $d['id'] ? 'selected' : '' ?>>
                            <?= $d['name'] ?>
                        </option>
                    <?php endforeach; ?>
                    </optgroup>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="<?= $date ?>">
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary">Show available times</button>
            </div>
        </form>
    </div>
</div>


<?php if ($searched): ?>
<div class="card shadow-sm">
    <div class="card-header bg-white"><strong>2. Pick a time</strong></div>
    <div class="card-body">
        <p class="mb-1">
            <strong><?= $doctor['name'] ?></strong>
            
            &middot; <?= date('l, F j, Y', strtotime($date)) ?>
        </p>
     

        <?php if (!$slots): ?>
            <div class="alert alert-warning mb-0">
                No free times on this day. Please try another date.
            </div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <input type="hidden" name="doctor_id" value="<?= $doctorId ?>">
                <input type="hidden" name="date" value="<?= $date ?>">

                <div class="d-flex flex-wrap gap-2 my-3">
                    <?php foreach ($slots as $i => $slot): ?>
                        <input type="radio" class="btn-check" name="time" id="slot<?= $i ?>"
                               value="<?= $slot ?>" required>
                        <label class="btn btn-outline-primary" for="slot<?= $i ?>"><?= $slot ?></label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-success">Confirm booking</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>
<?php require __DIR__.'/../../inc/footer.php'; ?>