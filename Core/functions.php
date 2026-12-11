<?php
//namespace App\Classes;
use App\Classes\Database;
require_once __DIR__ . '/../App/Classes/Database.php';
function userExists(string $email){
    $pdo = Database::connect();
    $st = $pdo->prepare('SELECT id FROM users WHERE email = :email ');
    $st->execute([
        ':email' => $email,
    ]);
    return $st->fetch() !== false;
}

function requireLogin(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/views/Login.php');
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();

    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}
function emailExists($email){
$pdo = Database::connect();
    $st = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $st->execute([
        ':email' => $email,
    ]);
    return $st->fetch() !== false;
}