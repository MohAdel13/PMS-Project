<?php
    require_once "../core/functions.php";
    require_once "../core/validations.php";

    if(check_request_method("POST") && check_post_values(["order-id"])){
        order_accept($_POST['order-id']);

        set_message("Order Accepted!",'success');

        header("Location: ../views/orders.php");
        die();
    }
?>