<?php



function validateLoginData($data)
{

    $errors = [];

    $emailError = validateEmail($data["email"]);
    if (!empty($emailError)) {
        $errors['email'] = $emailError;
    }


    if(empty($data['password'])){
        $errors['password'] = 'Password cannot be empty !!';
    }

    return $errors;
}

function validateRegisterData($data) {
  
    $errors = validateLoginData($data);
    if(empty($data['display_name'])){
        $errors['display_name'] = 'Display name cannot be empty !!';
    }

    return $errors;
  
}



function validateEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "$email is not a valid email address";
    }
}
