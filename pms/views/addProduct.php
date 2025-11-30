<?php
    include "../inc/header.php";

    if(!check_session_exists('user')){

        header("Location: ../index.php");
        die();
    }
?>

<section class="py-5">
    <div class="container px-3 px-lg-5 mt-5"></div>
    <div class="row">
            <div class="col-8 mx-auto">
                        <div class="text-center">
                <h1 class="display-4 fw-bolder">Product Details</h1>
            </div>
            <div class="container px-2 px-lg-5 mt-5"></div>
            <form method="POST" action="../handlers/productAddHandler.php" enctype= "multipart/form-data" class="form border my-2 p-3">
                <div class="mb-3">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="any" name="price" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Currency</label><br>
                        <select name="currency" class="form-control">
                            <option value="USD">USD</option>
                            <option value="EUR">Eur</option>
                            <option value="EGP">EGP</option>
                            <option value="SAR">SAR</option>
                            <option value="INR">INR</option>
                            <option value="KWD">KWD</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Discount</label>
                        <input type="number" step="any" name="discount" class="form-control">
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Add Product" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>
<?php require_once "../inc/footer.php";?>