<?php 
    require_once "../../core/functions.php";

    user_logout();

    header("Location: ../../views/auth/register.php");
?>