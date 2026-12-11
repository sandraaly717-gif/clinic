<?php
namespace App\Classes;

use PDO;

// Every method runs its own query: prepare -> execute -> fetch.
// Assumes: appointments.patient_id -> users.id, appointments.doctor_id -> doctors.id
class Dashboard
{
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    
    public function patientStats(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE patient_id = ? AND appointment_date >= CURDATE()
             AND status IN ('pending','confirmed')"
        );
        $stmt->execute([$userId]);
        $upcoming = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ?");
        $stmt->execute([$userId]);
        $total = (int) $stmt->fetchColumn();

        return ['upcoming' => $upcoming, 'total' => $total];
    }

    public function patientUpcoming(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT a.appointment_date, a.appointment_time, a.status, a.type, a.price,
                    d.name AS doctor_name, s.name AS specialty
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             JOIN specialties s ON s.id = d.speciality_id
             WHERE a.patient_id = ? AND a.appointment_date >= CURDATE()
             AND a.status IN ('pending','confirmed')
             ORDER BY a.appointment_date, a.appointment_time
             LIMIT 10"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

  
    public function doctorStats(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE doctor_id = ? AND appointment_date = CURDATE() AND status != 'cancelled'"
        );
        $stmt->execute([$doctorId]);
        $today = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'pending'"
        );
        $stmt->execute([$doctorId]);
        $pending = (int) $stmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE doctor_id = ? AND appointment_date >= CURDATE()
             AND status IN ('pending','confirmed')"
        );
        $stmt->execute([$doctorId]);
        $upcoming = (int) $stmt->fetchColumn();

        return ['today' => $today, 'pending' => $pending, 'upcoming' => $upcoming];
    }

    public function doctorUpcoming(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT a.appointment_date, a.appointment_time, a.status, a.type, u.name AS patient_name
             FROM appointments a
             JOIN users u ON u.id = a.patient_id
             WHERE a.doctor_id = ? AND a.appointment_date >= CURDATE()
             AND a.status IN ('pending','confirmed')
             ORDER BY a.appointment_date, a.appointment_time
             LIMIT 10"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    
    public function adminStats(): array {
        $patients = (int) $this->db
            ->query("SELECT COUNT(*) FROM users WHERE role = 'patient'")->fetchColumn();

        $doctors = (int) $this->db
            ->query("SELECT COUNT(*) FROM doctors")->fetchColumn();

        $appointments = (int) $this->db
            ->query("SELECT COUNT(*) FROM appointments")->fetchColumn();

        $pending = (int) $this->db
            ->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();

        return [
            'patients'     => $patients,
            'doctors'      => $doctors,
            'appointments' => $appointments,
            'pending'      => $pending,
        ];
    }

    public function adminRecent(): array {
        return $this->db->query(
            "SELECT a.appointment_date, a.appointment_time, a.status, a.type,
                    p.name AS patient_name, d.name AS doctor_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             ORDER BY a.created_at DESC
             LIMIT 10"
        )->fetchAll();
    }
/*
    public function statusBreakdown(): array {
        $result = ['pending' => 0, 'confirmed' => 0, 'completed' => 0, 'cancelled' => 0];

        $stmt = $this->db->query("SELECT status, COUNT(*) AS c FROM appointments GROUP BY status");
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['status']] = (int) $row['c'];
        }
        return $result;
    }*/

    public function topDoctors(): array {
        return $this->db->query(
            "SELECT d.name, COUNT(a.id) AS c
             FROM doctors d
             LEFT JOIN appointments a ON a.doctor_id = d.id AND a.status != 'cancelled'
             GROUP BY d.id, d.name
             ORDER BY c DESC
             LIMIT 5"
        )->fetchAll();
    }

    public function todayAppointments(): array {
        return $this->db->query(
            "SELECT a.appointment_time, a.status, a.type,
                    p.name AS patient_name, d.name AS doctor_name
             FROM appointments a
             JOIN users p ON p.id = a.patient_id
             JOIN doctors d ON d.id = a.doctor_id
             WHERE a.appointment_date = CURDATE() AND a.status != 'cancelled'
             ORDER BY a.appointment_time"
        )->fetchAll();
    }
}