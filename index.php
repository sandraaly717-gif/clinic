<?php
session_start();
//require_once 'classes/Auth.php';
require_once __DIR__ . '/config/config.php';   
$loggedIn     = isset($_SESSION['user_id']);
//$dashboardUrl = $loggedIn ? Auth::dashboardFor($_SESSION['role']) : '';
$base         = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic | Book your doctor online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: #fff; }
        .step-number {
            width: 48px; height: 48px; border-radius: 50%;
            background: #0d6efd; color: #fff; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<?php require __DIR__.'/inc/nav.php'; ?>

<main class="flex-grow-1">

    <!-- Hero -->
    <section class="hero py-5">
        <div class="container py-4 text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="display-5 fw-bold">Book your doctor appointment online</h1>
                    <p class="lead mb-4">Choose a specialist, pick a time that suits you, and skip the waiting line. It takes less than a minute.</p>
                    <?php if ($loggedIn): ?>
                        <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="btn btn-light btn-lg">Go to my dashboard</a>
                    <?php else: ?>
                        <a href="./views/user/register.php" class="btn btn-light btn-lg me-2">Create an account</a>
                        <a href="./views/Login.php" class="btn btn-outline-light btn-lg">Login</a>
                    <?php endif; ?>
                </div>
                <div class="col-md-5 d-none d-md-block text-center">
                    <div class="display-1">🩺</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-2">Our specialties</h2>
            <p class="text-center text-muted mb-5">Experienced doctors across many fields.</p>
            <div class="row g-4">
                <?php
                $services = [
                    ['❤️', 'Cardiology',  'Heart and blood pressure care.'],
                    ['🧴', 'Dermatology', 'Skin, hair, and nail treatment.'],
                    ['🦷', 'Dentistry',   'Check-ups, cleaning, and dental care.'],
                    ['👶', 'Pediatrics',  'Healthcare for babies and children.'],
                    ['🦴', 'Orthopedics', 'Bones, joints, and muscles.'],
                    ['👁️', 'Ophthalmology', 'Eye exams and vision care.'],
                ];
                foreach ($services as [$icon, $title, $text]): ?>
                    <div class="col-6 col-md-4">
                        <div class="card h-100 border-0 shadow-sm text-center">
                            <div class="card-body">
                                <div class="fs-1 mb-2"><?= $icon ?></div>
                                <h5><?= htmlspecialchars($title) ?></h5>
                                <p class="text-muted mb-0"><?= htmlspecialchars($text) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section id="how" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">How it works</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="step-number mb-3">1</div>
                    <h5>Create an account</h5>
                    <p class="text-muted">Register for free with your name and email.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number mb-3">2</div>
                    <h5>Choose a doctor</h5>
                    <p class="text-muted">Browse specialists and pick an available time.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number mb-3">3</div>
                    <h5>Get confirmed</h5>
                    <p class="text-muted">The doctor confirms, and you can track it from your dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4">Contact us</h2>
            <div class="row g-3 justify-content-center">
                <div class="col-md-3"><strong>Phone</strong><br>+20 000 000 0000</div>
                <div class="col-md-3"><strong>Email</strong><br>info@clinic.com</div>
                <div class="col-md-3"><strong>Hours</strong><br>Sat – Thu, 9:00 – 17:00</div>
            </div>
        </div>
    </section>

</main>

<?php require './inc/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>