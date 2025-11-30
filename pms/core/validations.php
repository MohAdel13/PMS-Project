<?php
    require_once "functions.php";
    function validate_required($fields) {
        foreach($fields as $key => $value) {

            $name = ucfirst($key);

            if($value == "") {

                return "$name is required!";
            }
        }

        return null;
    }

    function validate_name($name){
        return (strlen($name) < 3) ? "Name must be at least 3 characters!": null;
    }

    function validate_email($email){
        return filter_var($email, FILTER_VALIDATE_EMAIL)? null: "Invalid email!";
    }

    function validate_phone($phone){
        return filter_var($phone, FILTER_VALIDATE_INT) ? null: "Invalid Phone number!";
    }

    function validate_password($password){
        if(strlen($password) < 8){

            return "Password must be at least 8 characters!";
        }

        if(!preg_match("/[0-9]/", $password)){

            return "Password must contains at least 1 numeric digit!";
        }

        if(!preg_match("/[a-z]/", $password)){

            return "Password must contains at least 1 lowercase character!";
        }

        if(!preg_match("/[A-Z]/", $password)){

            return "Password must contains at least 1 uppercase character!";
        }

        return null;
    }

    function validate_password_match($password, $confirm_password){
        return $password === $confirm_password? null: "Password is not matching!";
    }

    function validate_register($name, $email, $phone, $password, $confirm_password){
        $fields = [
            "name"=> $name,
            "email"=> $email,
            "phone"=> $phone,
            "password"=> $password,
        ];

        if($error = validate_required($fields)){

            return $error;
        }

        if($error = validate_name($name)){

            return $error;
        }

        if($error = validate_email($email)){

            return $error;
        }

        if($error = validate_phone($phone)){

            return $error;
        }

        if($error = validate_password($password)){

            return $error;
        }

        if($error = validate_password_match($password, $confirm_password)){
            
            return $error;
        }

        if(check_email_exists($email)){
            return 'Email Already Exists!';
        }
    }

    function verify_password($user, $password){
        $userPass = $user['password'];

        return password_verify($password, $userPass);
    }

    function validate_login($email, $password){

        $fields = [
            'email'=> $email,
            'password'=> $password
        ];

        if($error = validate_required($fields)){

            return $error;
        }

        $user = get_user($email);

        if(is_null($user)){

            return "Wrong Email!";
        }
        
        if(!verify_password($user, $password)){

            return "Wrong Password!";
        }
    }
?>