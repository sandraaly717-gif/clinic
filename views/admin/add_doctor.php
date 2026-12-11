
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../App/Classes/Database.php';
require_once __DIR__ . '/../../App/Classes/Admin.php';
require_once __DIR__ .'/../../Core/functions.php';

use App\Classes\Admin;

session_start();

// Only a logged-in admin can open this page
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ' . BASE_URL . '/views/Login.php');
    exit;
}

$admin       = new Admin();
$specialties = $admin->getSpecialties();
$errors      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $specialtyId =  $_POST['specialty_id'] ?? '';
    $bio = $_POST['bio']?? '';
    $examination_price   = $_POST['examination_price'] ?? '' ;
    $consultation_price   = $_POST['consultation_price'] ?? '';

    if ($name === '' || $email === '' || $password === '' || $specialtyId === 0) {
        $errors[] = "Name, email, password, and specialty are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if (empty($errors) && emailExists($email)) {
        $errors[] = "This email is already registered.";
    }

    if (empty($errors)) {
        $error = $admin->addDoctor($name, $email, $password, $specialtyId, $bio, $examination_price, $consultation_price);

        if ($error === null) {                       // null = it worked
            header('Location: ' . BASE_URL . '/views/admin/Dashboard.php?added=1');
            exit;
        }
        $errors[] = $error;                          // show the real message
    }
}
$pageTitle = 'Add doctor';

require __DIR__.'/../../inc/header.php';
?>
<h3 class="mb-4">Add doctor</h3>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endforeach; ?>

<div class="card shadow-sm border-0 mb-4" style="max-width: 640px">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Doctor name</label>
                <input type="text" name="name" class="form-control" value="<?= $_POST['name'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= $_POST['email'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label"> password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Specialty</label>
                <select name="specialty_id" class="form-select" required>
                    <option value="">Choose specialty</option>
                    <?php foreach ($specialties as $s): ?>
                        <option value="<?= (int) $s['id'] ?>" <?= (int) ($_POST['specialty_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>>
                            <?= $s['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Examination price </label>
                <input type="number" name="examination_price" class="form-control" min="0" step="0.01"
                       value="<?= $_POST['examination_price'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Consultation price </label>
                <input type="number" name="consultation_price" class="form-control" min="0" step="0.01"
                       value="<?= $_POST['consultation_price'] ?? '' ?>">
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-success">Add doctor</button>
                <a href="<?=BASE_URL?>views/admin/Dashboard.php" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__.'/../../inc/footer.php'; ?>