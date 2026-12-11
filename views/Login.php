<?php
$error = '';
use App\Classes\Login;
require_once __DIR__ . '/../config/config.php';   
require_once __DIR__.'/../App/Classes/Database.php';
require_once __DIR__.'/../Core/functions.php';
require_once __DIR__ . '/../App/Classes/Login.php'; 
$login = new Login();
if ($login->success) {
    $pages = [
        'admin'   => '/views/admin/Dashboard.php',
        'doctor'  => '/views/doctor/Dashboard.php',
        'patient' => '/views/user/Dashboard.php',
    ];
    header('Location: ' . BASE_URL .$pages[$login->role] ?? '/index.php') ;
   
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/styles/style.css">
</head>
<body>
<div class="box">
  <h1>Login</h1>

  <?php if (isset($_GET['registered'])): ?>
    <p class="success">Account created. Please log in.</p>
  <?php endif; ?>

  <?php foreach ($login->errors as $err): ?>
    <p class="error"><?= htmlspecialchars($err) ?></p>
  <?php endforeach; ?>

  <form method="POST" action="<?= BASE_URL ?>/views/Login.php" >
    <input type="email" name="email" placeholder="Email"
           value="<?= htmlspecialchars($login->email) ?>" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

  <p>No account yet? <a href="<?= BASE_URL ?>/views/user/register.php">Register</a></p>
</div>
</body>
</html>
