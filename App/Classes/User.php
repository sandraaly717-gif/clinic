<?php
namespace App\Classes;
use App\Classes\Database;
use PDO;
class User{
    private int $id;
    private string $name;
    private string $email;
    private string $role;
    private string $password;
    private ?string $phone;

    public function __construct(int $id, string $name, string $email, string $password = '', ?string $phone = null)
    {
        Database::connect();
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = "Patient";
        $this->password = $password;
        $this->phone = $phone;
    }                      
/*public function createUser($first, $last, $email, $phone, $password, $birth){
    $pdo = Database::connect();
    $st =$pdo->prepare('INSERT INTO users (first , last,email,phone,password,birth) VALUES 
    (:first, :last ,:email,:phone,:password,:birth)');
    $st->execute([
        ':first' => $first,
        ':last' => $last,
        ':email' => $email,
        ':phone' => $phone,
        ':password' => $password,
        ':birth' => $birth
    ]);
return $pdo->lastInsertId();
}*/
public function login($id){
    session_start();
    $_SESSION['user_id'] = $id;
}

}