<?php
require_once __DIR__ . '/../config/config.php';  
?>
<footer class="bg-white border-top py-3 mt-4">
    <div class="container-fluid px-4 d-flex flex-column flex-md-row justify-content-between align-items-center small text-muted">
        <span>&copy; <?= date('Y') ?> Clinic Reservation System. All rights reserved.</span>
        <span>
            <a href="<?= BASE_URL?>./index.php" class="text-muted text-decoration-none me-3">Home</a>
            <a href="#" class="text-muted text-decoration-none me-3">Privacy</a>
            <a href="#" class="text-muted text-decoration-none">Support</a>
        </span>
    </div>
</footer>