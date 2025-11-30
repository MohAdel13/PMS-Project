<?php
    require_once "../core/functions.php";
    require_once "../core/validations.php";

    if(check_request_method("POST") && check_post_values(["order-id"])){
        order_cancel($_POST['order-id']);

        set_message("Order Canceled!",'danger');

        header("Location: ../views/orders.php");
        die();
    }
?>