<?php
namespace App\Classes;

use App\Classes\Database;

class Doctor{
    private int $id;
    private string $name;
    private string $email;
    private string $role;
    private string $password;
    private ?string $phone;

    private string $speciality;

    private string $examinationPrice;
    private string $consultationPrice;
    public function __construct(int $id, string $name, string $email, string $password = '', ?string $phone = null, string $speciality,$examinationPrice, $consultationPrice)
    {
        Database::connect();
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = "Doctor";
        $this->password = $password;
        $this->phone = $phone;
        $this->speciality =$speciality;
        $this->examinationPrice = $examinationPrice;
        $this->consultationPrice = $consultationPrice;
    }
    public function login($id){
    session_start();
    $_SESSION['doctor_id'] = $id;
}
public function get_schedule($doctorId){
     $pdo=Database::connect();
    $st = $pdo->prepare('SELECT * FROM schedules
     WHERE doctor_id = :doctorId ');
    $st->execute([
        ':doctorId' => $doctorId,
        
    ]);

    return $st->fetchAll();
}
}

