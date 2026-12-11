<?php
namespace App\Classes;
use App\Classes\Database;
use PDO;
class Appointment {
    
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

   
    public function getDoctors(): array {
        return $this->db->query(
            "SELECT d.id, d.name, s.name AS speciality, d.bio
             FROM doctors d
             JOIN specialties s ON s.id = d.speciality_id
             ORDER BY s.name, d.name"
        )->fetchAll();
    }

    public function getDoctor(int $doctorId): ?array {
        foreach ($this->getDoctors() as $d) {
            if ((int) $d['id'] === $doctorId) return $d;
        }
        return null;
    }
    public function isSlotTaken(int $doctorId, string $appointment_date,$appointment_time): bool {
    $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM appointments
             WHERE doctor_id = ? AND appointment_date = ?
             AND appointment_time = ? AND status != 'cancelled'"
        );
        $stmt->execute([$doctorId, $appointment_date, $appointment_time]);
        return $stmt->fetchColumn() > 0;
    }
public function book($doctor_id,$patient_id,$appointment_date,$appointment_time,$type){
    $pdo=Database::connect();
    if($this->isSlotTaken($doctor_id,$appointment_date,$appointment_time)){
        return false;
    }
    $price = $this->getPrice($doctor_id, $type);

    $st= $pdo->prepare('INSERT INTO appointments (doctor_id,patient_id,appointment_date,appointment_time,type,price,status) VALUES
    (?,?,?,?,?,?,"pending")');
    $st->execute([
        ':doctor_id' =>$doctor_id,
        ':patient_id' => $patient_id,
        ':appointment_date' => $appointment_date,
        ':type' => $type,
        ':appointment_time' => $appointment_time,
        ':price' => $price
    ]);
}

public function getSlots(int $doctorId,string $day){
    $pdo=Database::connect();
    $st = $pdo->prepare('SELECT start_time,end_time FROM schedules
     WHERE doctor_id = :doctor_id AND day_of_week = :day_of_week');
     $st->execute([
        ':doctor_id' => $doctorId,
        ':day_of_week' => $day
     ]);
     return $st->fetchAll();
}



public function getPrice(int $doctorId, string $type): ?float {
    // Column names can't be bound as parameters, so only allow these two
    $columns = [
        'examination'  => 'examination_price',
        'consultation' => 'consultation_price',
    ];

    if (!isset($columns[$type])) {
        return null;   
    }

    $stmt = $this->db->prepare("SELECT {$columns[$type]} FROM doctors WHERE id = ?");
    $stmt->execute([$doctorId]);
    $price = $stmt->fetchColumn();

    return ($price === false || $price === null) ? null : (float) $price;
}

public function getAppointmentForPatient(int $patientId, string $filter = 'all'): array {
        $where = '';
        if ($filter === 'upcoming') {
            $where = " AND TIMESTAMP(a.appointment_date, a.appointment_time) >= NOW()
                       AND a.status IN ('pending','confirmed')";
        } elseif ($filter === 'past') {
            $where = " AND (TIMESTAMP(a.appointment_date, a.appointment_time) < NOW()
                            OR a.status IN ('cancelled','completed'))";
        }

        $stmt = $this->db->prepare(
            "SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.type, a.price,
                    u.name AS doctor_name, s.name AS specialty
             FROM appointments a
             JOIN doctors d ON d.id = a.doctor_id
             JOIN users u ON u.id = d.user_id
             JOIN specialties s ON s.id = d.speciality_id
             WHERE a.patient_id = ? $where
             ORDER BY a.appointment_date DESC, a.appointment_time DESC"
        );
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    public function cancel(int $appointmentId, int $patientId): bool {
        $stmt = $this->db->prepare(
            "UPDATE appointments SET status = 'cancelled'
             WHERE id = ? AND patient_id = ?
             AND status IN ('pending','confirmed')
             AND TIMESTAMP(appointment_date, appointment_time) > NOW()"
        );
        $stmt->execute([$appointmentId, $patientId]);
        return $stmt->rowCount() > 0;
    }

    public function getForDoctor(int $doctorId, string $filter = 'today'): array {
        $where = '';
        $order = 'ORDER BY a.appointment_date ASC, a.appointment_time ASC';

        if ($filter === 'today') {
            $where = " AND a.appointment_date = CURDATE() AND a.status != 'cancelled'";
        } elseif ($filter === 'upcoming') {
            $where = " AND TIMESTAMP(a.appointment_date, a.appointment_time) >= NOW()
                       AND a.status IN ('pending','confirmed')";
        } elseif ($filter === 'pending') {
            $where = " AND a.status = 'pending'";
        } else {
            $order = 'ORDER BY a.appointment_date DESC, a.appointment_time DESC';
        }

        $stmt = $this->db->prepare(
            "SELECT a.id, a.appointment_date, a.appointment_time, a.status, a.type, a.price,
                    u.name AS patient_name
             FROM appointments a
             JOIN users u ON u.id = a.patient_id
             WHERE a.doctor_id = ? $where
             $order"
        );
        $stmt->execute([$doctorId]);
        return $stmt->fetchAll();
    }
   
    public function changeStatus(int $appointmentId, int $doctorId, string $status): bool {
  
        $st =$this->db->prepare( "UPDATE appointments SET status = ?
                WHERE id = ? AND doctor_id = ?");
        $st->execute([$status, $appointmentId, $doctorId]);
        return $st->rowCount() > 0;
    }
}
