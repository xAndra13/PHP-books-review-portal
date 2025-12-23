<?php
  //THE ROUTER OF THE MODEL
  //IT IS EXECUTED EACH TIME A HTTP REQUEST IS SENT

  session_start();

  //CHECK IF THE STATE VALUE IS NOT SET
  //the site has just been opened
  if(!isset($_SESSION['user']))
  {
      //set the session as not logged in
      $_SESSION['user'] = [
        'logged_in' => false,
        'user_email'  => null,
        'first_name' => null,
        'last_name' => null
      ];  
  }

  $controllerName = $_GET['controller'] ?? 'Home';
  $actionName     = $_GET['action'] ?? 'index';

  // include the controller
  require_once "controller/{$controllerName}Controller.php";

  $controllerClass = $controllerName . "Controller";
  $controller = new $controllerClass();

  // call the method
  // check if the method exists in the class
  if (method_exists($controller, $actionName)) 
  {
      $controller->$actionName();
  } 
  else 
  {
      echo "404 - Action not found";
  }

?>