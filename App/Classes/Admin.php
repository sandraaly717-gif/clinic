<?php
namespace App\Classes;

use PDO;
use PDOException;

class Admin
{
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getSpecialties(): array {
        return $this->db->query("SELECT id, name FROM specialties ORDER BY name")->fetchAll();
    }

    
    public function emailTaken(string $email): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM (
                SELECT email FROM users
                UNION ALL SELECT email FROM doctors
                UNION ALL SELECT email FROM admins
             ) t WHERE email = ?"
        );
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function addDoctor(string $name, string $email, string $password, int $specialtyId,
                              string $bio = '', ?float $examinationPrice = null,
                              ?float $consultationPrice = null): ?string
    {
        if ($this->emailTaken($email)) {
            return 'This email is already registered.';
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO doctors (name, email, password, specialty_id, bio, examination_price, consultation_price)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $name, $email, password_hash($password, PASSWORD_DEFAULT),
                $specialtyId, $bio, $examinationPrice, $consultationPrice,
            ]);
            return null;
        } catch (PDOException $e) {
            return 'Could not add the doctor. Check that the specialty exists.';
        }
    }
}