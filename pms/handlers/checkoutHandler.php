<?php
    require_once "../core/functions.php";
    if(check_request_method('POST') && check_post_values(['product-id', 'quantity'])){
        cart_quantity_change($_POST['product-id'], $_POST['quantity']);
    }
?>