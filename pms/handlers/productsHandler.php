<?php
    $products = get_products();
?>

<section class="py-5">

    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            foreach ($products as $product):
                $sale = $product["sale"];
                $name = $product["name"];
                $price = $product["price"];
                if ($sale) {
                    $salePrice = $product["price_after_discount"];
                }
                $currency = $product["currency"];
                $rate = $product["rate"];
                $image = "assets/images/products/".$product["image"];
                $id = $product["product-id"];
                ?>
                <div class="col mb-5">

                    <a class="text-decoration-none" href="views/productView.php?product-id=<?php echo $id; ?>">
                        <div class="card h-100">

                            <!-- Sale badge-->
                            <?php if ($sale): ?>
                                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale
                                </div>
                            <?php endif; ?>

                            <!-- Product image-->
                            <img class="card-img-top" src="<?php echo $image; ?>" alt="<?php echo $name; ?>"
                                style="height: 200px; object-fit: cover;" />

                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">

                                    <!-- Product name-->
                                    <h5 class="fw-bolder"><?php echo $name; ?></h5>

                                    <div class="d-flex justify-content-center small text-warning mb-2">

                                        <?php for ($i = 0; $i < $rate; $i++): ?>
                                            <div class="bi-star-fill"></div>
                                        <?php endfor; ?>
                                    </div>

                                    <!-- Product price-->
                                    <?php if ($sale): ?>
                                        <span
                                            class="text-muted text-decoration-line-through"><?php echo $price . " " . $currency; ?></span>
                                        <?php
                                        echo $salePrice . " " . $currency;
                                    else:
                                        echo $price . " " . $currency;
                                    endif;
                                    ?>

                                </div>
                            </div>

                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">

                                 <form action="handlers/cartAddHandler.php" method="POST">
                                    <input type="hidden" name="product-id" value="<?= $id ?>">
                                    <input type="hidden" name="quantity" value="1">

                                        <button class="btn btn-outline-dark mt-auto" type="submit">
                                            <i class="bi-cart-fill me-1"></i>
                                            Add to cart
                                        </button>
                                </form>
                            </div>

                        </div>
                    </a>
                </div>

            <?php endforeach; ?>
        </div>
    </div>
</section>