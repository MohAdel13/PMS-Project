<?php 
    require_once('../inc/header.php'); 
    if(check_request_method("GET") && isset($_GET['product-id'])):
?>

<section class="py-5">
    <?php require_once "../handlers/productViewHandler.php";?>
</section>
<?php 
    else:
        echo "Bad Request!";
    endif;

    require_once('../inc/footer.php');
?>