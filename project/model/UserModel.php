<?php
require_once 'database.php';

class UserModel 
{
    private $db;

    public function __construct() 
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // insert a new user basic
    public function createUser($email, $password, $firstName, $lastName, $role) 
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (email, password, first_name, last_name, role) 
             VALUES (:email, :password, :first_name, :last_name, :role)"
        );
        return $stmt->execute([
            ':email'      => $email,
            ':password'   => $password,
            ':first_name' => $firstName,
            ':last_name'  => $lastName,
            ':role'       => $role
        ]);
    }

    // find a user by the email
    public function findByEmail($email) 
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // validate credentials
    public function validateUser($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user) 
        {
            return false;
        }

        if (!password_verify($password, $user['password'])) 
        {
            return false;
        }

        return true;
    }
}
?>