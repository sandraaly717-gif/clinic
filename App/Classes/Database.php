<?php
namespace App\Classes;
use PDO;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                'mysql:host=localhost;dbname=clinic_system;charset=utf8mb4',  
                'root',
                '',
                
            );
        }
        return self::$pdo;
    }
}
