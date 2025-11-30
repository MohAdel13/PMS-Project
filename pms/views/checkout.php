<?php
    require_once('../inc/header.php');

    $cart = get_cart();
?>

<section class="py-5">
    <div class="container px-3 px-lg-5 mt-5">

        <?php if (!is_null($cart)): ?>
            <div class="text-center">
                <h1 class="display-4 fw-bolder">Checkout</h1>
            </div>
            <div class="container px-2 px-lg-5 mt-5"></div>
            <div class="row">
                <div class="col-4">
                    <div class="border p-2">
                        <div class="products">
                            <ul class="list-unstyled">
                                <?php foreach($cart['cartItems'] as $item): ?>
                                <li class="border p-2 my-1"> <?= $item['name'] ?>
                                    <span class="text-success mx-2 mr-auto bold"><?= $item['quantity']." x ". $item['price'] ?>  </span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <h3>Total : <?= $cart['total']." ".$cart['currency'] ?></h3>
                    </div>
                </div>
                <div class="col-8">
                    <form action="../handlers/orderAddHandler.php" method="POST" class="form border my-2 p-3">
                        <input type="hidden" name="cart" value='<?= json_encode($_SESSION["cart"]) ?>'>
                        <div class="mb-3">
                            <div class="mb-3">
                                <label for="">Name</label>
                                <input type="text" name="name" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="">Address</label>
                                <input type="text" name="address" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="">Phone</label>
                                <input type="number" name="phone" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="">Notes</label>
                                <input type="text" name="notes" class="form-control">
                            </div>
                            <div class="mb-3">
                                <input type="submit" value="Submit Order" class="btn btn-success">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>

            <div style="padding:20px; text-align:center; border-radius:8px; margin:20px 0;">
                <h3>Your cart is empty 🛒</h3>
                <p>Start shopping and add products to your cart!</p>
                <a href="../index.php"
                    style="display:inline-block; padding:10px 20px; background:#000; color:#fff; text-decoration:none; border-radius:5px;">
                    Browse Products
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require_once('../inc/footer.php'); ?>