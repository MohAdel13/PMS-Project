<?php
    require_once "../../core/functions.php";
    require_once "../../core/validations.php";

    if(check_request_method("POST")&&
    check_post_values(['email', 'password'])){

        foreach($_POST as $key => $value){
            $$key = input_sanitize($value);
        }

        $error = validate_login($email, $password);
        
        $type = "danger";
        $location = "../../views/auth/login.php";
        $message = $error;

        if(is_null($message)){

            $message = "Login Successful!";
            $type = "success";
            $location = "../../index.php";

            user_login($email);
        }

        set_message($message, $type);

        header("Location: $location");

        die();
    }
    
    else{

        echo "Bad Request!";
    }
?>