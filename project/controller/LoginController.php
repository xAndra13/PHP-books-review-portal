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

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // verifică dacă câmpurile sunt completate
        foreach ($_POST as $key => $value) 
        {
            if ($value === '') 
            {
                $_SESSION["error"] = "All fields must be filled!";
                header("Location: ../viewer/login.php");
                exit();
            }
        }

        // verifică credențialele
        $userModel = new UserModel();
        if ($userModel->validateUser($email, $password)) {
            $_SESSION["email"] = $email;
            header("Location: ../viewer/dashboard.php");
            exit();
        } else {
            $_SESSION["error"] = "Incorrect email or password!";
            header("Location: ../viewer/login.php");
            exit();
        }
    }
}

?>