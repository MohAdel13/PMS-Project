<?php
    require_once "../core/functions.php";

    if(check_request_method("GET") && 
    isset($_GET["product-id"])){
        $id = $_GET["product-id"];

        $deleted = product_delete($id);

        $content = "Something Wrong Happened!";
        $type = 'danger';

        if($deleted){
            $content = "Product Deleted!";
            $type = 'warning';
        }

        set_message($content,$type);

        header("Location: ../index.php");
        die();
    }
?>