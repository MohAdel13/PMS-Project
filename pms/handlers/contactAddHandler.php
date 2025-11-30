<?php
    require_once "../core/functions.php";
    require_once "../core/validations.php";

    if(check_request_method("POST") && check_post_values(["name", "email", "message"])){
        foreach($_POST as $key => $value){
            $$key = input_sanitize($value);
        }

        $content = "Message Sent!";
        $type = 'success';

        if($error = validate_email($email)){
            $content = "Please send valid email to reach you!";
            $type = 'warning';
        }

        else{
            contact_create($name, $email, $message);
        }

        set_message($content,$type);

        header("Location: ../views/contact.php");
        die();
    }
?>