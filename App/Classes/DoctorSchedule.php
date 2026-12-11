<?php
namespace App\Classes;

use PDO;


class DoctorSchedule
{
    
    public const DAYS = [
        0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday',
        4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday',
    ];

    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getForDoctor(int $doctorId): array {
        $stmt = $this->db->prepare(
            "SELECT id, day_of_week, start_time, end_time
             FROM schedules WHERE doctor_id = ?
             ORDER BY day_of_week, start_time"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }

    public function add(int $doctorId, int $day, string $start, string $end): ?string {
        if (!isset(self::DAYS[$day])) {
            return 'Invalid day.';
        }
        $timePattern = '/^([01]\d|2[0-3]):[0-5]\d$/';
        if (!preg_match($timePattern, $start) || !preg_match($timePattern, $end)) {
            return 'Enter valid start and end times.';
        }
        if ($end <= $start) {
            return 'End time must be after the start time.';
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM schedules
             WHERE doctor_id = ? AND day_of_week = ? AND start_time < ? AND end_time > ?"
        );
        $stmt->execute([$doctorId, $day, $end . ':00', $start . ':00']);
        if ($stmt->fetchColumn() > 0) {
            return self::DAYS[$day] . ' already has working hours that overlap with this time.';
        }

        $stmt = $this->db->prepare(
            "INSERT INTO schedules (doctor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$doctorId, $day, $start . ':00', $end . ':00']);
        return null;
    }

       public function delete(int $scheduleId, int $doctorId): bool {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$scheduleId, $doctorId]);
        return $stmt->rowCount() > 0;
    }
}