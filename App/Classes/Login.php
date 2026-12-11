<?php
namespace App\Classes;

class Login
{
    public array  $errors  = [];
    public string $email   = '';
    public bool   $success = false;
    public string $role    = '';

    public function __construct() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $this->handle();
        }
    }

    private function handle(): void {
        $this->email = trim($_POST['email'] ?? '');
        $password    = $_POST['password'] ?? '';

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Enter a valid email.';
        }
        if ($password === '') {
            $this->errors[] = 'Enter your password.';
        }
        if ($this->errors) {
            return;
        }

       
        $db     = Database::connect();
        $tables = ['admins' => 'admin', 'doctors' => 'doctor', 'users' => 'patient'];
        $user   = null;
        $role   = '';

        foreach ($tables as $table => $Role) {
            $stmt = $db->prepare("SELECT id, name, password FROM $table WHERE email = ? LIMIT 1");
            $stmt->execute([$this->email]);
            $row = $stmt->fetch();
            if ($row) {
                $user = $row;
                $role = $Role;
                break;
            }
        }

        if (!$user) {
            $this->errors[] = 'This email is not registered.';
            return;
        }
        if (!password_verify($password, $user['password'])) {
            $this->errors[] = 'Incorrect password.';
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];   
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $role;               

        $this->role    = $role;
        $this->success = true;
    }
}