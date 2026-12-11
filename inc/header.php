<?php
require_once __DIR__ . '/../config/config.php';   
$pageTitle = $pageTitle ?? 'Dashboard';
 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> | Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">Clinic</span>
        <span class="text-white">
            <?= $_SESSION['name'] ?? '' ?> (<?= $_SESSION['role'] ?? '' ?>)
            <a href="<?= BASE_URL ?>/views/logout.php" class="btn btn-sm btn-light ms-3">Logout</a>
        </span>
    </div>
</nav>
<div class="container"></div>