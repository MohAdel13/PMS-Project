<?php
    require_once "../core/functions.php";
    require_once "../core/validations.php";

    if(check_request_method("POST") && check_post_values(["name", "email", "address", "phone", "notes", "cart"])){
        foreach($_POST as $key => $value){
            if($key != 'cart'){
                $$key = input_sanitize($value);
            }
            else{
                $cart = sanitize_array(json_decode($_POST['cart'], true));                
            }
        }

        $content = "Order Submitted!";
        $type = 'success';

        if($error = validate_phone($phone)){
            $content = "Please enter valid phone to reach you!";
            $type = 'danger';
        }

        else if($error = validate_email($email)){
            $content = "Please enter valid email to reach you!";
            $type = 'danger';
        }

        else{
            order_create($name, $email, $address, $phone, $notes, $cart);
        }

        set_message($content,$type);

        header("Location: ../views/checkout.php");
        die();
    }
?>