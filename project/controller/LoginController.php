<?php

class LoginController 
{
    public function index()
    {
        require __DIR__ . "/../viewer/login.php";
    }

    public function authenticate() 
    {
        require_once __DIR__ . "/../model/UserModel.php";

        $email = $_POST['email'] ?? null; 
        $password = $_POST['password'] ?? null;

        // check if fields are completed
        if(!$email || !$password)
        {
            $_SESSION["error"] = "All fields must be filled!";
            header("Location: index.php?controller=Login&action=index");
            exit();
        }

        // check credentials
        $userModel = new UserModel();
        
        if ($userModel->validateUser($email, $password)) 
        {
            $user_info = $userModel->findByEmail($email);
            
            $_SESSION["user_email"] = $user_info['email'];
            $_SESSION["first_name"] = $user_info['first_name'];
            $_SESSION["last_name"] = $user_info['last_name'];

            header("Location: index.php?controller=Dashboard&action=index");
            exit();
        } 
        else 
        {
            $_SESSION["error"] = "Incorrect email or password!";
            header("Location: index.php?controller=Login&action=index");
            exit();
        }
    }

    // TO DO
    public function logOut()
    {

    }
}

?>