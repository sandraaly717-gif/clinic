<?php 


use App\Classes\UserRegister;

require_once __DIR__.'/../../config/config.php';
require_once __DIR__ .'/../../App/Classes/User.php';
require_once __DIR__.'/../../App/Classes/UserRegister.php';

$register = new UserRegister();
if ($register->success) {
    header('Location: ' . BASE_URL . '/views/Login.php?registered=1');
    exit;
}

?>

  
    <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/styles/style.css">
</head>
<body>
<div class="box">
  <h1>Register</h1>

  <?php foreach ($register->errors as $err): ?>
    <p class="error"><?= htmlspecialchars($err) ?></p>
  <?php endforeach; ?>

  <form method="POST">
    <input type="text" name="name" placeholder="Full name"
           value="<?= htmlspecialchars($register->name) ?>" required>
    <input type="email" name="email" placeholder="Email"
           value="<?= htmlspecialchars($register->email) ?>" required>
    <input type="password" name="password" placeholder="Password (min 6 characters)" required>
    <input type="password" name="confirm_password" placeholder="Confirm password" required>
    <button type="submit">Register</button>
  </form>

  <p>Already have an account? <a href="<?= BASE_URL ?>/views/Login.php">Login</a></p>
</div>
</body>
</html>