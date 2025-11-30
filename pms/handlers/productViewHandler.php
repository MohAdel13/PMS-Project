<?php
    $id = $_GET['product-id'];

    $product = get_product($id);

    $sale = $product["sale"];
    $name = $product["name"];
    $price = $product["price"];

    if ($sale) {

        $salePrice = $product["price_after_discount"];
    }

    $currency = $product["currency"];
    $rate = $product["rate"];
    $image = "../assets/images/products/" . $product["image"];
    $description = $product["description"];
?>

<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="row gx-4 gx-lg-5 align-items-center">

            <div class="col-md-6">
                <img class="card-img-top mb-5 mb-md-0" src="<?= $image ?>"
                    alt="<?= $name ?>" style="height: 500px; object-fit: cover;" />
            </div>

            <div class="col-md-6">

                <h1 class="display-5 fw-bolder"><?= $name ?></h1>

                <div class="d-flex justify-content-start small text-warning mb-2">
                    <?php for($i=0; $i<$rate; $i++):?>
                        <div class="bi-star-fill"></div>
                    <?php endfor;?>
                    <span class="text-muted ms-2">(<?= $rate ?> Reviews)</span>
                </div>

                <div class="fs-5 mb-5">
                    <?php if($sale):?>
                    <span class="text-decoration-line-through text-muted"> <?= $price." ".$currency ?></span>
                        <span><?= $salePrice." ".$currency ?></span>
                    <?php else:?>
                        <span><?= $price." ".$currency ?></span>
                    <?php endif;?>
                </div>

                <p class="lead"><?= $description ?></p>

                <form action="../handlers/cartAddHandler.php" method="POST">
                    <input type="hidden" name="product-id" value="<?= $id ?>">

                    <div class="d-flex">
                        <input class="form-control text-center me-3" name="quantity" type="number"
                            value="1" style="max-width: 4rem" min="1" max="99" />

                        <button class="btn btn-outline-dark flex-shrink-0" type="submit">
                            <i class="bi-cart-fill me-1"></i>
                            Add to cart
                        </button>
                    </div>
                </form>
                <div class="d-flex mt-3" style="gap:10px;">
                    <?php if(check_session_exists('user')):?>
                        <a href="../views/editProduct.php?product-id=<?php echo $id; ?>" class="btn btn-warning btn-sm me-2">Edit</a>
                        <a href="../handlers/productDeleteHandler.php?product-id=<?php echo $id; ?>" class="btn btn-danger btn-sm">Delete</a>
                    <?php endif;?>
                </div>

            </div>
        </div>
    </div>
</section>