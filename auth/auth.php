<?php
session_start();
require __DIR__ . '/../database/auth.php';
require __DIR__ . '/validation.php';


if (!$_SERVER["REQUEST_METHOD"] == 'POST') {
  redirect('login.php');
  exit();
}


if (isset($_POST["login_submit"])) {
  $login_data = [
    'email' => $_POST['email'],
    'password' => $_POST['password']
  ];

  $errors = validateLoginData($login_data);

  if (!empty($errors)) {
    setSessionAndRedirect("login_errors", $errors, 'login.php');
  }

  $user = getUserByEmail($login_data['email']);

  if (is_null($user) || !password_verify($login_data['password'], $user["password_hash"])) {
    setSessionAndRedirect("user_search", " User is not found using this email and password !", "login.php");
  }


  if(!$user['is_active'] || $user['is_banned'] ){
     setSessionAndRedirect("user_ban", "User account is no longer active, please contact your admin !", "login.php");
  }

  $_SESSION["user"]  = $user;

  redirectBasedOnRole($user["role"]);

  // var_dump($user);
}


if (isset($_POST["register_submit"])) {
   
  $register_data = [
    'email' => $_POST['email'],
    'password' => $_POST['password'],
    'display_name' => $_POST['username'],
    'password_hash' => ''
  ];

  $errors = validateRegisterData($register_data);

  if (!empty($errors)) {
    setSessionAndRedirect("register_errors", $errors, 'register.php');
  }

  $register_data['password_hash'] = password_hash($register_data['password'], PASSWORD_DEFAULT);

  $is_created = registerUser($register_data);

  if($is_created){
    redirect('login.php');
  }

}




function setSessionAndRedirect($key, $value, $redirect)
{
  $_SESSION[$key] = $value;
  redirect($redirect);
  exit();
}

function redirect($redirect){
    header('Location: ' . $redirect);
}


function redirectBasedOnRole($role){
  if($role == 'member'){
    redirect('../pages/member/index.php');
    exit();
  }

  redirect('../pages/admin/index.php');
  exit();
  
}