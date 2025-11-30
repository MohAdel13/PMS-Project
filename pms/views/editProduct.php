<?php
    include "../inc/header.php";

    if(!check_session_exists('user')){

        header("Location: ../index.php");
        die();
    }

    $id = $_GET['product-id'];
    $product = get_product($id);
?>

<section class="py-5">
    <div class="container px-3 px-lg-5 mt-5"></div>
    <div class="row">
            <div class="col-8 mx-auto">
                        <div class="text-center">
                <h1 class="display-4 fw-bolder">Product Details</h1>
            </div>
            <div class="container px-2 px-lg-5 mt-5"></div>
            <form method="POST" action="../handlers/productEditHandler.php" enctype= "multipart/form-data" class="form border my-2 p-3">
                <div class="mb-3">
                    <input type="hidden" name="product-id" value="<?= $id ?>">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="<?= $product['name']; ?>">
                    </div>

                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" step="any" name="price" class="form-control" value="<?= $product['price']; ?>">
                    </div>

                    <div class="mb-3">
                        <label>Currency</label><br>
                        <select name="currency" class="form-control">
                            <option value="USD" <?= ($product['currency'] == "USD")   ? "selected" : "" ?>>USD</option>
                            <option value="EUR" <?= ($product['currency'] == "Eur")   ? "selected" : "" ?>>Eur</option>
                            <option value="EGP" <?= ($product['currency'] == "EGP")   ? "selected" : "" ?>>EGP</option>
                            <option value="SAR" <?= ($product['currency'] == "SAR")   ? "selected" : "" ?>>SAR</option>
                            <option value="INR" <?= ($product['currency'] == "INR")   ? "selected" : "" ?>>INR</option>
                            <option value="KWD" <?= ($product['currency'] == "KWD")   ? "selected" : "" ?>>KWD</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <input type="text" name="description" class="form-control" value="<?= $product['description']; ?>">
                    </div>

                    <div class="mb-3">
                        <label>Discount</label>
                        <?php if($product['sale']):?>
                            <input type="number" step="any" name="discount" class="form-control" value="<?= $product['discount']; ?>">
                        <?php else:?>
                            <input type="number" step="any" name="discount" class="form-control" value = "0">
                        <?php endif;?>
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Edit Product" class="btn btn-success">
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</section>
<?php require_once "../inc/footer.php";?>