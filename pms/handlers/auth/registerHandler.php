<?php
    require_once "../../core/functions.php";
    require_once "../../core/validations.php";

    if(check_request_method("POST")&&
    check_post_values(['name', 'email', 'phone', 'password', 'confirm_password'])){

        foreach($_POST as $key => $value){
            $$key = input_sanitize($value);
        }

        $error = validate_register($name, $email, $phone, $password, $confirm_password);
        
        $type = "danger";
        $location = "../../views/auth/register.php";
        $message = $error;

        if(is_null($message)){

            $message = "Register Successful!";
            $type = "success";
            $location = "../../index.php";

            user_register($name, $email, $phone, $password);
        }

        set_message($message, $type);

        header("Location: $location");

        die();
    }
    
    else{

        echo "Bad Request!";
    }
?>