<?php

namespace App\Classes;
use App\Classes\User;
use PDOException;
require_once __DIR__ .'/../../vendor/autoload.php';  

require_once  __DIR__.'/../../Core/functions.php';

class UserRegister
{
    public array $errors = [];
    public string $name = '';
    public string $email = '';
    public bool $success = false;
    public int    $id      = 0;
    public function __construct() {
        // Only process when the form was submitted
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $this->handle();
        }
    }

    private function handle(): void {
        $this->name     = trim($_POST['name'] ?? '');
        $this->email    = trim($_POST['email'] ?? '');
        $password       = $_POST['password'] ?? '';
        $confirm        = $_POST['confirm_password'] ?? '';

        if ($this->name === '') {
            $this->errors[] = ' name is required.';
        }
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Enter a valid email.';
        }
        if (strlen($password) < 6) {
            $this->errors[] = 'Password must be at least 6 characters.';
        }
        if ($password !== $confirm) {
            $this->errors[] = 'Passwords do not match.';
        }
        if (!$this->errors && userExists($this->email)) {
            $this->errors[] = 'Email  already registered.';
        }
        if ($this->errors) {
            return;
        }

        try {
            $pdo = Database::connect();
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$this->email]);
            if ($stmt->fetchColumn() > 0) {
                $this->errors[] = 'This email is already registered.';
                return;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password,role) VALUES (?, ?,?,'patient')"
            );
            $stmt->execute([
                $this->name,
                $this->email,
                password_hash($password, PASSWORD_DEFAULT),
            ]);

            $this->id      = (int) $pdo->lastInsertId();
            $this->success = true;
        } catch (PDOException $e) {
            $this->errors[] = 'Could not create the account. Please try again.';
        }
    }
}

