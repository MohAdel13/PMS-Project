<?php
require_once "../core/functions.php";

    if (check_request_method('POST') && 
    check_post_values(['name', 'price', 'currency', 'description', 'discount'])) {

        foreach($_POST as $key=>$value){
            $$key = input_sanitize($value);
        }

        $created = product_create($name, $price, $currency, $description, $discount);

        if($created){
            set_message('Product Added!', 'success');
        }
        else{
            set_message('Failed to create image!', 'danger');
        }

        header("Location: ../views/addProduct.php");
        die();
    }
?>