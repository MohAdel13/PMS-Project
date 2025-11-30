<?php
    require_once "../core/functions.php";

    if(check_request_method("POST") && check_post_values(["contact-id"])){
        $id = $_POST["contact-id"];

        remove_from_contacts($id);

        set_message("Message Removed!","warning");

        header("Location: ../views/inbox.php");
        die();
    }
?>