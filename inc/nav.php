<?php
require_once __DIR__ . '/../config/config.php';   

$role = $_SESSION['role'] ?? null;
$self = $_SERVER['PHP_SELF'] ?? '';

$menus = [
    'patient' => [
        'Home'            => 'index.php',
        'Services'     => 'index.php#services',
        'How it works' => 'index.php#how',
        'Contact'      => 'index.php#contact',
        'Dashboard'       => 'views/user/Dashboard.php',
        'Book'            => 'views/user/Book.php',
        'My appointments' => 'views/user/my_appointments.php',
    ],
    'doctor' => [
        'Home'         => 'index.php',
        'Dashboard'    => 'views/Doctor/Dashboard.php',
        'My schedule'  => 'views/Doctor/schedule.php',
        'Appointments' => 'views/Doctor/appointments.php',
    ],
    'admin' => [
        'Home'         => 'index.php',
        'Dashboard'    => 'views/admin/Dashboard.php',
        'Add doctor'   => 'views/admin/add_doctor.php',
        'Doctors'      => 'admin/manage_doctors.php',
        'Users'        => 'admin/manage_users.php',
        'Appointments' => 'admin/appointments.php',
    ],
];
$menu = $menus[$role] ?? $menus['patient'];

function navActive(string $self, string $path): bool {
    if (str_contains($path, '#')) return false;      
    return str_ends_with($self, '/' . $path) || $self === '/' . $path;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL?>index.php">Clinic</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php foreach ($menu as $label => $path): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= navActive($self, $path) ? 'active fw-semibold' : '' ?>"
                           href="<?= htmlspecialchars(BASE_URL.'/'.$path) ?>">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if ($role): ?>
                    <span class="text-white small me-2">
                        <?= htmlspecialchars($_SESSION['name'] ?? '') ?>
                        <span class="badge text-bg-light ms-1"><?= htmlspecialchars(ucfirst($role)) ?></span>
                    </span>
                    <a href="<?= BASE_URL ?>/views/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/views/Login.php" class="btn btn-sm btn-outline-light">Login</a>
                    <a href="<?= BASE_URL ?>/views/user/register.php" class="btn btn-sm btn-light">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>