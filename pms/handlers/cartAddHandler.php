<?php
    require_once "../core/functions.php";

    if(check_request_method("POST") && check_post_values(["product-id", "quantity"])){
        $id = $_POST["product-id"];
        $quantity = $_POST["quantity"];

        add_to_cart($id, $quantity);

        set_message("Product Added!","success");

        header("Location: ../views/cart.php");
        die();
    }
?>