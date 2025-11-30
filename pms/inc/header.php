<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>EraaSoft PMS</title>

    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="/pms/assets/images/favicon.ico" />

    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="/pms/assets/css/styles.css" rel="stylesheet" />
</head>

<body>
    <!-- Header-->
    <header class="bg-dark py-4">
        <div class="container px-4 px-lg-5 my-4">
            <div class="text-center text-white">
                <img src="/pms/assets/images/logo.png" alt="Website Logo" style="width:240px; margin-bottom:15px;">
                <h2 class="display-4 fw-bold" style="font-size: 22px; color: #C89458;"><i>The Taste Of Fashion</i></h2>
            </div>
        </div>
    </header>

    <?php 
        require_once __DIR__."/../core/functions.php";
        require_once "navbar.php";

        show_message();
    ?>