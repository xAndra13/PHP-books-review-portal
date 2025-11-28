<?php
  //THE ROUTER OF THE MODEL
  //IT IS EXECUTED EACH TIME A HTTP REQUEST IS SENT
  
  session_start();

  $controllerName = $_GET['controller'] ?? 'Home';
  $actionName     = $_GET['action'] ?? 'index';

  // include the controller
  require_once "/controller/{$controllerName}Controller.php";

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