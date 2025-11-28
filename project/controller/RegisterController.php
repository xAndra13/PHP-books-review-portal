<?php

class RegisterController 
{
    public function index()
    {
        require __DIR__ . "/../viewer/register.php";
    }

    public function registerReader() 
    {
        // Get values from POST
        $firstName = $_POST['first_name'] ?? null;
        $lastName  = $_POST['last_name'] ?? null;
        $email     = $_POST['email'] ?? null;
        $password1 = $_POST['password1'] ?? null;
        $password2 = $_POST['password2'] ?? null;

        // basic validation
        if (!$firstName || !$lastName || !$email || !$password1 || !$password2) {
            $_SESSION['error'] = "All fields must be filled in.";
            header("Location: index.php?controller=Register&action=index");
            exit;
        }

        // check if email is email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email format.";
            header("Location: index.php?controller=Register&action=index");
            exit;
        }

        // check if password are the same
        if ($password1 !== $password2) {
            $_SESSION['error'] = "Passwords do not match.";
            header("Location: index.php?controller=Register&action=index");
            exit;
        }

        require_once __DIR__ . "/../model/UserModel.php";

        $userModel = new UserModel();

        // check if email already exists
        if ($userModel->findByEmail($email)) 
        {
            $_SESSION['error'] = "Email already registered.";
            header("Location: index.php?controller=Register&action=index");
            exit;
        }

        // hash password before saving
        $hashedPassword = password_hash($password1, PASSWORD_DEFAULT);

        // create user
        if ($userModel->createUser($email, $hashedPassword, $firstName, $lastName, "reader")) 
        {
            $_SESSION['success'] = "Account created successfully!";
            header("Location: index.php?controller=Login&action=index");
            exit;
        } 
        else 
        {
            $_SESSION['error'] = "Registration failed. Try again later!";
            header("Location: index.php?controller=Register&action=index");
            exit;
        }
    }
}

?>