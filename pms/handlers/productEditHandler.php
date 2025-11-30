<?php
require_once "../core/functions.php";

    if (check_request_method('POST') && 
    check_post_values(['product-id', 'name', 'price', 'currency', 'description', 'discount'])) {

        foreach($_POST as $key=>$value){
            if($key == 'product-id'){
                $key = 'id';
            }
            $$key = input_sanitize($value);
        }

        $created = product_edit($id,$name, $price, $currency, $description, $discount);

        if($created){
            set_message('Product Edited!', 'success');
        }
        else{
            set_message('Something Wrong Happened!', 'danger');
        }

        header("Location: ../index.php");
        die();
    }
?>