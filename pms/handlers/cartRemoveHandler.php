<?php
    require_once "../core/functions.php";

    if(check_request_method("POST") && check_post_values(["product-id"])){
        $id = $_POST["product-id"];

        remove_from_cart($id);

        set_message("Product Removed!","warning");

        header("Location: ../views/cart.php");
        die();
    }
?>